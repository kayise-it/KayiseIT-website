<?php

namespace Kayise\CustomerCrm\Support;

/**
 * Shared M2M claim contract (aligned with Kit m2mClaims.js).
 * Machine tokens: typ=m2m or token_use=client_credentials; aud; sub client id; optional iss + company_id.
 */
class M2mClaims
{
    public const KNOWN_CLIENTS = ['website-m2m', 'kit-m2m', 'kayise-os', 'lmis-m2m', 'vine-hub', 'website', 'static'];

    public static function isMachineToken(array $payload): bool
    {
        if (($payload['typ'] ?? null) === 'm2m') {
            return true;
        }

        return ($payload['token_use'] ?? null) === 'client_credentials';
    }

    public static function assertAudience(array $payload, ?string $expected): bool
    {
        if (! $expected) {
            return true;
        }
        $aud = $payload['aud'] ?? null;
        if ($aud === null || $aud === '') {
            return true;
        }
        if (is_array($aud)) {
            return in_array($expected, $aud, true);
        }

        return $aud === $expected;
    }

    public static function normalize(array $payload): array
    {
        $sub = (string) ($payload['sub'] ?? 'unknown');

        return [
            'sub' => $sub,
            'typ' => $payload['typ'] ?? (($payload['token_use'] ?? null) === 'client_credentials' ? 'm2m' : null),
            'aud' => $payload['aud'] ?? null,
            'iss' => $payload['iss'] ?? null,
            'company_id' => isset($payload['company_id']) ? (string) $payload['company_id'] : null,
            'client_id' => $payload['client_id'] ?? $sub,
            'claims' => $payload,
        ];
    }
}
