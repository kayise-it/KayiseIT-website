<?php

namespace Kayise\CustomerCrm\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Individual CRM record (lead or converted customer) — a person, not a company.
 * Persists on the existing `clients` table. B2B companies live in crm_companies.
 */
class Customer extends Model
{
    use HasFactory;
    use SoftDeletes;

    public const KIND_LEAD = 'lead';
    public const KIND_CLIENT = 'client';

    public const PARTY_TYPE = 'individual';

    public const PIPELINE_NEW = 'new';
    public const PIPELINE_CONTACTED = 'contacted';
    public const PIPELINE_QUALIFIED = 'qualified';
    public const PIPELINE_WON = 'won';
    public const PIPELINE_LOST = 'lost';
    public const PIPELINE_ARCHIVED = 'archived';

    protected $table = 'clients';

    protected $fillable = [
        'user_id',
        'owner_user_id',
        'kit_customer_id',
        'kit_lead_id',
        'kit_shared_at',
        'name',
        'surname',
        'email',
        'phone',
        'company',
        'title',
        'address',
        'province',
        'industry',
        'lead_source',
        'status',
        'pipeline_status',
        'stage',
        'priority',
        'expected_value',
        'inquiry_subject',
        'inquiry_message',
        'converted_at',
        'next_follow_up_at',
        'last_contacted_at',
        'tags',
        'qualification',
        'archived_at',
        'archive_reason',
    ];

    protected $casts = [
        'converted_at' => 'datetime',
        'kit_shared_at' => 'datetime',
        'next_follow_up_at' => 'datetime',
        'last_contacted_at' => 'datetime',
        'archived_at' => 'datetime',
        'expected_value' => 'decimal:2',
        'tags' => 'array',
        'qualification' => 'array',
    ];

    public function notes(): HasMany
    {
        return $this->hasMany(CustomerNote::class, 'customer_id')->orderByDesc('created_at');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(CustomerTask::class, 'customer_id')->orderBy('due_at');
    }

    public function activities(): HasMany
    {
        return $this->hasMany(CustomerActivity::class, 'customer_id')->orderByDesc('made_at');
    }

    public function audits(): HasMany
    {
        return $this->hasMany(CustomerAudit::class, 'customer_id')->orderByDesc('created_at');
    }

    public function commissionDeals(): HasMany
    {
        return $this->hasMany(CommissionDeal::class, 'customer_id')->orderByDesc('id');
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'owner_user_id');
    }

    public function companies(): BelongsToMany
    {
        return $this->belongsToMany(
            Company::class,
            'crm_company_representatives',
            'customer_id',
            'company_id'
        )
            ->using(CompanyRepresentative::class)
            ->withPivot(['id', 'role', 'title', 'is_primary'])
            ->withTimestamps();
    }

    public function companyLinks(): HasMany
    {
        return $this->hasMany(CompanyRepresentative::class, 'customer_id');
    }

    public function billingPartyId(): string
    {
        return self::PARTY_TYPE.':'.$this->id;
    }

    public function isLead(): bool
    {
        return $this->status !== self::KIND_CLIENT;
    }

    public function isConvertedClient(): bool
    {
        return $this->status === self::KIND_CLIENT;
    }

    public function displayName(): string
    {
        $full = trim(implode(' ', array_filter([(string) $this->name, (string) $this->surname])));
        if ($full !== '') {
            return $full;
        }
        if (filled($this->company)) {
            return (string) $this->company;
        }

        return (string) ($this->email ?: 'Record #'.$this->id);
    }

    public function contactPerson(): string
    {
        $full = trim(implode(' ', array_filter([(string) $this->name, (string) $this->surname])));

        return $full !== '' ? $full : $this->displayName();
    }

    public function statusLabel(): string
    {
        return $this->isConvertedClient() ? 'Client' : 'Lead';
    }

    public function markAsClient(): void
    {
        if ($this->isConvertedClient()) {
            return;
        }

        $this->status = self::KIND_CLIENT;
        $this->pipeline_status = self::PIPELINE_WON;
        $this->stage = 'Won';
        $this->converted_at = $this->converted_at ?? now();
        $this->save();
    }

    public function scopeLeads($query)
    {
        return $query->where('status', self::KIND_LEAD);
    }

    public function scopeConverted($query)
    {
        return $query->where('status', self::KIND_CLIENT);
    }

    public function scopePipeline($query, string $status)
    {
        return $query->where('pipeline_status', $status);
    }

    public function scopeActive($query)
    {
        return $query->whereNull('archived_at');
    }
}
