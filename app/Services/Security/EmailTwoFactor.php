<?php

namespace App\Services\Security;

use App\Mail\TwoFactorCode;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;

class EmailTwoFactor
{
    public function enabled(): bool
    {
        return (bool) config('security.two_factor_enabled');
    }

    public function issue(User $user, bool $resend = false): void
    {
        $key = $this->cacheKey($user);

        if (! $resend && Cache::has($key)) {
            return;
        }

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        Cache::put(
            $key,
            hash_hmac('sha256', $code, (string) config('app.key')),
            now()->addMinutes((int) config('security.two_factor_expires_minutes', 10))
        );

        Mail::to($user->email)->send(new TwoFactorCode($user, $code));
    }

    public function check(User $user, string $code): bool
    {
        $known = Cache::get($this->cacheKey($user));
        $given = preg_replace('/\s+/', '', $code) ?? '';

        if (! is_string($known) || $given === '') {
            return false;
        }

        return hash_equals($known, hash_hmac('sha256', $given, (string) config('app.key')));
    }

    public function clear(User $user): void
    {
        Cache::forget($this->cacheKey($user));
    }

    private function cacheKey(User $user): string
    {
        return 'security.two_factor.'.$user->id;
    }
}
