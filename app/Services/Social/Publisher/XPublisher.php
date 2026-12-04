<?php

namespace App\Services\Social\Publisher;

use App\Services\Social\MediaFiles;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\BadResponseException;

class XPublisher implements Publisher
{
    private const CHUNK_SIZE = 4 * 1024 * 1024;

    private const MAX_IMAGES = 4;

    private Client $client;

    public function publish(array $account, array $post): PublishResult
    {
        $this->client = new Client([
            'base_uri' => 'https://api.x.com/',
            'timeout' => 600,
            'headers' => ['Authorization' => 'Bearer '.$account['access_token']],
        ]);

        try {
            $payload = ['text' => $post['body']];
            $paths = MediaFiles::paths($post['media_path'] ?? null);

            if ($paths !== []) {
                $mediaIds = [];
                if ($post['media_type'] === 'video') {
                    $mediaIds[] = $this->uploadVideoChunked(MediaFiles::absolutePath($paths[0]));
                } else {
                    foreach (array_slice($paths, 0, self::MAX_IMAGES) as $path) {
                        $mediaIds[] = $this->uploadImage(MediaFiles::absolutePath($path));
                    }
                }
                $payload['media'] = ['media_ids' => $mediaIds];
                if ($post['body'] === '') {
                    unset($payload['text']);
                }
            }

            $response = $this->client->post('2/tweets', ['json' => $payload]);
            $data = json_decode((string) $response->getBody(), true);

            return PublishResult::ok($data['data']['id'] ?? null);
        } catch (BadResponseException $e) {
            $body = json_decode((string) $e->getResponse()->getBody(), true);
            $message = $body['detail'] ?? $body['title'] ?? (string) $e->getResponse()->getBody();
            if (isset($body['errors'][0]['message'])) {
                $message .= ' - '.$body['errors'][0]['message'];
            }

            return PublishResult::fail($message);
        } catch (\Throwable $e) {
            return PublishResult::fail($e->getMessage());
        }
    }

    public function delete(array $account, string $platformPostId): PublishResult
    {
        $client = new Client([
            'base_uri' => 'https://api.x.com/',
            'timeout' => 60,
            'headers' => ['Authorization' => 'Bearer '.$account['access_token']],
        ]);

        try {
            $client->delete('2/tweets/'.rawurlencode($platformPostId));

            return PublishResult::ok($platformPostId);
        } catch (BadResponseException $e) {
            $body = json_decode((string) $e->getResponse()->getBody(), true);
            $message = $body['detail'] ?? $body['title'] ?? (string) $e->getResponse()->getBody();
            if (isset($body['errors'][0]['message'])) {
                $message .= ' - '.$body['errors'][0]['message'];
            }
            if ($e->getResponse()->getStatusCode() === 404) {
                return PublishResult::ok($platformPostId);
            }

            return PublishResult::fail($message);
        } catch (\Throwable $e) {
            return PublishResult::fail($e->getMessage());
        }
    }

    private function uploadImage(string $file): string
    {
        $response = $this->client->post('2/media/upload', [
            'multipart' => [
                ['name' => 'media', 'contents' => fopen($file, 'r'), 'filename' => basename($file)],
                ['name' => 'media_category', 'contents' => 'tweet_image'],
            ],
        ]);
        $data = json_decode((string) $response->getBody(), true);

        return $data['data']['id'] ?? $data['id'] ?? $data['media_id_string'];
    }

    private function uploadVideoChunked(string $file): string
    {
        $size = filesize($file);
        $mime = mime_content_type($file);

        $response = $this->client->post('2/media/upload/initialize', [
            'json' => [
                'total_bytes' => $size,
                'media_type' => $mime,
                'media_category' => 'tweet_video',
            ],
        ]);
        $data = json_decode((string) $response->getBody(), true);
        $mediaId = $data['data']['id'] ?? $data['id'];

        $handle = fopen($file, 'rb');
        $segment = 0;
        while (! feof($handle)) {
            $chunk = fread($handle, self::CHUNK_SIZE);
            if ($chunk === '' || $chunk === false) {
                break;
            }
            $this->client->post("2/media/upload/$mediaId/append", [
                'multipart' => [
                    ['name' => 'media', 'contents' => $chunk, 'filename' => 'chunk'],
                    ['name' => 'segment_index', 'contents' => (string) $segment],
                ],
            ]);
            $segment++;
        }
        fclose($handle);

        $response = $this->client->post("2/media/upload/$mediaId/finalize");
        $data = json_decode((string) $response->getBody(), true);
        $info = $data['data'] ?? $data;

        $deadline = time() + 300;
        while (isset($info['processing_info']) && time() < $deadline) {
            $state = $info['processing_info']['state'] ?? '';
            if ($state === 'succeeded') {
                break;
            }
            if ($state === 'failed') {
                $error = $info['processing_info']['error']['message'] ?? 'unknown error';
                throw new \RuntimeException("X video processing failed: $error");
            }
            sleep($info['processing_info']['check_after_secs'] ?? 5);
            $response = $this->client->get('2/media/upload', [
                'query' => ['media_id' => $mediaId, 'command' => 'STATUS'],
            ]);
            $data = json_decode((string) $response->getBody(), true);
            $info = $data['data'] ?? $data;
        }

        return $mediaId;
    }
}
