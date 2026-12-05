<?php

namespace App\Services\Social;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Cache;
use RuntimeException;

class OAuthService
{
    public const META_SCOPES = 'pages_show_list,pages_manage_posts,pages_read_engagement,instagram_basic,instagram_content_publish,instagram_manage_contents,business_management';

    public const META_PERSONAL_SCOPES = 'public_profile';

    public const X_SCOPES = 'tweet.read tweet.write users.read media.write offline.access';

    public const LINKEDIN_SCOPES = 'rw_organization_admin r_organization_social w_organization_social';

    public static function authorizeUrl(string $platform): string
    {
        $state = $platform.'.'.bin2hex(random_bytes(16));
        session(['social_oauth_state' => $state]);

        $url = match ($platform) {
            'facebook', 'instagram' => self::metaDialog($state, self::META_SCOPES),
            'facebook_personal' => self::metaDialog($state, self::META_PERSONAL_SCOPES),
            'x' => self::xDialog($state),
            'linkedin' => self::linkedInDialog($state, 'linkedin', self::LINKEDIN_SCOPES),
            default => throw new RuntimeException("Unknown platform: $platform"),
        };

        Cache::put(self::stateKey($state), [
            'user_id' => (int) auth()->id(),
            'verifier' => (string) session('social_oauth_verifier', ''),
        ], now()->addMinutes(15));

        return $url;
    }

    /**
     * Facebook sends the browser to localhost while the dashboard login
     * may be on 127.0.0.1. The state lives in cache so the callback can
     * finish without that other host's session cookie.
     *
     * @return array{user_id: int, verifier: string}|null
     */
    public static function pullState(string $state): ?array
    {
        if (preg_match('/^[a-z_]+\\.[a-f0-9]{32}$/', $state) !== 1) {
            return null;
        }

        $pending = Cache::pull(self::stateKey($state));
        if (! is_array($pending) || ! isset($pending['user_id'])) {
            return null;
        }

        return [
            'user_id' => (int) $pending['user_id'],
            'verifier' => (string) ($pending['verifier'] ?? ''),
        ];
    }

    private static function stateKey(string $state): string
    {
        return 'social_oauth:'.$state;
    }

    public static function handleCallback(string $platform, string $code): string
    {
        return match ($platform) {
            'facebook', 'instagram' => self::completeMeta($code),
            'facebook_personal' => self::completeFacebookPersonal($code),
            'x' => self::completeX($code),
            'linkedin' => self::completeLinkedIn($code),
            default => throw new RuntimeException("Unknown platform: $platform"),
        };
    }

    private static function metaDialog(string $state, string $scopes): string
    {
        $version = SocialConfig::get('meta.graph_version');

        return "https://www.facebook.com/$version/dialog/oauth?".http_build_query([
            'client_id' => SocialConfig::get('meta.app_id'),
            'redirect_uri' => SocialConfig::redirectUri(),
            'state' => $state,
            'scope' => $scopes,
            'response_type' => 'code',
        ]);
    }

    private static function xDialog(string $state): string
    {
        $verifier = rtrim(strtr(base64_encode(random_bytes(48)), '+/', '-_'), '=');
        session(['social_oauth_verifier' => $verifier]);
        $challenge = rtrim(strtr(base64_encode(hash('sha256', $verifier, true)), '+/', '-_'), '=');

        return 'https://x.com/i/oauth2/authorize?'.http_build_query([
            'response_type' => 'code',
            'client_id' => SocialConfig::get('x.client_id'),
            'redirect_uri' => SocialConfig::redirectUri(),
            'scope' => self::X_SCOPES,
            'state' => $state,
            'code_challenge' => $challenge,
            'code_challenge_method' => 'S256',
        ]);
    }

    private static function linkedInDialog(string $state, string $platform, string $scopes): string
    {
        $app = SocialConfig::linkedInApp($platform);

        return 'https://www.linkedin.com/oauth/v2/authorization?'.http_build_query([
            'response_type' => 'code',
            'client_id' => $app['client_id'],
            'redirect_uri' => SocialConfig::redirectUri(),
            'state' => $state,
            'scope' => $scopes,
        ]);
    }

