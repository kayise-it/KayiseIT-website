<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Kit owns invoice SoT. Website keeps only opaque refs for routing (user ↔ kit_invoice_id).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kit_invoice_refs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('kit_invoice_id', 64)->unique();
            $table->string('invoice_no', 64)->nullable()->index();
            $table->string('invoice_status', 32)->nullable();
            $table->timestamp('kit_synced_at')->nullable();
            $table->timestamps();
        });

        if (Schema::hasTable('invoices')) {
            $rows = DB::table('invoices')
                ->whereNotNull('kit_invoice_id')
                ->where('kit_invoice_id', '!=', '')
                ->get();

            foreach ($rows as $row) {
                DB::table('kit_invoice_refs')->insert([
                    'id' => $row->id,
                    'user_id' => $row->user_id,
                    'kit_invoice_id' => $row->kit_invoice_id,
                    'invoice_no' => $row->invoice_no,
                    'invoice_status' => $row->invoice_status ?? null,
                    'kit_synced_at' => $row->kit_synced_at ?? null,
                    'created_at' => $row->created_at ?? now(),
                    'updated_at' => $row->updated_at ?? now(),
                ]);
            }

            Schema::drop('invoices');
        }
    }

    public function down(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('invoice_no')->nullable();
            $table->string('kit_invoice_id', 32)->nullable()->index();
            $table->timestamp('kit_synced_at')->nullable();
            $table->decimal('total_price', 12, 2)->nullable();
            $table->decimal('vat', 12, 2)->nullable();
            $table->decimal('total_vat', 12, 2)->nullable();
            $table->string('invoice_status', 32)->nullable();
            $table->timestamps();
        });

        if (Schema::hasTable('kit_invoice_refs')) {
            foreach (DB::table('kit_invoice_refs')->get() as $row) {
                DB::table('invoices')->insert([
                    'id' => $row->id,
                    'user_id' => $row->user_id,
                    'invoice_no' => $row->invoice_no,
                    'kit_invoice_id' => $row->kit_invoice_id,
                    'kit_synced_at' => $row->kit_synced_at,
                    'invoice_status' => $row->invoice_status,
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ]);
            }
            Schema::drop('kit_invoice_refs');
        }
    }
};
