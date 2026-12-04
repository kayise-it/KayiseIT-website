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

        DB::table('brand_bible_tiles')
            ->where(function ($query) {
                $query->where(function ($tile) {
                    $tile->where('kicker', 'Document font')->where('title', 'Aptos');
                })->orWhere(function ($tile) {
                    $tile->where('kicker', 'Email fallback')->where('title', 'Mail clients');
                })->orWhere(function ($tile) {
                    $tile->where('kicker', 'Font files')->where('title', 'Aptos files');
                })->orWhere(function ($tile) {
                    $tile->where('kicker', 'Website type')->where('title', 'Montserrat');
                });
            })
            ->delete();
    }

    public function down(): void
    {
        // The font tiles described a split that the company font replaced.
    }
};
