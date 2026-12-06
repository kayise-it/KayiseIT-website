<?php

namespace App\Services\Social;

class SocialConfig
{
    public static function get(string $key, mixed $default = null): mixed
    {
        $value = config('social');
        foreach (explode('.', $key) as $part) {
            if (! is_array($value) || ! array_key_exists($part, $value)) {
                return $default;
            }
            $value = $value[$part];
        }

        return $value;
    }

    /**
     * @return array{client_id: string, client_secret: string}
     */
    public static function linkedInApp(string $platform): array
    {
        return [
            'client_id' => (string) self::get('linkedin.client_id'),
            'client_secret' => (string) self::get('linkedin.client_secret'),
        ];
    }

    public static function redirectUri(): string
    {
        $configured = (string) self::get('oauth_redirect_uri', '');
        if ($configured !== '') {
            return $configured;
        }

        return self::preferLocalhost(route('dashboard.social.callback'));
    }

    public static function connectUrl(string $platform): string
    {
        return route('dashboard.social.connect', $platform);
    }

    /**
     * Facebook rejects raw IP callbacks such as 127.0.0.1. The hostname
     * localhost is the HTTP exception while a Meta app is in Development mode.
     */
    private static function preferLocalhost(string $url): string
    {
        $parts = parse_url($url);
        if (! is_array($parts) || ($parts['host'] ?? '') !== '127.0.0.1') {
            return $url;
        }

        $scheme = $parts['scheme'] ?? 'http';
        $port = isset($parts['port']) ? ':'.$parts['port'] : '';
        $path = $parts['path'] ?? '';
        $query = isset($parts['query']) ? '?'.$parts['query'] : '';

        return $scheme.'://localhost'.$port.$path.$query;
    }

    public static function mediaUrl(string $relativePath): string
    {
        $base = (string) self::get('media_base_url', '');
        if ($base === '') {
            return asset('storage/social/'.$relativePath);
        }

        return $base.'/'.ltrim($relativePath, '/');
    }
}
