<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('employee_contracts') || Schema::hasColumn('employee_contracts', 'archived_at')) {
            return;
        }

        Schema::table('employee_contracts', function (Blueprint $table) {
            $table->timestamp('archived_at')->nullable()->after('decline_reason');
            $table->string('archive_reason', 500)->nullable()->after('archived_at');
            $table->index('archived_at');
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('employee_contracts') || ! Schema::hasColumn('employee_contracts', 'archived_at')) {
            return;
        }

        Schema::table('employee_contracts', function (Blueprint $table) {
            $table->dropIndex(['archived_at']);
            $table->dropColumn(['archived_at', 'archive_reason']);
        });
    }
};
