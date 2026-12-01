<?php

namespace Kayise\CustomerCrm\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommissionEvent extends Model
{
    public const ROLE_SOLO = 'solo';
    public const ROLE_ORIGINATOR = 'originator';
    public const ROLE_CLOSER = 'closer';

    public const STATUS_PAYABLE = 'payable';
    public const STATUS_PAID = 'paid';
    public const STATUS_CLAWED_BACK = 'clawed_back';

    protected $table = 'crm_commission_events';

    protected $fillable = [
        'deal_id',
        'beneficiary_user_id',
        'role',
        'payment_reference',
        'payment_amount',
        'gross_profit_slice',
        'rate_applied',
        'commission_amount',
        'status',
        'earned_at',
        'metadata',
    ];

    protected $casts = [
        'payment_amount' => 'decimal:2',
        'gross_profit_slice' => 'decimal:2',
        'rate_applied' => 'decimal:6',
        'commission_amount' => 'decimal:2',
        'earned_at' => 'datetime',
        'metadata' => 'array',
    ];

    public function deal(): BelongsTo
    {
        return $this->belongsTo(CommissionDeal::class, 'deal_id');
    }

    public function beneficiary(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'beneficiary_user_id');
    }
}
