<?php

namespace App\Services;

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Sanctum\NewAccessToken;
use Laravel\Sanctum\PersonalAccessToken;

class KayiseOsApiClientService
{
    public const EMAIL = 'os-bot@kayiseit.com';

    public const TOKEN_PREFIX = 'kayise-os';

    /**
     * Dedicated machine account used by KAYISE OS (not a human login).
     */
    public function ensureMachineUser(): User
    {
        $user = User::query()->firstOrCreate(
            ['email' => self::EMAIL],
            [
                'name' => 'KAYISE OS',
                'surname' => 'Bot',
                'password' => Hash::make(Str::random(64)),
                'email_verified_at' => now(),
            ]
        );

        if (! $user->email_verified_at) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        $adminRole = Role::query()->where('name', 'admin')->first();
        if ($adminRole && ! $user->hasRole('admin')) {
            $user->attachRole($adminRole->name);
        }

        return $user->fresh();
    }

    /**
     * @return Collection<int, PersonalAccessToken>
     */
    public function tokens(): Collection
    {
        return $this->ensureMachineUser()
            ->tokens()
            ->where('name', 'like', self::TOKEN_PREFIX.'%')
            ->orderByDesc('id')
            ->get();
    }

    public function createToken(?string $label = null, bool $revokeOthers = true): NewAccessToken
    {
        $user = $this->ensureMachineUser();

        if ($revokeOthers) {
            $user->tokens()
                ->where('name', 'like', self::TOKEN_PREFIX.'%')
                ->delete();
        }

        $suffix = $label ? Str::slug($label) : now()->format('Ymd-His');
        $name = self::TOKEN_PREFIX.':'.$suffix;

        return $user->createToken($name, config('mcp.read_abilities', [
            'catalog:read',
            'staff:read',
            'crm:read',
        ]));
    }

    public function revokeToken(int $tokenId): bool
    {
        $token = $this->ensureMachineUser()
            ->tokens()
            ->where('name', 'like', self::TOKEN_PREFIX.'%')
            ->where('id', $tokenId)
            ->first();

        if (! $token) {
            return false;
        }

        $token->delete();

        return true;
    }

    public static function isMachineUser(?User $user): bool
    {
        return $user && strcasecmp((string) $user->email, self::EMAIL) === 0;
    }
}
