<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceProposal extends Model
{
    public const STATUS_DRAFT = 'draft';

    public const STATUS_SENT = 'sent';

    public const STATUS_ACCEPTED = 'accepted';

    protected $fillable = [
        'service_id',
        'created_by',
        'reference',
        'client_name',
        'client_company',
        'client_email',
        'intro',
        'terms',
        'next_steps',
        'default_margin_percent',
        'currency',
        'status',
    ];

    protected $casts = [
        'default_margin_percent' => 'decimal:2',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function lines(): HasMany
    {
        return $this->hasMany(ServiceProposalLine::class)->orderBy('sort_order');
    }

    public function includedLines()
    {
        return $this->lines->where('included', true)->values();
    }

    public function totalOneOff(): float
    {
        return (float) $this->includedLines()->sum(fn (ServiceProposalLine $line) => (float) $line->sell_one_off);
    }

    public function totalMonthly(): float
    {
        return (float) $this->includedLines()->sum(fn (ServiceProposalLine $line) => (float) $line->sell_monthly);
    }
}
