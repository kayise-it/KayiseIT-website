<?php

namespace App\Services\Social;

use App\Models\SocialAccount;
use GuzzleHttp\Client;
use GuzzleHttp\Promise\Utils;
use Illuminate\Support\Facades\Cache;

class NetworkFeed
{
    private const LIMIT = 12;

    /**
     * Recent posts on the connected accounts, including posts that were not created here.
     * Facebook Page, Instagram, and X can be read with the current permissions.
     * A LinkedIn Page can be read after reconnect once r_organization_social is granted.
     * Personal Facebook and personal LinkedIn profiles cannot be listed.
     *
     * @param array<string, SocialAccount> $accounts
     * @param array<string, true> $postedHere
     * @return array{items: list<array<string, mixed>>, notes: list<string>}
     */
    public static function collect(array $accounts, array $postedHere, bool $refresh = false): array
    {
        $notes = [];
        $bundles = [];
        $pending = [];

        foreach ($accounts as $platform => $account) {
            if (! in_array($platform, ['facebook', 'instagram', 'x', 'linkedin'], true)) {
                continue;
            }

            $cacheKey = self::cacheKey($platform, $account);
            if ($refresh) {
                Cache::forget($cacheKey);
            }
            $cached = Cache::get($cacheKey);
            if (is_array($cached)) {
                $bundles[$platform] = $cached;
                continue;
            }

            try {
                $pending[$platform] = TokenStore::fresh($platform);
            } catch (\Throwable $e) {
                $bundles[$platform] = [
                    'items' => [],
                    'note' => (Platforms::LABELS[$platform] ?? $platform).': '.self::safe($e->getMessage()),
                ];
            }
        }

        if ($pending !== []) {
            foreach (self::fetchParallel($pending) as $platform => $bundle) {
                $account = $accounts[$platform] ?? null;
                if ($account instanceof SocialAccount) {
                    $ttl = ($bundle['items'] ?? []) === [] ? 120 : 600;
                    Cache::put(self::cacheKey($platform, $account), $bundle, $ttl);
                }
                $bundles[$platform] = $bundle;
            }
        }

        $items = [];
        foreach ($bundles as $bundle) {
            if (! empty($bundle['note'])) {
                $notes[] = (string) $bundle['note'];
            }
            foreach ($bundle['items'] ?? [] as $item) {
                if (! is_array($item)) {
                    continue;
                }
                $item['from_here'] = isset($postedHere[$item['platform'].'|'.$item['external_id']]);
                $items[] = $item;
            }
        }

        usort($items, function (array $a, array $b): int {
            return strcmp((string) ($b['published_at'] ?? ''), (string) ($a['published_at'] ?? ''));
        });

        return ['items' => $items, 'notes' => $notes];
    }

    /**
     * One card when the same caption went out on more than one account.
     * Captions match after light cleanup and must land within 36 hours.
     *
     * @param list<array<string, mixed>> $items
     * @return list<array{body: string, published_at: string, images: list<string>, from_here: bool, members: list<array{platform: string, external_id: string, url: string, published_at: string}>}>
     */
    public static function group(array $items): array
    {
        $platformOrder = ['facebook' => 0, 'instagram' => 1, 'x' => 2, 'linkedin' => 3];
        usort($items, function (array $a, array $b): int {
            return strcmp((string) ($b['published_at'] ?? ''), (string) ($a['published_at'] ?? ''));
        });

        $groups = [];
        foreach ($items as $item) {
            $platform = (string) ($item['platform'] ?? '');
            $fingerprint = self::fingerprint((string) ($item['body'] ?? ''));
            $stamp = strtotime((string) ($item['published_at'] ?? '')) ?: 0;
            $index = null;
            if ($fingerprint !== '' && $stamp !== 0) {
                foreach ($groups as $i => $group) {
                    if ($group['fingerprint'] !== $fingerprint || isset($group['seen'][$platform])) {
                        continue;
                    }
                    if (abs($stamp - $group['anchor']) > 36 * 3600) {
                        continue;
                    }
                    $index = $i;
                    break;
                }
            }

            $member = [
                'platform' => $platform,
                'external_id' => (string) ($item['external_id'] ?? ''),
                'url' => (string) ($item['url'] ?? ''),
                'published_at' => (string) ($item['published_at'] ?? ''),
            ];
            if ($index === null) {
                $groups[] = [
                    'fingerprint' => $fingerprint,
                    'anchor' => $stamp,
                    'seen' => [$platform => true],
                    'body' => self::displayBody((string) ($item['body'] ?? '')),
                    'published_at' => (string) ($item['published_at'] ?? ''),
                    'images' => self::imagesOf($item),
                    'from_here' => (bool) ($item['from_here'] ?? false),
                    'members' => [$member],
                ];
                continue;
            }

            $groups[$index]['seen'][$platform] = true;
            $groups[$index]['from_here'] = $groups[$index]['from_here'] || (bool) ($item['from_here'] ?? false);
            $groups[$index]['body'] = self::preferBody($groups[$index]['body'], self::displayBody((string) ($item['body'] ?? '')));
            foreach (self::imagesOf($item) as $image) {
                if (! in_array($image, $groups[$index]['images'], true) && count($groups[$index]['images']) < 4) {
                    $groups[$index]['images'][] = $image;
                }
            }
            $groups[$index]['members'][] = $member;
        }

        $out = [];
        foreach ($groups as $group) {
            usort($group['members'], function (array $a, array $b) use ($platformOrder): int {
                return ($platformOrder[$a['platform']] ?? 9) <=> ($platformOrder[$b['platform']] ?? 9);
            });
            unset($group['fingerprint'], $group['anchor'], $group['seen']);
            $out[] = $group;
        }

        return $out;
    }

