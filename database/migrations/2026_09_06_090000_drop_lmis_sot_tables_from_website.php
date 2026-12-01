<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Learners / MICT / Academy SoT moved to LMIS. Drop Website copies.
 * Career-mapping `modules` stay — they are Website product, not LMIS academy.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('interns_learners') && Schema::hasColumn('interns_learners', 'person_id')) {
            Schema::table('interns_learners', function (Blueprint $table) {
                try {
                    $table->dropForeign(['person_id']);
                } catch (\Throwable) {
                    // FK name may vary across environments
                }
            });
        }

        if (Schema::hasTable('mict_beneficiaries') && Schema::hasColumn('mict_beneficiaries', 'person_id')) {
            Schema::table('mict_beneficiaries', function (Blueprint $table) {
                try {
                    $table->dropForeign(['person_id']);
                } catch (\Throwable) {
                    // ignore
                }
            });
        }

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

        if (Schema::hasTable('people') && Schema::hasColumn('people', 'interns_learner_id')) {
            Schema::table('people', function (Blueprint $table) {
                try {
                    $table->dropForeign(['interns_learner_id']);
                } catch (\Throwable) {
                    // ignore
                }
                $table->dropColumn('interns_learner_id');
            });
        }

        Schema::dropIfExists('interns_learners');
        Schema::dropIfExists('mict_beneficiaries');
        Schema::dropIfExists('academy_courses');
    }

    public function down(): void
    {
        // Intentionally irreversible — data lives in LMIS.
    }
};
