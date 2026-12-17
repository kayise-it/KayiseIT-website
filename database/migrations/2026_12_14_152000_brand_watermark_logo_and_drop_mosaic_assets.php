<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('brand_bible_tiles')) {
            DB::table('brand_bible_tiles')
                ->where(function ($query) {
                    $query->where(function ($q) {
                        $q->where('kicker', 'Logo')->where('title', 'Logo');
                    })->orWhere(function ($q) {
                        $q->where('kicker', 'Watermark')->where('title', 'Watermark');
                    });
                })
                ->delete();
        }

        if (! Schema::hasTable('brand_logos')) {
            return;
        }

        if (DB::table('brand_logos')->where('slot', 'watermark')->exists()) {
            return;
        }

        $source = public_path('images/letterhead/kayise-watermark.png');
        if (! is_file($source)) {
            return;
        }

        File::ensureDirectoryExists(public_path('images/brand-logos'));
        $path = 'images/brand-logos/watermark-'.Str::lower(Str::random(8)).'.png';
        File::copy($source, public_path($path));

        $now = now();
        DB::table('brand_logos')->insert([
            'slot' => 'watermark',
            'path' => $path,
            'original_name' => 'kayise-watermark.png',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    public function down(): void
    {
        // Intentionally leave mosaic tiles removed; watermark logo row can stay.
    }
};
