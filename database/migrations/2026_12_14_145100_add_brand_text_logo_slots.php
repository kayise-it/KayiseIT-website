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
        if (! Schema::hasTable('brand_logos')) {
            return;
        }

        if (DB::table('brand_logos')->where('slot', 'text_white')->exists()) {
            return;
        }

        $source = database_path('brand-kit/white-logos/text_white.png');
        if (! is_file($source)) {
            return;
        }

        File::ensureDirectoryExists(public_path('images/brand-logos'));

        $path = 'images/brand-logos/text_white-'.Str::lower(Str::random(8)).'.png';
        File::copy($source, public_path($path));

        $now = now();
        DB::table('brand_logos')->insert([
            'slot' => 'text_white',
            'path' => $path,
            'original_name' => 'text_white.png',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    public function down(): void
    {
        if (! Schema::hasTable('brand_logos')) {
            return;
        }

        $row = DB::table('brand_logos')->where('slot', 'text_white')->first();
        if (! $row) {
            return;
        }

        if (is_string($row->path ?? null)
            && str_starts_with($row->path, 'images/brand-logos/')
            && is_file(public_path($row->path))) {
            File::delete(public_path($row->path));
        }

        DB::table('brand_logos')->where('slot', 'text_white')->delete();
    }
};
