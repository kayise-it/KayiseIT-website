<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('employees') || Schema::hasColumn('employees', 'onboarding_reminded_at')) {
            return;
        }

        Schema::table('employees', function (Blueprint $table) {
            $table->timestamp('onboarding_reminded_at')->nullable();
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('employees') || ! Schema::hasColumn('employees', 'onboarding_reminded_at')) {
            return;
        }

        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn('onboarding_reminded_at');
        });
    }
};
