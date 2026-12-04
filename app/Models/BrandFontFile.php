<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BrandFontFile extends Model
{
    protected $fillable = [
        'brand_font_id',
        'weight',
        'style',
        'path',
        'original_name',
    ];

    public function font(): BelongsTo
    {
        return $this->belongsTo(BrandFont::class, 'brand_font_id');
    }

    public function extension(): string
    {
        return strtolower(pathinfo($this->path, PATHINFO_EXTENSION));
    }

    public function absolutePath(): string
    {
        return storage_path('app/'.$this->path);
    }
}