    /** @return array{user_token: string, expires_in: ?int} */
    private static function exchangeMetaUserToken(string $code): array
    {
        $version = SocialConfig::get('meta.graph_version');
        $client = new Client(['base_uri' => 'https://graph.facebook.com/']);
        $response = $client->get("$version/oauth/access_token", [
            'query' => [
                'client_id' => SocialConfig::get('meta.app_id'),
                'client_secret' => SocialConfig::get('meta.app_secret'),
                'redirect_uri' => SocialConfig::redirectUri(),
                'code' => $code,
            ],
        ]);
        $shortToken = json_decode((string) $response->getBody(), true)['access_token'];

        $response = $client->get("$version/oauth/access_token", [
            'query' => [
                'grant_type' => 'fb_exchange_token',
                'client_id' => SocialConfig::get('meta.app_id'),
                'client_secret' => SocialConfig::get('meta.app_secret'),
                'fb_exchange_token' => $shortToken,
            ],
        ]);
        $data = json_decode((string) $response->getBody(), true);

        return [
            'user_token' => $data['access_token'],
            'expires_in' => isset($data['expires_in']) ? (int) $data['expires_in'] : null,
        ];
    }

    private static function completeMeta(string $code): string
    {
        $version = SocialConfig::get('meta.graph_version');
        $client = new Client(['base_uri' => 'https://graph.facebook.com/']);
        $meta = self::exchangeMetaUserToken($code);
        $pages = self::metaPages($client, $version, $meta['user_token']);
        $page = self::kayiseFacebookPage($pages);
        TokenStore::save('facebook', $page['name'], $page['access_token'], null, null, $page['id'], $page['id']);
        $summary = 'Facebook Page "'.$page['name'].'"';

        if (! empty($page['instagram_business_account']['id'])) {
            $ig = $page['instagram_business_account'];
            TokenStore::save(
                'instagram',
                '@'.($ig['username'] ?? $ig['id']),
                $page['access_token'],
                null,
                null,
                $ig['id'],
                $page['id']
            );
            $summary .= ' and Instagram @'.($ig['username'] ?? $ig['id']);
        } else {
            $summary .= ' (no Instagram professional account linked to this Page)';
        }

        return $summary.' connected.';
    }

    /** @return list<array<string, mixed>> */
    private static function metaPages(Client $client, string $version, string $userToken): array
    {
        $pages = [];
        $next = null;
        do {
            $response = $next === null
                ? $client->get("$version/me/accounts", [
                    'query' => [
                        'fields' => 'id,name,username,access_token,instagram_business_account{id,username}',
                        'access_token' => $userToken,
                        'limit' => 100,
                    ],
                ])
                : $client->get($next);
            $body = json_decode((string) $response->getBody(), true);
            foreach ($body['data'] ?? [] as $page) {
                if (! empty($page['id']) && ! empty($page['access_token'])) {
                    $pages[] = $page;
                }
            }
            $next = $body['paging']['next'] ?? null;
        } while (is_string($next) && $next !== '');

        return $pages;
    }

    /** @param list<array<string, mixed>> $pages */
    private static function kayiseFacebookPage(array $pages): array
    {
        if ($pages === []) {
            throw new RuntimeException('No Facebook Page found on this account. Create a Page first.');
        }

        $matches = array_values(array_filter(
            $pages,
            fn (array $page): bool => self::isKayiseIdentity((string) ($page['name'] ?? ''), (string) ($page['username'] ?? ''))
        ));
        foreach ($matches as $page) {
            if (strcasecmp((string) ($page['username'] ?? ''), 'kayiseit') === 0) {
                return $page;
            }
        }
        if ($matches !== []) {
            return $matches[0];
        }

        $names = implode(', ', array_map(
            fn (array $page): string => (string) ($page['name'] ?? $page['id']),
            $pages
        ));

        throw new RuntimeException('KAYISE IT was not among the Facebook Pages on this login ('.$names.'). Connect with the account that manages the KAYISE IT Page.');
    }

    private static function isKayiseIdentity(string $name, string $username): bool
    {
        return (bool) preg_match('/kayise\s*it/i', $name) || strcasecmp($username, 'kayiseit') === 0;
    }

    private static function completeFacebookPersonal(string $code): string
    {
        $version = SocialConfig::get('meta.graph_version');
        $client = new Client(['base_uri' => 'https://graph.facebook.com/']);
        $meta = self::exchangeMetaUserToken($code);
        $response = $client->get("$version/me", [
            'query' => ['fields' => 'id,name', 'access_token' => $meta['user_token']],
        ]);
        $profile = json_decode((string) $response->getBody(), true);
        TokenStore::save(
            'facebook_personal',
            $profile['name'] ?? 'Facebook profile',
            $meta['user_token'],
            null,
            $meta['expires_in'],
            $profile['id'] ?? '',
            null,
            ['account_type' => 'personal']
        );

        return 'Facebook personal profile "'.($profile['name'] ?? $profile['id']).'" connected.';
    }

