<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_proposal_lines', function (Blueprint $table) {
            if (! Schema::hasColumn('service_proposal_lines', 'selected_services')) {
                $table->json('selected_services')->nullable()->after('features');
            }
        });
    }

    public function down(): void
    {
        Schema::table('service_proposal_lines', function (Blueprint $table) {
            if (Schema::hasColumn('service_proposal_lines', 'selected_services')) {
                $table->dropColumn('selected_services');
            }
        });
    }
};
