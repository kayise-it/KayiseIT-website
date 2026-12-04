<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('site_settings') && ! Schema::hasColumn('site_settings', 'company_profile')) {
            Schema::table('site_settings', function (Blueprint $table) {
                $table->json('company_profile')->nullable();
            });
        }

        if (! Schema::hasTable('brand_bible_tiles')) {
            return;
        }

        DB::table('brand_bible_tiles')
            ->whereIn('kicker', [
                'Trading name',
                'Legal name',
                'Registration',
                'VAT',
                'Phone',
                'Email',
                'Header address',
                'Footer address',
                'Directors',
                'Authorised signatory',
            ])
            ->orWhere(function ($query) {
                $query->where('kicker', 'Website')->where('title', 'www.kayiseit.com');
            })
            ->delete();
    }

    public function down(): void
    {
        if (Schema::hasTable('site_settings') && Schema::hasColumn('site_settings', 'company_profile')) {
            Schema::table('site_settings', function (Blueprint $table) {
                $table->dropColumn('company_profile');
            });
        }
    }
};
