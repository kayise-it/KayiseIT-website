<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employee_contracts', function (Blueprint $table) {
            $table->string('fixed_term_reason', 40)->nullable()->after('contract_type');
            $table->boolean('registered_learnership')->default(false)->after('fixed_term_reason');
            $table->json('law_snapshot')->nullable()->after('custom_clauses');
        });

        Artisan::call('db:seed', [
            '--class' => 'Database\\Seeders\\ContractClauseSeeder',
            '--force' => true,
        ]);
    }

    public function down(): void
    {
        Schema::table('employee_contracts', function (Blueprint $table) {
            $table->dropColumn(['fixed_term_reason', 'registered_learnership', 'law_snapshot']);
        });
    }
};
