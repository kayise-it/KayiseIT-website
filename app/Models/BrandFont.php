<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BrandFont extends Model
{
    protected $fillable = [
        'name',
        'is_company',
    ];

    protected $casts = [
        'is_company' => 'boolean',
    ];

    public function files(): HasMany
    {
        return $this->hasMany(BrandFontFile::class)->orderBy('weight')->orderBy('style');
    }

    public function uses(): HasMany
    {
        return $this->hasMany(BrandFontUse::class);
    }
}
