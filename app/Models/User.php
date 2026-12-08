<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Laratrust\Traits\LaratrustUserTrait;
use Illuminate\Auth\Notifications\VerifyEmail;


class User extends Authenticatable implements MustVerifyEmail
{
    use Notifiable;
    use LaratrustUserTrait;
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'surname',
        'phone',
        'id_number',
        'age',
        'address',
        'province',
        'high_school',
        'year_of_completion',
        'qualification',
        'institution',
        'year_obtained',
        'cv_path',
        'id_copy_path',
        'qualification_copy_path',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password_set_at' => 'datetime',
    ];

    /**
     * Send the email verification notification.
     *
     * @return void
     */
    public function sendEmailVerificationNotification()
    {
        $this->notify(new VerifyEmail);
    }

    public function employee(): HasOne
    {
        return $this->hasOne(Employee::class);
    }

    public function isDashboardAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    /**
     * The only superadmin. Contract management, staff-list approval,
     * and access-control settings are limited to this account.
     */
    public const SUPERADMIN_EMAIL = 'thando@kayiseit.com';

    public function isSuperAdmin(): bool
    {
        return $this->hasRole('admin')
            && strcasecmp((string) $this->email, self::SUPERADMIN_EMAIL) === 0;
    }

    public function isStaffMember(): bool
    {
        if ($this->hasRole('staff') || $this->hasRole('admin')) {
            return true;
        }

        return $this->employee()->exists();
    }

    /**
     * Staff who have not chosen a password yet must do that before the dashboard.
     * The superadmin keeps the password already on that account.
     */
    public function mustCreatePassword(): bool
    {
        if ($this->isSuperAdmin() || $this->password_set_at !== null) {
            return false;
        }

        if ($this->hasRole('staff') || $this->employee()->exists()) {
            return true;
        }

        return $this->password === null || $this->password === '';
    }

    /**
     * Work-email sign-in with a blank password is only for a staff account that has not been claimed.
     */
    public function canSignInWithoutPassword(): bool
    {
        if ($this->isSuperAdmin() || ! $this->mustCreatePassword()) {
            return false;
        }

        return $this->hasRole('staff') || $this->hasRole('admin') || $this->employee()->exists();
    }

    public function syncStaffClaimed(): void
    {
        $this->employee?->markAccountClaimed();
    }

    public function canAccessDashboard(): bool
    {
        if ($this->hasRole('student')) {
            return false;
        }

        return $this->isDashboardAdmin() || $this->isStaffMember();
    }

    /**
     * Fine-grained staff permission check. Dashboard admins pass,
     * except contract permissions, which are superadmin only.
     */
    public function hasStaffPermission(string $permission): bool
    {
        $permission = self::canonicalStaffPermission($permission);

        if (in_array($permission, ['contracts.read', 'contracts.manage'], true)) {
            return $this->isSuperAdmin();
        }

        if ($this->isDashboardAdmin()) {
            return true;
        }

        if (method_exists($this, 'isAbleTo')) {
            return (bool) $this->isAbleTo($permission);
        }

        return false;
    }

    /**
     * Sales access: inquiries and converted clients share this set.
     */
    public function canAccessClients(): bool
    {
        return $this->hasAnyStaffPermission([
            'clients.read',
            'clients.create',
            'clients.update',
            'clients.delete',
            'clients.upload',
        ]);
    }

    public function canAccessSocial(): bool
    {
        return $this->hasAnyStaffPermission([
            'social.read',
            'social.create',
            'social.connect',
        ]);
    }

    public static function canonicalStaffPermission(string $permission): string
    {
        return match ($permission) {
            'leads.read', 'customers.read' => 'clients.read',
            'leads.upload' => 'clients.upload',
            'customers.create' => 'clients.create',
            'customers.update' => 'clients.update',
            'customers.delete' => 'clients.delete',
            default => $permission,
        };
    }

    /**
     * True if the user has any of the given permissions (or is admin).
     *
     * @param  list<string>  $permissions
     */
    public function hasAnyStaffPermission(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if ($this->hasStaffPermission($permission)) {
                return true;
            }
        }

        return false;
    }
}
