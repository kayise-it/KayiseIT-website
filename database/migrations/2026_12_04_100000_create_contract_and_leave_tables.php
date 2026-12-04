<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Clause library. job_title_id null = common to every contract.
        Schema::create('contract_clauses', function (Blueprint $table) {
            $table->id();
            $table->string('key')->nullable()->index();
            $table->foreignId('job_title_id')->nullable()->constrained('job_titles')->cascadeOnDelete();
            $table->string('section', 20)->default('body'); // body | schedule
            $table->string('title');
            $table->longText('body');
            $table->json('contract_types')->nullable(); // null = all types
            $table->unsignedInteger('sort_order')->default(100);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('employee_contracts', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('employee_id');
            $table->foreign('employee_id')->references('id')->on('employees')->cascadeOnDelete();
            $table->foreignId('job_title_id')->nullable()->constrained('job_titles')->nullOnDelete();
            $table->string('reference')->unique();
            $table->string('job_title_name');
            $table->string('contract_type', 30)->default('fixed_term');
            $table->date('effective_date');
            $table->date('end_date')->nullable();
            $table->unsignedTinyInteger('probation_months')->default(3);
            $table->decimal('monthly_salary', 12, 2)->nullable();
            $table->decimal('hours_per_week', 5, 2)->default(40);
            $table->string('work_hours')->nullable();
            $table->string('work_location')->nullable();
            $table->string('reports_to')->nullable();
            $table->unsignedTinyInteger('annual_leave_days')->default(15);
            $table->json('custom_clauses')->nullable();
            $table->string('status', 20)->default('draft'); // draft|sent|accepted|declined|not_interested|cancelled
            $table->longText('body_html')->nullable();
            $table->string('content_hash', 64)->nullable();
            $table->string('token_hash', 64)->nullable()->unique();
            $table->unsignedInteger('approved_by')->nullable();
            $table->foreign('approved_by')->references('id')->on('users')->nullOnDelete();
            $table->string('approved_by_name')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->string('sent_to')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('reminded_at')->nullable();
            $table->timestamp('viewed_at')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->string('signed_name')->nullable();
            $table->string('signed_ip', 45)->nullable();
            $table->string('signed_user_agent', 500)->nullable();
            $table->text('decline_reason')->nullable();
            $table->unsignedInteger('created_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['status', 'expires_at']);
        });

        Schema::create('employee_leaves', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('employee_id');
            $table->foreign('employee_id')->references('id')->on('employees')->cascadeOnDelete();
            $table->string('leave_type', 40);
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('days', 5, 1);
            $table->text('reason')->nullable();
            $table->string('document_path')->nullable();
            $table->string('status', 20)->default('pending'); // pending|approved|declined|cancelled
            $table->string('clearance_reference')->nullable()->unique();
            $table->unsignedInteger('decided_by')->nullable();
            $table->foreign('decided_by')->references('id')->on('users')->nullOnDelete();
            $table->string('decided_by_name')->nullable();
            $table->timestamp('decided_at')->nullable();
            $table->text('decision_note')->nullable();
            $table->unsignedInteger('recorded_by')->nullable();
            $table->foreign('recorded_by')->references('id')->on('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['employee_id', 'leave_type', 'status']);
        });

        // Append-only trail for contracts and leave.
        Schema::create('hr_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('employee_id')->nullable();
            $table->foreign('employee_id')->references('id')->on('employees')->cascadeOnDelete();
            $table->string('auditable_type');
            $table->unsignedBigInteger('auditable_id');
            $table->string('event', 60);
            $table->string('description', 500);
            $table->string('actor_type', 20)->default('user'); // user|employee|system
            $table->unsignedInteger('actor_user_id')->nullable();
            $table->foreign('actor_user_id')->references('id')->on('users')->nullOnDelete();
            $table->string('actor_name')->nullable();
            $table->string('ip', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->json('meta')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['auditable_type', 'auditable_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hr_audit_logs');
        Schema::dropIfExists('employee_leaves');
        Schema::dropIfExists('employee_contracts');
        Schema::dropIfExists('contract_clauses');
    }
};
