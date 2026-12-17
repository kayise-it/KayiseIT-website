<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('brand_bible_tiles')) {
            return;
        }

        $now = now();

        DB::table('brand_bible_tiles')
            ->where('title', 'Letterhead template')
            ->where('kicker', 'Word template')
            ->update([
                'size' => 'wide',
                'sort_order' => 140,
                'updated_at' => $now,
            ]);

        DB::table('brand_bible_tiles')
            ->where('title', 'Quotation')
            ->where('kicker', 'Quotation letterhead')
            ->update([
                'size' => 'wide',
                'sort_order' => 145,
                'updated_at' => $now,
            ]);

        DB::table('brand_bible_tiles')
            ->where('title', 'Invoice')
            ->where('kicker', 'Invoice letterhead')
            ->update([
                'size' => 'wide',
                'sort_order' => 150,
                'updated_at' => $now,
            ]);

        $exists = DB::table('brand_bible_tiles')
            ->where('title', 'Cover page')
            ->exists();

        if (! $exists) {
            DB::table('brand_bible_tiles')->insert([
                'kicker' => 'Cover page',
                'title' => 'Cover page',
                'body' => "Official first page for contracts and packs.\nresources/views/documents/contract_front.blade.php",
                'swatch' => null,
                'image_path' => null,
                'download_label' => null,
                'download_path' => null,
                'size' => 'wide',
                'sort_order' => 155,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        } else {
            DB::table('brand_bible_tiles')
                ->where('title', 'Cover page')
                ->update([
                    'kicker' => 'Cover page',
                    'size' => 'wide',
                    'sort_order' => 155,
                    'updated_at' => $now,
                ]);
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('brand_bible_tiles')) {
            return;
        }

        DB::table('brand_bible_tiles')
            ->where('title', 'Letterhead template')
            ->where('kicker', 'Word template')
            ->update(['size' => 'large', 'sort_order' => 140]);

        DB::table('brand_bible_tiles')
            ->where('title', 'Quotation')
            ->where('kicker', 'Quotation letterhead')
            ->update(['sort_order' => 160]);

        DB::table('brand_bible_tiles')
            ->where('title', 'Cover page')
            ->where('kicker', 'Cover page')
            ->delete();
    }
};
