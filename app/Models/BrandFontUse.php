<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BrandFontUse extends Model
{
    protected $fillable = [
        'target',
        'brand_font_id',
    ];

    public function font(): BelongsTo
    {
        return $this->belongsTo(BrandFont::class, 'brand_font_id');
    }
}
