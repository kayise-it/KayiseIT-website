<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContractClause extends Model
{
    protected $fillable = [
        'key', 'job_title_id', 'section', 'title', 'body', 'contract_types', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'contract_types' => 'array',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function jobTitle(): BelongsTo
    {
        return $this->belongsTo(JobTitle::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeCommon(Builder $query): Builder
    {
        return $query->whereNull('job_title_id');
    }

    public function appliesToType(string $type): bool
    {
        return empty($this->contract_types) || in_array($type, $this->contract_types, true);
    }
}