    private static function fingerprint(string $body): string
    {
        $text = str_replace('\\', '', $body);
        $text = mb_strtolower($text);
        $text = preg_replace('~https?://\S+~', ' ', $text) ?? $text;
        $text = preg_replace('/#\S+/u', ' ', $text) ?? $text;
        $text = preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $text) ?? $text;
        $text = trim(preg_replace('/\s+/u', ' ', $text) ?? $text);
        if (mb_strlen($text) < 20) {
            return '';
        }

        return mb_substr($text, 0, 120);
    }

    private static function displayBody(string $body): string
    {
        return str_replace(['\\(', '\\)'], ['(', ')'], $body);
    }

    private static function preferBody(string $current, string $next): string
    {
        $score = function (string $body): array {
            return [mb_strlen(trim(str_replace('\\', '', $body))), -substr_count($body, '\\')];
        };

        return $score($next) > $score($current) ? $next : $current;
    }

    /** @param array<string, mixed> $item @return list<string> */
    private static function imagesOf(array $item): array
    {
        $images = [];
        foreach ($item['images'] ?? [] as $image) {
            if (is_string($image) && $image !== '') {
                $images[] = $image;
            }
        }

        return $images;
    }

    /** @param array<string, SocialAccount> $accounts */
    public static function forget(array $accounts): void
    {
        foreach ($accounts as $platform => $account) {
            if ($account instanceof SocialAccount) {
                Cache::forget(self::cacheKey((string) $platform, $account));
            }
        }
    }

    private static function cacheKey(string $platform, SocialAccount $account): string
    {
        return 'social.network-feed.v1.'.$platform.'.'.$account->platform_user_id;
    }

    /**
     * @param array<string, array<string, mixed>> $accounts
     * @return array<string, array{items: list<array<string, mixed>>, note: ?string}>
     */
    private static function fetchParallel(array $accounts): array
    {
        $client = new Client([
            'timeout' => 8,
            'connect_timeout' => 5,
            'http_errors' => false,
        ]);
        $promises = [];
        foreach ($accounts as $platform => $account) {
            $promises[$platform] = $client->getAsync(
                self::endpoint($platform, $account),
                self::requestOptions($platform, $account)
            );
        }

        $settled = Utils::settle($promises)->wait();
        $out = [];
        foreach ($settled as $platform => $result) {
            $label = Platforms::LABELS[$platform] ?? $platform;
            if (($result['state'] ?? '') !== 'fulfilled') {
                $reason = $result['reason'] ?? null;
                $message = $reason instanceof \Throwable ? $reason->getMessage() : 'The request failed.';
                $out[$platform] = ['items' => [], 'note' => $label.': '.self::safe($message)];
                continue;
            }

            $response = $result['value'];
            $status = $response->getStatusCode();
            $json = json_decode((string) $response->getBody(), true);
            if ($status >= 400 || ! is_array($json)) {
                $out[$platform] = [
                    'items' => [],
                    'note' => self::failureNote($platform, $status, is_array($json) ? $json : []),
                ];
                continue;
            }

            $out[$platform] = [
                'items' => self::parse($platform, $json, $accounts[$platform]),
                'note' => null,
            ];
        }

        return $out;
    }

    /** @param array<string, mixed> $account */
    private static function endpoint(string $platform, array $account): string
    {
        $version = rawurlencode((string) SocialConfig::get('meta.graph_version'));

        return match ($platform) {
            'facebook' => 'https://graph.facebook.com/'.$version.'/'.rawurlencode((string) ($account['page_id'] ?: $account['platform_user_id'])).'/published_posts',
            'instagram' => 'https://graph.facebook.com/'.$version.'/'.rawurlencode((string) $account['platform_user_id']).'/media',
            'x' => 'https://api.x.com/2/users/'.rawurlencode((string) $account['platform_user_id']).'/tweets',
            'linkedin' => 'https://api.linkedin.com/rest/posts',
            default => throw new \InvalidArgumentException($platform),
        };
    }

    /**
     * @param array<string, mixed> $account
     * @return array<string, mixed>
     */
    private static function requestOptions(string $platform, array $account): array
    {
        $headers = ['Authorization' => 'Bearer '.$account['access_token']];
        $query = match ($platform) {
            'facebook' => [
                'fields' => 'id,message,created_time,permalink_url,full_picture,attachments{media_type,media,subattachments}',
                'limit' => self::LIMIT,
            ],
            'instagram' => [
                'fields' => 'id,caption,media_type,media_url,thumbnail_url,permalink,timestamp',
                'limit' => self::LIMIT,
            ],
            'x' => [
                'max_results' => 10,
                'exclude' => 'replies,retweets',
                'tweet.fields' => 'created_at,text,attachments',
                'expansions' => 'attachments.media_keys',
                'media.fields' => 'type,url,preview_image_url',
            ],
            'linkedin' => [
                'q' => 'author',
                'author' => 'urn:li:organization:'.$account['platform_user_id'],
                'count' => self::LIMIT,
                'sortBy' => 'LAST_MODIFIED',
            ],
            default => [],
        };

        if ($platform === 'linkedin') {
            $headers['LinkedIn-Version'] = (string) SocialConfig::get('linkedin_api_version');
            $headers['X-Restli-Protocol-Version'] = '2.0.0';
        }

        return ['headers' => $headers, 'query' => $query];
    }

    /**
     * @param array<string, mixed> $json
     * @param array<string, mixed> $account
     * @return list<array<string, mixed>>
     */
    private static function parse(string $platform, array $json, array $account): array
    {
        return match ($platform) {
            'facebook' => self::parseFacebook($json),
            'instagram' => self::parseInstagram($json),
            'x' => self::parseX($json, $account),
            'linkedin' => self::parseLinkedIn($json),
            default => [],
        };
    }

    /** @param array<string, mixed> $json */
    private static function parseFacebook(array $json): array
    {
        $items = [];
        foreach ($json['data'] ?? [] as $row) {
            if (! is_array($row) || empty($row['id'])) {
                continue;
            }
            $images = [];
            if (! empty($row['full_picture']) && is_string($row['full_picture'])) {
                $images[] = $row['full_picture'];
            }
            foreach ($row['attachments']['data'] ?? [] as $attachment) {
                if (! is_array($attachment)) {
                    continue;
                }
                if (! empty($attachment['media']['image']['src'])) {
                    $images[] = $attachment['media']['image']['src'];
                }
                foreach ($attachment['subattachments']['data'] ?? [] as $sub) {
                    if (! empty($sub['media']['image']['src'])) {
                        $images[] = $sub['media']['image']['src'];
                    }
                }
            }
            $id = (string) $row['id'];
            $items[] = self::item(
                'facebook',
                $id,
                (string) ($row['message'] ?? ''),
                (string) ($row['created_time'] ?? ''),
                is_string($row['permalink_url'] ?? null) ? $row['permalink_url'] : 'https://www.facebook.com/'.$id,
                $images
            );
        }

        return $items;
    }

    /** @param array<string, mixed> $json */
    private static function parseInstagram(array $json): array
    {
        $items = [];
        foreach ($json['data'] ?? [] as $row) {
            if (! is_array($row) || empty($row['id'])) {
                continue;
            }
            $type = (string) ($row['media_type'] ?? '');
            $image = $type === 'VIDEO'
                ? ($row['thumbnail_url'] ?? $row['media_url'] ?? null)
                : ($row['media_url'] ?? $row['thumbnail_url'] ?? null);
            $items[] = self::item(
                'instagram',
                (string) $row['id'],
                (string) ($row['caption'] ?? ''),
                (string) ($row['timestamp'] ?? ''),
                is_string($row['permalink'] ?? null) ? $row['permalink'] : '',
                is_string($image) ? [$image] : []
            );
        }

        return $items;
    }

    /**
     * @param array<string, mixed> $json
     * @param array<string, mixed> $account
     */
    private static function parseX(array $json, array $account): array
    {
        $mediaByKey = [];
        foreach ($json['includes']['media'] ?? [] as $media) {
            if (is_array($media) && ! empty($media['media_key'])) {
                $mediaByKey[$media['media_key']] = $media;
            }
        }

        $handle = ltrim((string) ($account['display_name'] ?? ''), '@');
        $items = [];
        foreach ($json['data'] ?? [] as $row) {
            if (! is_array($row) || empty($row['id'])) {
                continue;
            }
            $images = [];
            foreach ($row['attachments']['media_keys'] ?? [] as $key) {
                $media = $mediaByKey[$key] ?? null;
                if (! is_array($media)) {
                    continue;
                }
                $image = ($media['type'] ?? '') === 'photo'
                    ? ($media['url'] ?? $media['preview_image_url'] ?? null)
                    : ($media['preview_image_url'] ?? null);
                if (is_string($image)) {
                    $images[] = $image;
                }
            }
            $id = (string) $row['id'];
            $url = $handle !== ''
                ? 'https://x.com/'.$handle.'/status/'.$id
                : 'https://x.com/i/status/'.$id;
            $items[] = self::item(
                'x',
                $id,
                (string) ($row['text'] ?? ''),
                (string) ($row['created_at'] ?? ''),
                $url,
                $images
            );
        }

        return $items;
    }

    /** @param array<string, mixed> $json */
    private static function parseLinkedIn(array $json): array
    {
        $items = [];
        foreach ($json['elements'] ?? [] as $row) {
            if (! is_array($row) || empty($row['id'])) {
                continue;
            }
            $id = (string) $row['id'];
            $stamp = $row['publishedAt'] ?? $row['createdAt'] ?? null;
            $published = '';
            if (is_numeric($stamp)) {
                $published = gmdate('c', (int) floor(((int) $stamp) / 1000));
            }
            $items[] = self::item(
                'linkedin',
                $id,
                (string) ($row['commentary'] ?? ''),
                $published,
                'https://www.linkedin.com/feed/update/'.$id,
                []
            );
        }

        return $items;
    }

    /**
     * @param list<string> $images
     * @return array<string, mixed>
     */
    private static function item(string $platform, string $id, string $body, string $publishedAt, string $url, array $images): array
    {
        $clean = [];
        foreach ($images as $image) {
            if (! is_string($image) || ! str_starts_with($image, 'https://')) {
                continue;
            }
            $clean[$image] = $image;
            if (count($clean) === 4) {
                break;
            }
        }
        if (! str_starts_with($url, 'https://')) {
            $url = '';
        }

        return [
            'platform' => $platform,
            'external_id' => $id,
            'body' => mb_substr(trim($body), 0, 2000),
            'published_at' => $publishedAt,
            'url' => $url,
            'images' => array_values($clean),
        ];
    }

    /** @param array<string, mixed> $json */
    private static function failureNote(string $platform, int $status, array $json): string
    {
        $label = Platforms::LABELS[$platform] ?? $platform;
        if ($platform === 'linkedin' && in_array($status, [401, 403], true)) {
            return 'LinkedIn Page: reconnect it to include posts published on LinkedIn. The LinkedIn app needs permission to read the Page.';
        }

        $message = $json['error']['message'] ?? $json['message'] ?? $json['detail'] ?? $json['title'] ?? '';
        if (! is_string($message) || trim($message) === '') {
            $message = 'Could not read posts (HTTP '.$status.').';
        }

        return $label.': '.self::safe($message);
    }

    private static function safe(string $message): string
    {
        $message = (string) preg_replace('/access_token=[^&\s]+/i', 'access_token=redacted', $message);
        $message = (string) preg_replace('/Bearer\s+\S+/i', 'Bearer redacted', $message);

        return mb_substr(trim($message), 0, 180);
    }
}