    private static function completeX(string $code): string
    {
        $verifier = (string) session()->pull('social_oauth_verifier', '');
        $client = new Client();
        $response = $client->post('https://api.x.com/2/oauth2/token', [
            'auth' => [SocialConfig::get('x.client_id'), SocialConfig::get('x.client_secret')],
            'form_params' => [
                'grant_type' => 'authorization_code',
                'code' => $code,
                'redirect_uri' => SocialConfig::redirectUri(),
                'code_verifier' => $verifier,
            ],
        ]);
        $token = json_decode((string) $response->getBody(), true);
        $response = $client->get('https://api.x.com/2/users/me', [
            'headers' => ['Authorization' => 'Bearer '.$token['access_token']],
        ]);
        $user = json_decode((string) $response->getBody(), true)['data'];
        TokenStore::save(
            'x',
            '@'.$user['username'],
            $token['access_token'],
            $token['refresh_token'] ?? null,
            $token['expires_in'] ?? 7200,
            $user['id']
        );

        return 'X account @'.$user['username'].' connected.';
    }

    private static function completeLinkedIn(string $code): string
    {
        $app = SocialConfig::linkedInApp('linkedin');
        $token = self::exchangeLinkedInToken($app, $code);
        $api = new Client([
            'base_uri' => 'https://api.linkedin.com/',
            'headers' => [
                'Authorization' => 'Bearer '.$token['access_token'],
                'LinkedIn-Version' => SocialConfig::get('linkedin_api_version'),
                'X-Restli-Protocol-Version' => '2.0.0',
            ],
        ]);
        $response = $api->get('rest/organizationAcls', [
            'query' => ['q' => 'roleAssignee', 'role' => 'ADMINISTRATOR', 'state' => 'APPROVED'],
        ]);
        $acls = json_decode((string) $response->getBody(), true)['elements'] ?? [];
        if ($acls === []) {
            throw new RuntimeException('No LinkedIn Company Page found where you are an administrator.');
        }

        $pages = [];
        foreach ($acls as $acl) {
            $orgUrn = (string) ($acl['organization'] ?? '');
            $orgId = substr($orgUrn, (int) strrpos($orgUrn, ':') + 1);
            if ($orgId === '' || $orgId === $orgUrn) {
                continue;
            }
            $orgName = 'LinkedIn Page '.$orgId;
            try {
                $org = json_decode((string) $api->get("rest/organizations/$orgId")->getBody(), true);
                $orgName = $org['localizedName'] ?? $orgName;
            } catch (\Throwable) {
            }
            $pages[] = ['id' => $orgId, 'name' => $orgName];
        }
        if ($pages === []) {
            throw new RuntimeException('LinkedIn returned company pages, but none had a usable organization id.');
        }

        $chosen = null;
        foreach ($pages as $page) {
            if (preg_match('/kayise\s*it/i', $page['name'])) {
                $chosen = $page;
                break;
            }
        }
        if ($chosen === null && count($pages) === 1) {
            $chosen = $pages[0];
        }
        if ($chosen === null) {
            throw new RuntimeException('Kayise IT was not among the LinkedIn Pages you administer ('.implode(', ', array_column($pages, 'name')).').');
        }

        TokenStore::save(
            'linkedin',
            $chosen['name'],
            $token['access_token'],
            $token['refresh_token'] ?? null,
            $token['expires_in'] ?? 5184000,
            $chosen['id'],
            $chosen['id']
        );

        return 'LinkedIn Company Page "'.$chosen['name'].'" connected.';
    }

    /** @param array{client_id: string, client_secret: string} $app */
    private static function exchangeLinkedInToken(array $app, string $code): array
    {
        $client = new Client();
        $response = $client->post('https://www.linkedin.com/oauth/v2/accessToken', [
            'form_params' => [
                'grant_type' => 'authorization_code',
                'code' => $code,
                'redirect_uri' => SocialConfig::redirectUri(),
                'client_id' => $app['client_id'],
                'client_secret' => $app['client_secret'],
            ],
        ]);

        return json_decode((string) $response->getBody(), true);
    }
}
