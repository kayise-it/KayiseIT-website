<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class OidcService
{
    protected ?array $discovery = null;

    public function enabled(): bool
    {
        return (bool) config('oidc.enabled')
            && filled(config('oidc.issuer'))
            && filled(config('oidc.client_id'));
    }

    public function discovery(): array
    {
        if ($this->discovery !== null) {
            return $this->discovery;
        }

        $issuer = config('oidc.issuer');
        $cacheKey = 'oidc.discovery.'.md5($issuer);

        $this->discovery = Cache::remember($cacheKey, 3600, function () use ($issuer) {
            $response = Http::timeout(10)->get($issuer.'/.well-known/openid-configuration');
            if (! $response->successful()) {
                throw new RuntimeException('OIDC discovery failed');
            }

            return $response->json();
        });

        return $this->discovery;
    }

    public function authorizationUrl(string $state, ?string $nonce = null): string
    {
        $meta = $this->discovery();
        $params = [
            'client_id' => config('oidc.client_id'),
            'redirect_uri' => config('oidc.redirect_uri'),
            'response_type' => 'code',
            'scope' => config('oidc.scopes', 'openid email profile'),
            'state' => $state,
        ];
        if ($nonce) {
            $params['nonce'] = $nonce;
        }

        return $meta['authorization_endpoint'].'?'.http_build_query($params);
    }

    public function exchangeCode(string $code): array
    {
        $meta = $this->discovery();
        $response = Http::asForm()
            ->timeout(15)
            ->post($meta['token_endpoint'], [
                'grant_type' => 'authorization_code',
                'code' => $code,
                'redirect_uri' => config('oidc.redirect_uri'),
                'client_id' => config('oidc.client_id'),
                'client_secret' => config('oidc.client_secret'),
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('OIDC token exchange failed');
        }

        return $response->json();
    }

    public function endSessionUrl(?string $idToken, ?string $postLogoutRedirect = null): string
    {
        $meta = $this->discovery();
        $endpoint = $meta['end_session_endpoint'] ?? null;
        if (! $endpoint) {
            throw new RuntimeException('OIDC end_session_endpoint missing');
        }

        $params = [
            'post_logout_redirect_uri' => $postLogoutRedirect ?: config('oidc.post_logout_redirect_uri'),
            'client_id' => config('oidc.client_id'),
        ];
        if ($idToken) {
            $params['id_token_hint'] = $idToken;
        }

        return $endpoint.'?'.http_build_query($params);
    }

    /**
     * Decode and validate ID token claims (iss/aud/exp). Signature trusted via
     * confidential client TLS token exchange with Keycloak.
     */
    public function claimsFromIdToken(string $idToken): array
    {
        $parts = explode('.', $idToken);
        if (count($parts) < 2) {
            throw new RuntimeException('Invalid ID token');
        }

        $payload = json_decode($this->base64UrlDecode($parts[1]), true);
        if (! is_array($payload)) {
            throw new RuntimeException('Invalid ID token payload');
        }

        $issuer = config('oidc.issuer');
        if (($payload['iss'] ?? null) !== $issuer) {
            throw new RuntimeException('Invalid ID token issuer');
        }

        $aud = $payload['aud'] ?? null;
        $clientId = config('oidc.client_id');
        $audOk = $aud === $clientId || (is_array($aud) && in_array($clientId, $aud, true));
        if (! $audOk) {
            throw new RuntimeException('Invalid ID token audience');
        }

        if (($payload['exp'] ?? 0) < time()) {
            throw new RuntimeException('ID token expired');
        }

        return $payload;
    }

    public function newState(): string
    {
        return Str::random(40);
    }

    protected function base64UrlDecode(string $data): string
    {
        $remainder = strlen($data) % 4;
        if ($remainder) {
            $data .= str_repeat('=', 4 - $remainder);
        }

        return (string) base64_decode(strtr($data, '-_', '+/'));
    }
}
