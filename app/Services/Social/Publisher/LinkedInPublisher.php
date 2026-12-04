<?php

namespace App\Services\Social\Publisher;

use App\Services\Social\FeedImage;
use App\Services\Social\MediaFiles;
use App\Services\Social\SocialConfig;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\BadResponseException;

class LinkedInPublisher implements Publisher
{
    private Client $client;

    private string $authorUrn;

    public function publish(array $account, array $post): PublishResult
    {
        $this->authorUrn = self::authorUrn($account);
        $this->client = new Client([
            'base_uri' => 'https://api.linkedin.com/',
            'timeout' => 600,
            'headers' => [
                'Authorization' => 'Bearer '.$account['access_token'],
                'LinkedIn-Version' => SocialConfig::get('linkedin_api_version'),
                'X-Restli-Protocol-Version' => '2.0.0',
            ],
        ]);

        try {
            $payload = [
                'author' => $this->authorUrn,
                'commentary' => $this->escapeCommentary((string) $post['body']),
                'visibility' => 'PUBLIC',
                'distribution' => [
                    'feedDistribution' => 'MAIN_FEED',
                    'targetEntities' => [],
                    'thirdPartyDistributionChannels' => [],
                ],
                'lifecycleState' => 'PUBLISHED',
                'isReshareDisabledByAuthor' => false,
            ];

            $paths = MediaFiles::paths($post['media_path'] ?? null);
            if ($paths !== []) {
                if ($post['media_type'] === 'video') {
                    $payload['content'] = ['media' => ['id' => $this->uploadVideo(MediaFiles::absolutePath($paths[0]))]];
                } elseif (count($paths) === 1) {
                    $payload['content'] = ['media' => ['id' => $this->uploadImage($this->preparedImage($paths[0]))]];
                } else {
                    $images = [];
                    foreach ($paths as $path) {
                        $images[] = ['id' => $this->uploadImage($this->preparedImage($path))];
                    }
                    $payload['content'] = ['multiImage' => ['images' => $images]];
                }
            }

            $response = $this->client->post('rest/posts', ['json' => $payload]);

            return PublishResult::ok($response->getHeaderLine('x-restli-id') ?: null);
        } catch (BadResponseException $e) {
            $body = json_decode((string) $e->getResponse()->getBody(), true);

            return PublishResult::fail(self::friendlyError($body['message'] ?? (string) $e->getResponse()->getBody()));
        } catch (\Throwable $e) {
            return PublishResult::fail(self::friendlyError($e->getMessage()));
        }
    }

    public function delete(array $account, string $platformPostId): PublishResult
    {
        $client = new Client([
            'base_uri' => 'https://api.linkedin.com/',
            'timeout' => 60,
            'headers' => [
                'Authorization' => 'Bearer '.$account['access_token'],
                'LinkedIn-Version' => SocialConfig::get('linkedin_api_version'),
                'X-Restli-Protocol-Version' => '2.0.0',
            ],
        ]);
        $id = rawurlencode(rawurldecode($platformPostId));

        try {
            $client->delete('rest/posts/'.$id);

            return PublishResult::ok($platformPostId);
        } catch (BadResponseException $e) {
            $body = json_decode((string) $e->getResponse()->getBody(), true);
            $message = self::friendlyError($body['message'] ?? (string) $e->getResponse()->getBody());
            if ($e->getResponse()->getStatusCode() === 404) {
                return PublishResult::ok($platformPostId);
            }

            return PublishResult::fail($message);
        } catch (\Throwable $e) {
            return PublishResult::fail(self::friendlyError($e->getMessage()));
        }
    }

    private function escapeCommentary(string $text): string
    {
        return (string) preg_replace('/([\(\)\{\}\[\]<>@|~_*#\\\\])/', '\\\\$1', $text);
    }

    private function preparedImage(string $relative): string
    {
        $name = FeedImage::fit(MediaFiles::absolutePath($relative), 4 / 5, 3, 1920);

        return MediaFiles::absolutePath($name);
    }

    private function uploadImage(string $file): string
    {
        $response = $this->client->post('rest/images?action=initializeUpload', [
            'json' => ['initializeUploadRequest' => ['owner' => $this->authorUrn]],
        ]);
        $value = json_decode((string) $response->getBody(), true)['value'];
        $bytes = file_get_contents($file);
        if ($bytes === false) {
            throw new \RuntimeException('Could not read an image for LinkedIn.');
        }

        (new Client(['timeout' => 600]))->put($value['uploadUrl'], [
            'body' => $bytes,
            'headers' => [
                'Content-Type' => 'application/octet-stream',
                'Content-Length' => (string) strlen($bytes),
            ],
        ]);
        $this->waitUntilAvailable($value['image']);

        return $value['image'];
    }

    private function waitUntilAvailable(string $imageUrn): void
    {
        $deadline = time() + 60;
        $status = 'PROCESSING';
        while (time() < $deadline) {
            $response = $this->client->get('rest/images/'.rawurlencode($imageUrn));
            $status = json_decode((string) $response->getBody(), true)['status'] ?? 'PROCESSING';
            if ($status === 'AVAILABLE') {
                return;
            }
            if ($status === 'PROCESSING_FAILED') {
                throw new \RuntimeException('LinkedIn could not process an image. Use a JPG and try again.');
            }
            sleep(2);
        }

        throw new \RuntimeException('LinkedIn is still processing an image ('.$status.'). Retry in a minute.');
    }

    private function uploadVideo(string $file): string
    {
        $size = filesize($file);
        $response = $this->client->post('rest/videos?action=initializeUpload', [
            'json' => [
                'initializeUploadRequest' => [
                    'owner' => $this->authorUrn,
                    'fileSizeBytes' => $size,
                    'uploadCaptions' => false,
                    'uploadThumbnail' => false,
                ],
            ],
        ]);
        $value = json_decode((string) $response->getBody(), true)['value'];
        $videoUrn = $value['video'];

        $uploader = new Client(['timeout' => 600]);
        $handle = fopen($file, 'rb');
        $etags = [];
        foreach ($value['uploadInstructions'] as $instruction) {
            $length = $instruction['lastByte'] - $instruction['firstByte'] + 1;
            fseek($handle, $instruction['firstByte']);
            $chunk = fread($handle, $length);
            $uploadResponse = $uploader->put($instruction['uploadUrl'], [
                'body' => $chunk,
                'headers' => ['Content-Type' => 'application/octet-stream'],
            ]);
            $etags[] = trim($uploadResponse->getHeaderLine('ETag'), '"');
        }
        fclose($handle);

        $this->client->post('rest/videos?action=finalizeUpload', [
            'json' => [
                'finalizeUploadRequest' => [
                    'video' => $videoUrn,
                    'uploadToken' => $value['uploadToken'] ?? '',
                    'uploadedPartIds' => $etags,
                ],
            ],
        ]);

        return $videoUrn;
    }

    private static function authorUrn(array $account): string
    {
        $kind = ($account['platform'] ?? '') === 'linkedin_personal' ? 'person' : 'organization';

        return 'urn:li:'.$kind.':'.$account['platform_user_id'];
    }

    private static function friendlyError(string $message): string
    {
        $version = (string) SocialConfig::get('linkedin_api_version');
        if (preg_match('/Requested version .+ is not active/i', $message)) {
            return 'LinkedIn rejected API version '.$version.' (no longer active). Update SOCIAL linkedin version and retry.';
        }

        return $message;
    }
}
