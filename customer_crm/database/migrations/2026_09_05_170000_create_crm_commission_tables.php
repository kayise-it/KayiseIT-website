<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crm_commission_deals', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('customer_id');
            $table->string('deal_type', 32)->index();
            $table->string('attribution_mode', 16)->default('solo');
            $table->unsignedInteger('originator_user_id')->nullable();
            $table->unsignedInteger('closer_user_id')->nullable();
            $table->string('title')->nullable();
            $table->string('kit_invoice_id', 64)->nullable()->index();
            $table->string('external_reference', 128)->nullable();
            $table->decimal('revenue_ex_vat', 14, 2)->default(0);
            $table->decimal('delivery_cost', 14, 2)->default(0);
            $table->decimal('gross_profit', 14, 2)->default(0);
            $table->decimal('strategic_rate', 5, 4)->nullable();
            $table->unsignedTinyInteger('recurring_month')->nullable();
            $table->date('deal_date')->nullable();
            $table->string('status', 32)->default('open')->index();
            $table->decimal('amount_invoiced', 14, 2)->default(0);
            $table->decimal('amount_collected', 14, 2)->default(0);
            $table->json('rate_snapshot')->nullable();
            $table->unsignedInteger('created_by_user_id')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('customer_id')->references('id')->on('clients')->cascadeOnDelete();
            $table->foreign('originator_user_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('closer_user_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('created_by_user_id')->references('id')->on('users')->nullOnDelete();
            $table->index(['customer_id', 'deal_type']);
        });

        Schema::create('crm_commission_events', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('deal_id');
            $table->unsignedInteger('beneficiary_user_id');
            $table->string('role', 32);
            $table->string('payment_reference', 128)->nullable();
            $table->decimal('payment_amount', 14, 2)->default(0);
            $table->decimal('gross_profit_slice', 14, 2)->default(0);
            $table->decimal('rate_applied', 8, 6)->default(0);
            $table->decimal('commission_amount', 14, 2)->default(0);
            $table->string('status', 32)->default('payable')->index();
            $table->timestamp('earned_at')->useCurrent();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->foreign('deal_id')->references('id')->on('crm_commission_deals')->cascadeOnDelete();
            $table->foreign('beneficiary_user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->unique(['deal_id', 'payment_reference', 'beneficiary_user_id', 'role'], 'crm_comm_evt_uniq');
            $table->index(['beneficiary_user_id', 'earned_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crm_commission_events');
        Schema::dropIfExists('crm_commission_deals');
    }
};
