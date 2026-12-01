<?php

namespace Kayise\CustomerCrm\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerAudit extends Model
{
    protected $table = 'crm_customer_audits';

    protected $fillable = [
        'customer_id',
        'action',
        'changes',
        'created_by_user_id',
    ];

    protected $casts = [
        'changes' => 'array',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
}
