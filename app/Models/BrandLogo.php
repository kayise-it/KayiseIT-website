<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BrandLogo extends Model
{
    protected $fillable = [
        'slot',
        'path',
        'original_name',
    ];

    public function url(): string
    {
        return asset($this->path);
    }

    public function extension(): string
    {
        return strtolower(pathinfo($this->path, PATHINFO_EXTENSION));
    }

    public function isRaster(): bool
    {
        return in_array($this->extension(), ['png', 'jpg', 'jpeg', 'gif'], true);
    }
}
