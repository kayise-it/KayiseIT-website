<?php

namespace App\Services\Social;

use App\Models\SocialAccount;
use GuzzleHttp\Client;
use RuntimeException;

class TokenStore
{
    public static function get(string $platform): ?SocialAccount
    {
        return SocialAccount::query()->where('platform', $platform)->first();
    }

    /** @return array<string, SocialAccount> */
    public static function all(): array
    {
        $accounts = [];
        foreach (SocialAccount::query()->get() as $account) {
            $accounts[$account->platform] = $account;
        }

        return $accounts;
    }

    /**
     * @param array<string, mixed>|null $extra
     */
    public static function save(
        string $platform,
        string $displayName,
        string $accessToken,
        ?string $refreshToken = null,
        ?int $expiresIn = null,
        string $platformUserId = '',
        ?string $pageId = null,
        ?array $extra = null
    ): SocialAccount {
        return SocialAccount::query()->updateOrCreate(
            ['platform' => $platform],
            [
                'display_name' => $displayName,
                'access_token' => $accessToken,
                'refresh_token' => $refreshToken,
                'token_expires_at' => $expiresIn ? now()->addSeconds($expiresIn) : null,
                'platform_user_id' => $platformUserId,
                'page_id' => $pageId,
                'extra' => $extra,
            ]
        );
    }

    /**
     * @return array<string, mixed>
     */
    public static function fresh(string $platform): array
    {
        $account = self::get($platform);
        if (! $account) {
            throw new RuntimeException((Platforms::LABELS[$platform] ?? $platform).' is not connected.');
        }

        $expiresAt = $account->token_expires_at?->getTimestamp();
        if ($expiresAt === null || $expiresAt > time() + 600) {
            return $account->toPublisherArray();
        }

        return match ($platform) {
            'facebook', 'facebook_personal', 'instagram' => self::refreshMeta($account),
            'x' => self::refreshX($account),
            'linkedin' => self::refreshLinkedIn($account),
            default => $account->toPublisherArray(),
        };
    }

    /** @return array<string, mixed> */
    private static function refreshMeta(SocialAccount $account): array
    {
        $version = SocialConfig::get('meta.graph_version');
        $client = new Client(['base_uri' => 'https://graph.facebook.com/']);
        $response = $client->get("$version/oauth/access_token", [
            'query' => [
                'grant_type' => 'fb_exchange_token',
                'client_id' => SocialConfig::get('meta.app_id'),
                'client_secret' => SocialConfig::get('meta.app_secret'),
                'fb_exchange_token' => $account->access_token,
            ],
        ]);
        $data = json_decode((string) $response->getBody(), true);
        $account->access_token = $data['access_token'];
        $account->token_expires_at = isset($data['expires_in']) ? now()->addSeconds((int) $data['expires_in']) : null;
        $account->save();

        return $account->toPublisherArray();
    }

    /** @return array<string, mixed> */
    private static function refreshX(SocialAccount $account): array
    {
        if (! $account->refresh_token) {
            throw new RuntimeException('X token expired. Reconnect X from Social.');
        }
        $client = new Client();
        $response = $client->post('https://api.x.com/2/oauth2/token', [
            'auth' => [SocialConfig::get('x.client_id'), SocialConfig::get('x.client_secret')],
            'form_params' => [
                'grant_type' => 'refresh_token',
                'refresh_token' => $account->refresh_token,
            ],
        ]);
        $data = json_decode((string) $response->getBody(), true);
        $account->access_token = $data['access_token'];
        $account->refresh_token = $data['refresh_token'] ?? $account->refresh_token;
        $account->token_expires_at = isset($data['expires_in']) ? now()->addSeconds((int) $data['expires_in']) : null;
        $account->save();

        return $account->toPublisherArray();
    }

    /** @return array<string, mixed> */
    private static function refreshLinkedIn(SocialAccount $account): array
    {
        if (! $account->refresh_token) {
            throw new RuntimeException('LinkedIn token expired. Reconnect LinkedIn from Social.');
        }
        $app = SocialConfig::linkedInApp($account->platform);
        $client = new Client();
        $response = $client->post('https://www.linkedin.com/oauth/v2/accessToken', [
            'form_params' => [
                'grant_type' => 'refresh_token',
                'refresh_token' => $account->refresh_token,
                'client_id' => $app['client_id'],
                'client_secret' => $app['client_secret'],
            ],
        ]);
        $data = json_decode((string) $response->getBody(), true);
        $account->access_token = $data['access_token'];
        $account->refresh_token = $data['refresh_token'] ?? $account->refresh_token;
        $account->token_expires_at = isset($data['expires_in']) ? now()->addSeconds((int) $data['expires_in']) : null;
        $account->save();

        return $account->toPublisherArray();
    }
}
