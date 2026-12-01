<?php

namespace Kayise\CustomerCrm\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * B2B company customer — separate from individual customers (clients).
 * Must have at least one representative (individual Customer) for human contact.
 */
class Company extends Model
{
    use SoftDeletes;

    public const KIND_LEAD = 'lead';
    public const KIND_CLIENT = 'client';

    public const PARTY_TYPE = 'company';

    protected $table = 'crm_companies';

    protected $fillable = [
        'name',
        'registration_number',
        'vat_number',
        'email',
        'phone',
        'website',
        'address',
        'province',
        'industry',
        'status',
        'owner_user_id',
        'kit_customer_id',
        'kit_shared_at',
        'archived_at',
        'archive_reason',
    ];

    protected $casts = [
        'kit_shared_at' => 'datetime',
        'archived_at' => 'datetime',
    ];

    public function representatives(): BelongsToMany
    {
        return $this->belongsToMany(
            Customer::class,
            'crm_company_representatives',
            'company_id',
            'customer_id'
        )
            ->using(CompanyRepresentative::class)
            ->withPivot(['id', 'role', 'title', 'is_primary'])
            ->withTimestamps();
    }

    public function representativeLinks(): HasMany
    {
        return $this->hasMany(CompanyRepresentative::class, 'company_id');
    }

    public function primaryRepresentative(): BelongsToMany
    {
        return $this->representatives()->wherePivot('is_primary', true);
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'owner_user_id');
    }

    public function billingPartyId(): string
    {
        return self::PARTY_TYPE.':'.$this->id;
    }

    public function displayName(): string
    {
        return (string) ($this->name ?: 'Company #'.$this->id);
    }

    public function scopeActive($query)
    {
        return $query->whereNull('archived_at');
    }

    public function isConvertedClient(): bool
    {
        return $this->status === self::KIND_CLIENT;
    }
}
