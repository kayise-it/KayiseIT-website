<?php

namespace App\Mcp;

use App\Models\User;
use App\Services\KayiseOsApiClientService;
use Laravel\Sanctum\PersonalAccessToken;

class Actor
{
    public function __construct(
        public readonly User $user,
        public readonly bool $machine,
    ) {
    }

    public static function fromToken(PersonalAccessToken $token): self
    {
        /** @var User $user */
        $user = $token->tokenable;

        return new self($user, KayiseOsApiClientService::isMachineUser($user));
    }

    public function allows(string $ability): bool
    {
        if (! $this->tokenAllows($ability)) {
            return false;
        }

        if ($this->machine) {
            return in_array($ability, config('mcp.read_abilities', []), true);
        }

        return match ($ability) {
            'catalog:read', 'staff:read' => $this->user->isStaffMember() || $this->user->canAccessDashboard(),
            'crm:read' => $this->user->hasStaffPermission('clients.read'),
            'crm:write' => $this->user->hasStaffPermission('clients.create')
                || $this->user->hasStaffPermission('clients.update'),
            'staff:write' => $this->user->isDashboardAdmin(),
            default => false,
        };
    }

    public function canMutateClients(string $permission): bool
    {
        if ($this->machine || ! $this->tokenAllows('crm:write')) {
            return false;
        }

        return $this->user->hasStaffPermission($permission);
    }

    public function canReadAnyStaffDetail(): bool
    {
        return $this->allows('staff:read') && ($this->machine || $this->user->isDashboardAdmin());
    }

    private function tokenAllows(string $ability): bool
    {
        $token = $this->user->currentAccessToken();
        if (! $token) {
            return false;
        }

        return $token->can($ability) || $token->can('*');
    }
}
