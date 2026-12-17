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
            ->where(function ($query) {
                $query->where(function ($q) {
                    $q->where('kicker', 'Word template')->where('title', 'Letterhead template');
                })->orWhere(function ($q) {
                    $q->where('kicker', 'Quotation letterhead')->where('title', 'Quotation');
                })->orWhere(function ($q) {
                    $q->where('kicker', 'Invoice letterhead')->where('title', 'Invoice');
                })->orWhere(function ($q) {
                    $q->where('kicker', 'Cover page')->where('title', 'Cover page');
                });
            })
            ->update([
                'size' => 'small',
                'updated_at' => $now,
            ]);
    }

    public function down(): void
    {
        if (! Schema::hasTable('brand_bible_tiles')) {
            return;
        }

        DB::table('brand_bible_tiles')
            ->where(function ($query) {
                $query->where(function ($q) {
                    $q->where('kicker', 'Word template')->where('title', 'Letterhead template');
                })->orWhere(function ($q) {
                    $q->where('kicker', 'Quotation letterhead')->where('title', 'Quotation');
                })->orWhere(function ($q) {
                    $q->where('kicker', 'Invoice letterhead')->where('title', 'Invoice');
                })->orWhere(function ($q) {
                    $q->where('kicker', 'Cover page')->where('title', 'Cover page');
                });
            })
            ->update(['size' => 'wide']);
    }
};
