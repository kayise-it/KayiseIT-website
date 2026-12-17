<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('people', function (Blueprint $table) {
            $table->string('lmis_learner_id')->nullable()->after('lmis_programme_id');
            $table->timestamp('lmis_transferred_at')->nullable()->after('lmis_learner_id');
        });
    }

    public function down(): void
    {
        Schema::table('people', function (Blueprint $table) {
            $table->dropColumn(['lmis_learner_id', 'lmis_transferred_at']);
        });
    }
};
