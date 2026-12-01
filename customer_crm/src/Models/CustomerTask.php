<?php

namespace Kayise\CustomerCrm\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerTask extends Model
{
    protected $table = 'crm_customer_tasks';

    protected $fillable = [
        'customer_id',
        'title',
        'due_at',
        'status',
        'assigned_to_user_id',
        'created_by_user_id',
        'snoozed_until',
    ];

    protected $casts = [
        'due_at' => 'datetime',
        'snoozed_until' => 'datetime',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
}
