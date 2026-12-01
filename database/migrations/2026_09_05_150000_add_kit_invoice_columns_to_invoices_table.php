<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Local invoices become a thin index/shadow of Kit Accounting invoices.
 * Kit owns totals, VAT, numbering, and line-item business logic.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            if (! Schema::hasColumn('invoices', 'kit_invoice_id')) {
                $table->string('kit_invoice_id', 32)->nullable()->after('invoice_no')->index();
            }
            if (! Schema::hasColumn('invoices', 'kit_synced_at')) {
                $table->timestamp('kit_synced_at')->nullable()->after('kit_invoice_id');
            }
            if (! Schema::hasColumn('invoices', 'invoice_status')) {
                $table->string('invoice_status', 32)->nullable()->after('total_vat');
            }
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            if (Schema::hasColumn('invoices', 'kit_synced_at')) {
                $table->dropColumn('kit_synced_at');
            }
            if (Schema::hasColumn('invoices', 'kit_invoice_id')) {
                $table->dropColumn('kit_invoice_id');
            }
            if (Schema::hasColumn('invoices', 'invoice_status')) {
                $table->dropColumn('invoice_status');
            }
        });
    }
};
