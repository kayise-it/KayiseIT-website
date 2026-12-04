<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;

class BrandBibleTile extends Model
{
    public const SIZES = [
        'small' => 'Small',
        'wide' => 'Wide',
        'tall' => 'Tall',
        'large' => 'Large',
    ];

    protected $fillable = [
        'kicker',
        'title',
        'body',
        'swatch',
        'image_path',
        'download_label',
        'download_path',
        'size',
        'sort_order',
    ];

    public function spanClass(): string
    {
        return match ($this->size) {
            'wide' => 'sm:col-span-2',
            'tall' => 'sm:row-span-2',
            'large' => 'sm:col-span-2 sm:row-span-2',
            default => '',
        };
    }

    public function imageUrl(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        return asset($this->image_path);
    }

    public function downloadUrl(): ?string
    {
        if ($this->download_path === 'builtin:letterhead') {
            return route('dashboard.brand.letterhead');
        }

        if ($this->download_path) {
            return route('dashboard.brand.file', $this);
        }

        return null;
    }

    public function forgetOwnedFiles(): void
    {
        if ($this->image_path && str_starts_with($this->image_path, 'images/brand-bible/')) {
            $file = public_path($this->image_path);
            if (is_file($file)) {
                File::delete($file);
            }
        }

        if ($this->download_path && ! str_starts_with($this->download_path, 'builtin:')) {
            $file = storage_path('app/'.$this->download_path);
            if (is_file($file)) {
                File::delete($file);
            }
        }
    }
}
