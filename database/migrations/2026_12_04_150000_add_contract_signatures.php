<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employee_contracts', function (Blueprint $table) {
            $table->string('signature_path')->nullable()->after('signed_user_agent');
        });

        Schema::create('contract_signature_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_contract_id')->constrained('employee_contracts')->cascadeOnDelete();
            $table->string('token_hash', 64)->nullable()->unique();
            $table->string('device_token_hash', 64)->nullable();
            $table->json('strokes')->nullable();
            $table->string('image_path')->nullable();
            $table->string('status', 20)->default('open'); // open|saved|consumed
            $table->timestamp('expires_at');
            $table->timestamp('saved_at')->nullable();
            $table->timestamps();

            $table->index(['employee_contract_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contract_signature_sessions');
        Schema::table('employee_contracts', function (Blueprint $table) {
            $table->dropColumn('signature_path');
        });
    }
};
