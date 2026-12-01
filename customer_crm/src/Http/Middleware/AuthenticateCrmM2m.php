<?php

namespace Kayise\CustomerCrm\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Kayise\CustomerCrm\Support\M2mClaims;
use Symfony\Component\HttpFoundation\Response;

/**
 * M2M auth for partner CRM routes. Accepts HS256 JWT (typ=m2m, aud=customer-crm)
 * or a static bearer token for local/dev. Never echoes secrets.
 * Claim shape aligned with Kit: iss, aud, sub, typ/token_use, company_id, exp.
 */
class AuthenticateCrmM2m
{
    public function handle(Request $request, Closure $next): Response
    {
        $allowedIps = config('customer_crm.m2m.allowed_ips', []);
        if (is_array($allowedIps) && $allowedIps !== []) {
            $ip = (string) $request->ip();
            if (! in_array($ip, $allowedIps, true)) {
                return response()->json(['message' => 'Forbidden'], 403);
            }
        }

        $header = (string) $request->header('Authorization', '');
        if (! preg_match('/^Bearer\s+(\S+)$/i', $header, $m)) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $token = $m[1];
        $static = (string) config('customer_crm.m2m.static_token', '');
        $secret = (string) config('customer_crm.m2m.jwt_secret', '');

        if ($static !== '' && hash_equals($static, $token)) {
            $request->attributes->set('crm_m2m', M2mClaims::normalize([
                'sub' => 'static',
                'typ' => 'm2m',
                'aud' => config('customer_crm.m2m.audience', 'customer-crm'),
                'iss' => config('customer_crm.m2m.issuer'),
            ]));

            return $next($request);
        }

        if ($secret !== '' && $this->verifyJwt($token, $secret, $request)) {
            return $next($request);
        }

        return response()->json(['message' => 'Unauthorized'], 401);
    }

    protected function verifyJwt(string $token, string $secret, Request $request): bool
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return false;
        }

        [$h64, $p64, $s64] = $parts;
        $header = json_decode($this->b64($h64), true);
        $payload = json_decode($this->b64($p64), true);

        if (! is_array($header) || ! is_array($payload)) {
            return false;
        }

        $alg = $header['alg'] ?? null;
        if ($alg !== config('customer_crm.m2m.algorithm', 'HS256')) {
            return false;
        }

        $expected = $this->b64url(hash_hmac('sha256', $h64.'.'.$p64, $secret, true));
        if (! hash_equals($expected, $s64)) {
            return false;
        }

        if (! M2mClaims::isMachineToken($payload)) {
            return false;
        }

        $aud = config('customer_crm.m2m.audience', 'customer-crm');
        if (! M2mClaims::assertAudience($payload, $aud)) {
            return false;
        }

        $expectedIss = config('customer_crm.m2m.issuer') ?: config('customer_crm.m2m.expected_iss');
        if ($expectedIss && isset($payload['iss']) && $payload['iss'] !== $expectedIss) {
            return false;
        }

        if (isset($payload['exp']) && (int) $payload['exp'] < time()) {
            return false;
        }

        $request->attributes->set('crm_m2m', M2mClaims::normalize($payload));

        return true;
    }

    protected function b64(string $data): string
    {
        $remainder = strlen($data) % 4;
        if ($remainder) {
            $data .= str_repeat('=', 4 - $remainder);
        }

        return (string) base64_decode(strtr($data, '-_', '+/'), true);
    }

    protected function b64url(string $raw): string
    {
        return rtrim(strtr(base64_encode($raw), '+/', '-_'), '=');
    }
}
