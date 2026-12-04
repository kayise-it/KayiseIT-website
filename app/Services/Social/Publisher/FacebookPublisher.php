<?php

namespace App\Services\Social\Publisher;

use App\Services\Social\MediaFiles;
use App\Services\Social\SocialConfig;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\BadResponseException;

class FacebookPublisher implements Publisher
{
    public function publish(array $account, array $post): PublishResult
    {
        $version = SocialConfig::get('meta.graph_version');
        $client = new Client(['base_uri' => 'https://graph.facebook.com/', 'timeout' => 300]);
        $pageId = $account['page_id'] ?: $account['platform_user_id'];
        if ($pageId === '') {
            return PublishResult::fail('Facebook account is missing a profile or Page id.');
        }
        $token = $account['access_token'];
        $paths = MediaFiles::paths($post['media_path'] ?? null);

        try {
            if ($paths === []) {
                $response = $client->post("$version/$pageId/feed", [
                    'form_params' => ['message' => $post['body'], 'access_token' => $token],
                ]);
                $data = json_decode((string) $response->getBody(), true);

                return PublishResult::ok($data['id'] ?? null);
            }

            if ($post['media_type'] === 'video') {
                $mediaFile = MediaFiles::absolutePath($paths[0]);
                $videoClient = new Client(['base_uri' => 'https://graph-video.facebook.com/', 'timeout' => 600]);
                $response = $videoClient->post("$version/$pageId/videos", [
                    'multipart' => [
                        ['name' => 'source', 'contents' => fopen($mediaFile, 'r'), 'filename' => basename($mediaFile)],
                        ['name' => 'description', 'contents' => $post['body']],
                        ['name' => 'access_token', 'contents' => $token],
                    ],
                ]);
                $data = json_decode((string) $response->getBody(), true);

                return PublishResult::ok($data['id'] ?? null);
            }

            if (count($paths) === 1) {
                $mediaFile = MediaFiles::absolutePath($paths[0]);
                $response = $client->post("$version/$pageId/photos", [
                    'multipart' => [
                        ['name' => 'source', 'contents' => fopen($mediaFile, 'r'), 'filename' => basename($mediaFile)],
                        ['name' => 'caption', 'contents' => $post['body']],
                        ['name' => 'access_token', 'contents' => $token],
                    ],
                ]);
                $data = json_decode((string) $response->getBody(), true);

                return PublishResult::ok($data['post_id'] ?? $data['id'] ?? null);
            }

            $attached = [];
            foreach ($paths as $path) {
                $mediaFile = MediaFiles::absolutePath($path);
                $response = $client->post("$version/$pageId/photos", [
                    'multipart' => [
                        ['name' => 'source', 'contents' => fopen($mediaFile, 'r'), 'filename' => basename($mediaFile)],
                        ['name' => 'published', 'contents' => 'false'],
                        ['name' => 'access_token', 'contents' => $token],
                    ],
                ]);
                $photoId = json_decode((string) $response->getBody(), true)['id'] ?? null;
                if ($photoId) {
                    $attached[] = ['media_fbid' => $photoId];
                }
            }

            $form = [
                'message' => $post['body'],
                'access_token' => $token,
            ];
            foreach ($attached as $i => $item) {
                $form["attached_media[$i]"] = json_encode($item);
            }
            $response = $client->post("$version/$pageId/feed", ['form_params' => $form]);
            $data = json_decode((string) $response->getBody(), true);

            return PublishResult::ok($data['id'] ?? null);
        } catch (BadResponseException $e) {
            $body = json_decode((string) $e->getResponse()->getBody(), true);

            return PublishResult::fail($body['error']['message'] ?? (string) $e->getResponse()->getBody());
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
            $message = $body['error']['message'] ?? (string) $e->getResponse()->getBody();
            if (self::alreadyGone($e->getResponse()->getStatusCode(), $message)) {
                return PublishResult::ok($platformPostId);
            }

            return PublishResult::fail($message);
        } catch (\Throwable $e) {
            return PublishResult::fail($e->getMessage());
        }
    }

    private static function alreadyGone(int $status, string $message): bool
    {
        return $status === 404 || preg_match('/does not exist|has been deleted/i', $message) === 1;
    }
}
