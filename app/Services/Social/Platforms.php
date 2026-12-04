<?php

namespace App\Services\Social;

class Platforms
{
    public const LABELS = [
        'facebook' => 'Facebook Page',
        'facebook_personal' => 'Facebook (personal)',
        'instagram' => 'Instagram',
        'x' => 'X',
        'linkedin' => 'LinkedIn Page',
    ];

    /** @return list<string> */
    public static function keys(): array
    {
        return array_keys(self::LABELS);
    }

    public static function hasCredentials(string $platform): bool
    {
        return match ($platform) {
            'facebook', 'instagram', 'facebook_personal' => SocialConfig::get('meta.app_id') !== '',
            'x' => SocialConfig::get('x.client_id') !== '',
            'linkedin' => SocialConfig::linkedInApp($platform)['client_id'] !== '',
            default => false,
        };
    }
}
