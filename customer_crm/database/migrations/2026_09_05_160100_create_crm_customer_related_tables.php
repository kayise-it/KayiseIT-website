<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crm_customer_notes', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('customer_id');
            $table->unsignedInteger('created_by_user_id')->nullable();
            $table->text('content');
            $table->timestamps();

            $table->foreign('customer_id')->references('id')->on('clients')->cascadeOnDelete();
            $table->foreign('created_by_user_id')->references('id')->on('users')->nullOnDelete();
            $table->index(['customer_id', 'created_at']);
        });

        Schema::create('crm_customer_tasks', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('customer_id');
            $table->string('title');
            $table->timestamp('due_at');
            $table->string('status', 32)->default('pending')->index();
            $table->unsignedInteger('assigned_to_user_id')->nullable();
            $table->unsignedInteger('created_by_user_id')->nullable();
            $table->timestamp('snoozed_until')->nullable();
            $table->timestamps();

            $table->foreign('customer_id')->references('id')->on('clients')->cascadeOnDelete();
            $table->foreign('assigned_to_user_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('created_by_user_id')->references('id')->on('users')->nullOnDelete();
            $table->index(['customer_id', 'status', 'due_at']);
        });

        Schema::create('crm_customer_activities', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('customer_id');
            $table->string('type', 32)->default('system')->index();
            $table->text('description');
            $table->unsignedInteger('created_by_user_id')->nullable();
            $table->timestamp('made_at')->useCurrent();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->foreign('customer_id')->references('id')->on('clients')->cascadeOnDelete();
            $table->foreign('created_by_user_id')->references('id')->on('users')->nullOnDelete();
            $table->index(['customer_id', 'made_at']);
        });

        Schema::create('crm_customer_audits', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('customer_id');
            $table->string('action', 64);
            $table->json('changes')->nullable();
            $table->unsignedInteger('created_by_user_id')->nullable();
            $table->timestamps();

            $table->foreign('customer_id')->references('id')->on('clients')->cascadeOnDelete();
            $table->foreign('created_by_user_id')->references('id')->on('users')->nullOnDelete();
            $table->index(['customer_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crm_customer_audits');
        Schema::dropIfExists('crm_customer_activities');
        Schema::dropIfExists('crm_customer_tasks');
        Schema::dropIfExists('crm_customer_notes');
    }
};
