<?php

namespace Kayise\CustomerCrm\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CommissionDeal extends Model
{
    public const TYPE_NEW_CLIENT = 'new_client';
    public const TYPE_UPSELL = 'upsell';
    public const TYPE_RECURRING = 'recurring';
    public const TYPE_STRATEGIC = 'strategic';

    public const MODE_SOLO = 'solo';
    public const MODE_SPLIT = 'split';

    public const STATUS_OPEN = 'open';
    public const STATUS_CLOSED = 'closed';
    public const STATUS_CANCELLED = 'cancelled';

    protected $table = 'crm_commission_deals';

    protected $fillable = [
        'customer_id',
        'deal_type',
        'attribution_mode',
        'originator_user_id',
        'closer_user_id',
        'title',
        'kit_invoice_id',
        'external_reference',
        'revenue_ex_vat',
        'delivery_cost',
        'gross_profit',
        'strategic_rate',
        'recurring_month',
        'deal_date',
        'status',
        'amount_invoiced',
        'amount_collected',
        'rate_snapshot',
        'created_by_user_id',
        'notes',
    ];

    protected $casts = [
        'revenue_ex_vat' => 'decimal:2',
        'delivery_cost' => 'decimal:2',
        'gross_profit' => 'decimal:2',
        'strategic_rate' => 'decimal:4',
        'amount_invoiced' => 'decimal:2',
        'amount_collected' => 'decimal:2',
        'deal_date' => 'date',
        'rate_snapshot' => 'array',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function events(): HasMany
    {
        return $this->hasMany(CommissionEvent::class, 'deal_id');
    }

    public function originator(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'originator_user_id');
    }

    public function closer(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'closer_user_id');
    }
}
