<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('employees')) {
            return;
        }

        Schema::table('employees', function (Blueprint $table) {
            if (Schema::hasColumn('employees', 'ID_number')) {
                $table->string('ID_number')->nullable()->change();
            }
            if (Schema::hasColumn('employees', 'date_of_birth')) {
                $table->date('date_of_birth')->nullable()->change();
            }
        });

        DB::table('employees')->update([
            'ID_number' => null,
            'date_of_birth' => null,
        ]);
    }

    public function down(): void
    {
        if (! Schema::hasTable('employees')) {
            return;
        }

        DB::table('employees')->whereNull('ID_number')->update(['ID_number' => '']);
        DB::table('employees')->whereNull('date_of_birth')->update(['date_of_birth' => '1990-01-01']);

        Schema::table('employees', function (Blueprint $table) {
            if (Schema::hasColumn('employees', 'ID_number')) {
                $table->string('ID_number')->nullable(false)->change();
            }
            if (Schema::hasColumn('employees', 'date_of_birth')) {
                $table->date('date_of_birth')->nullable(false)->change();
            }
        });
    }
};
