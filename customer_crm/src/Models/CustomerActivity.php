<?php

namespace Kayise\CustomerCrm\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerActivity extends Model
{
    protected $table = 'crm_customer_activities';

    protected $fillable = [
        'customer_id',
        'type',
        'description',
        'created_by_user_id',
        'made_at',
        'metadata',
    ];

    protected $casts = [
        'made_at' => 'datetime',
        'metadata' => 'array',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
}
