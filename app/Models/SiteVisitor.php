<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SiteVisitor extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'token',
        'last_ip',
        'first_seen_at',
        'last_seen_at',
    ];

    protected $casts = [
        'first_seen_at' => 'datetime',
        'last_seen_at' => 'datetime',
    ];

    public function days(): HasMany
    {
        return $this->hasMany(SiteVisitorDay::class);
    }
}
