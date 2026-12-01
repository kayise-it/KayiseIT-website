<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Programme SoT moved to LMIS. Drop Website internship_programs.
 * People keep an opaque lmis_programme_id string (no local FK).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('mict_beneficiaries') && Schema::hasColumn('mict_beneficiaries', 'program_id')) {
            Schema::table('mict_beneficiaries', function (Blueprint $table) {
                try {
                    $table->dropForeign(['program_id']);
                } catch (\Throwable) {
                    // ignore
                }
            });
        }

        if (Schema::hasTable('interns_learners') && Schema::hasColumn('interns_learners', 'program_id')) {
            Schema::table('interns_learners', function (Blueprint $table) {
                try {
                    $table->dropForeign(['program_id']);
                } catch (\Throwable) {
                    // ignore
                }
            });
        }

        if (Schema::hasTable('internship_applications') && Schema::hasColumn('internship_applications', 'internship_program_id')) {
            Schema::table('internship_applications', function (Blueprint $table) {
                try {
                    $table->dropForeign(['internship_program_id']);
                } catch (\Throwable) {
                    // ignore
                }
            });
        }

        if (Schema::hasTable('people')) {
            Schema::table('people', function (Blueprint $table) {
                if (Schema::hasColumn('people', 'internship_program_id')) {
                    try {
                        $table->dropForeign(['internship_program_id']);
                    } catch (\Throwable) {
                        // ignore
                    }
                    $table->dropColumn('internship_program_id');
                }

                if (! Schema::hasColumn('people', 'lmis_programme_id')) {
                    $table->string('lmis_programme_id', 64)->nullable()->after('location_name');
                }
            });
        }

        Schema::dropIfExists('internship_programs');
    }

    public function down(): void
    {
        // Intentionally irreversible — programme SoT lives in LMIS.
    }
};
