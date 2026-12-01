<?php

namespace Kayise\CustomerCrm\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class CompanyRepresentative extends Pivot
{
    protected $table = 'crm_company_representatives';

    public $incrementing = true;

    protected $fillable = [
        'company_id',
        'customer_id',
        'role',
        'title',
        'is_primary',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
}
