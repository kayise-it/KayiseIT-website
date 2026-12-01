<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('clients')) {
            return;
        }

        Schema::table('clients', function (Blueprint $table) {
            if (! Schema::hasColumn('clients', 'kit_customer_id')) {
                $table->string('kit_customer_id', 64)->nullable()->after('user_id');
            }
            if (! Schema::hasColumn('clients', 'kit_shared_at')) {
                $table->timestamp('kit_shared_at')->nullable()->after('kit_customer_id');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('clients')) {
            return;
        }

        Schema::table('clients', function (Blueprint $table) {
            if (Schema::hasColumn('clients', 'kit_shared_at')) {
                $table->dropColumn('kit_shared_at');
            }
            if (Schema::hasColumn('clients', 'kit_customer_id')) {
                $table->dropColumn('kit_customer_id');
            }
        });
    }
};
