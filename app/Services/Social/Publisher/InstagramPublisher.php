<?php

namespace App\Services\Social\Publisher;

use App\Services\Social\FeedImage;
use App\Services\Social\MediaFiles;
use App\Services\Social\PublicMedia;
use App\Services\Social\SocialConfig;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\BadResponseException;

class InstagramPublisher implements Publisher
{
    public function publish(array $account, array $post): PublishResult
    {
        $paths = MediaFiles::paths($post['media_path'] ?? null);
        if ($paths === []) {
            return PublishResult::fail('Instagram requires an image or video.');
        }
        $version = SocialConfig::get('meta.graph_version');
        $client = new Client(['base_uri' => 'https://graph.facebook.com/', 'timeout' => 120]);
        $igUserId = $account['platform_user_id'];
        $token = $account['access_token'];

        try {
            if (count($paths) === 1) {
                $containerId = $this->createSingleContainer($client, $version, $igUserId, $token, $post, $paths[0]);
            } else {
                if ($post['media_type'] === 'video') {
                    return PublishResult::fail('Instagram carousel posts support images only.');
                }
                $containerId = $this->createCarouselContainer($client, $version, $igUserId, $token, $post, $paths);
            }

            $status = $this->waitForContainer($client, $version, $containerId, $token);
            if ($status !== 'FINISHED') {
                return PublishResult::fail("Media container did not finish processing ($status). Check that the media URL is publicly reachable.");
            }

            $response = $client->post("$version/$igUserId/media_publish", [
                'form_params' => ['creation_id' => $containerId, 'access_token' => $token],
            ]);
            $data = json_decode((string) $response->getBody(), true);

            return PublishResult::ok($data['id'] ?? null);
        } catch (BadResponseException $e) {
            $body = json_decode((string) $e->getResponse()->getBody(), true);

            return PublishResult::fail($body['error']['error_user_msg'] ?? $body['error']['message'] ?? (string) $e->getResponse()->getBody());
        } catch (\Throwable $e) {
            return PublishResult::fail($e->getMessage());
        }
    }

    public function delete(array $account, string $platformPostId): PublishResult
    {
        $version = SocialConfig::get('meta.graph_version');
        $client = new Client(['base_uri' => 'https://graph.facebook.com/', 'timeout' => 60]);

        try {
            $client->delete($version.'/'.rawurlencode($platformPostId), [
                'query' => ['access_token' => $account['access_token']],
            ]);

            return PublishResult::ok($platformPostId);
        } catch (BadResponseException $e) {
            $body = json_decode((string) $e->getResponse()->getBody(), true);
            $message = $body['error']['error_user_msg'] ?? $body['error']['message'] ?? (string) $e->getResponse()->getBody();
            if ($e->getResponse()->getStatusCode() === 404 || preg_match('/does not exist|has been deleted/i', $message) === 1) {
                return PublishResult::ok($platformPostId);
            }
            if (preg_match('/permission|instagram_manage_contents/i', $message) === 1) {
                $message .= ' Reconnect Instagram from this page, then delete again.';
            }

            return PublishResult::fail($message);
        } catch (\Throwable $e) {
            return PublishResult::fail($e->getMessage());
        }
    }

    private function createSingleContainer(Client $client, string $version, string $igUserId, string $token, array $post, string $path): string
    {
        if ($post['media_type'] === 'video') {
            return $this->uploadVideo($client, $version, $igUserId, $token, $post, $path, false);
        }

        $relative = FeedImage::fit(MediaFiles::absolutePath($path), 4 / 5, 1.91, 1920);
        $response = $client->post("$version/$igUserId/media", [
            'form_params' => [
                'caption' => $post['body'],
                'image_url' => PublicMedia::url($relative),
                'access_token' => $token,
            ],
        ]);

        return json_decode((string) $response->getBody(), true)['id'];
    }

    /** @param list<string> $paths */
    private function createCarouselContainer(Client $client, string $version, string $igUserId, string $token, array $post, array $paths): string
    {
        $children = [];
        foreach ($paths as $path) {
            $relative = FeedImage::fit(MediaFiles::absolutePath($path), 4 / 5, 1.91, 1920);
            $response = $client->post("$version/$igUserId/media", [
                'form_params' => [
                    'image_url' => PublicMedia::url($relative),
                    'is_carousel_item' => 'true',
                    'access_token' => $token,
                ],
            ]);
            $childId = json_decode((string) $response->getBody(), true)['id'];
            $status = $this->waitForContainer($client, $version, $childId, $token);
            if ($status !== 'FINISHED') {
                throw new \RuntimeException("Carousel item did not finish processing ($status).");
            }
            $children[] = $childId;
        }

        $response = $client->post("$version/$igUserId/media", [
            'form_params' => [
                'media_type' => 'CAROUSEL',
                'children' => implode(',', $children),
                'caption' => $post['body'],
                'access_token' => $token,
            ],
        ]);

        return json_decode((string) $response->getBody(), true)['id'];
    }

    private function waitForContainer(Client $client, string $version, string $containerId, string $token): string
    {
        $status = 'IN_PROGRESS';
        $detail = $status;
        $deadline = time() + 300;
        while ($status === 'IN_PROGRESS' && time() < $deadline) {
            sleep(5);
            $response = $client->get("$version/$containerId", [
                'query' => ['fields' => 'status_code,status', 'access_token' => $token],
            ]);
            $data = json_decode((string) $response->getBody(), true);
            $status = $data['status_code'] ?? 'ERROR';
            $detail = $data['status'] ?? $status;
        }

        return $status === 'FINISHED' ? 'FINISHED' : $detail;
    }

    private function uploadVideo(Client $client, string $version, string $igUserId, string $token, array $post, string $path, bool $carouselItem): string
    {
        $params = [
            'media_type' => $carouselItem ? 'VIDEO' : 'REELS',
            'upload_type' => 'resumable',
            'access_token' => $token,
        ];
        if ($carouselItem) {
            $params['is_carousel_item'] = 'true';
        } else {
            $params['caption'] = $post['body'];
        }
        $response = $client->post("$version/$igUserId/media", ['form_params' => $params]);
        $created = json_decode((string) $response->getBody(), true);
        $containerId = (string) ($created['id'] ?? '');
        $uploadUrl = $created['uri'] ?? "https://rupload.facebook.com/ig-api-upload/$version/$containerId";
        $file = MediaFiles::absolutePath($path);
        $size = filesize($file);

        (new Client(['timeout' => 600]))->post($uploadUrl, [
            'headers' => [
                'Authorization' => 'OAuth '.$token,
                'offset' => '0',
                'file_size' => (string) $size,
                'Content-Length' => (string) $size,
            ],
            'body' => fopen($file, 'rb'),
        ]);

        return $containerId;
    }
}
