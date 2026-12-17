<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('service_proposal_lines');
        Schema::dropIfExists('service_proposals');

        Schema::create('service_proposals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            // users.id is legacy unsigned int, not bigint
            $table->unsignedInteger('created_by')->nullable();
            $table->string('reference', 40)->unique();
            $table->string('client_name');
            $table->string('client_company')->nullable();
            $table->string('client_email')->nullable();
            $table->text('intro')->nullable();
            $table->text('terms')->nullable();
            $table->text('next_steps')->nullable();
            $table->decimal('default_margin_percent', 5, 2)->default(30);
            $table->string('currency', 8)->default('ZAR');
            $table->string('status', 24)->default('draft');
            $table->timestamps();

            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
        });

        Schema::create('service_proposal_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_proposal_id')->constrained('service_proposals')->cascadeOnDelete();
            $table->foreignId('service_package_id')->nullable()->constrained('service_packages')->nullOnDelete();
            $table->string('package_name');
            $table->text('description')->nullable();
            $table->json('features')->nullable();
            $table->string('pricing_model', 24)->default('one_off');
            $table->boolean('included')->default(true);
            $table->decimal('cost_one_off', 12, 2)->default(0);
            $table->decimal('cost_monthly', 12, 2)->default(0);
            $table->decimal('margin_percent', 5, 2)->default(30);
            $table->decimal('sell_one_off', 12, 2)->default(0);
            $table->decimal('sell_monthly', 12, 2)->default(0);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_proposal_lines');
        Schema::dropIfExists('service_proposals');
    }
};
