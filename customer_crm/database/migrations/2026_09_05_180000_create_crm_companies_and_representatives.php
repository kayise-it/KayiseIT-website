<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Split B2B companies from individual customers (clients).
 * clients = people; crm_companies = businesses; pivot = representatives.
 * users.id / clients.id are INT UNSIGNED — do not use foreignId() (bigint).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crm_companies', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('registration_number')->nullable()->index();
            $table->string('vat_number')->nullable();
            $table->string('email')->nullable()->index();
            $table->string('phone')->nullable();
            $table->string('website')->nullable();
            $table->string('address')->nullable();
            $table->string('province')->nullable();
            $table->string('industry')->nullable();
            $table->string('status', 32)->default('client')->index();
            $table->unsignedInteger('owner_user_id')->nullable();
            $table->string('kit_customer_id', 64)->nullable()->unique();
            $table->timestamp('kit_shared_at')->nullable();
            $table->timestamp('archived_at')->nullable()->index();
            $table->string('archive_reason')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('owner_user_id')->references('id')->on('users')->nullOnDelete();
            $table->index(['name']);
        });

        Schema::create('crm_company_representatives', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('company_id');
            $table->unsignedInteger('customer_id');
            $table->string('role', 64)->nullable();
            $table->string('title')->nullable();
            $table->boolean('is_primary')->default(false)->index();
            $table->timestamps();

            $table->foreign('company_id')->references('id')->on('crm_companies')->cascadeOnDelete();
            $table->foreign('customer_id')->references('id')->on('clients')->cascadeOnDelete();
            $table->unique(['company_id', 'customer_id']);
            $table->index(['customer_id', 'company_id']);
        });

        $this->backfillFromClientCompanyStrings();
    }

    public function down(): void
    {
        Schema::dropIfExists('crm_company_representatives');
        Schema::dropIfExists('crm_companies');
    }

    /**
     * Rows with a non-empty company string become a company + primary representative link.
     * The individual client row is preserved; clients.company stays as denormalized label.
     */
    protected function backfillFromClientCompanyStrings(): void
    {
        if (! Schema::hasTable('clients') || ! Schema::hasColumn('clients', 'company')) {
            return;
        }

        $rows = DB::table('clients')
            ->whereNotNull('company')
            ->where('company', '!=', '')
            ->whereNull('deleted_at')
            ->orderBy('id')
            ->get(['id', 'company', 'email', 'phone', 'address', 'province', 'industry', 'owner_user_id', 'status']);

        $companyIdByKey = [];

        foreach ($rows as $row) {
            $name = trim((string) $row->company);
            if ($name === '') {
                continue;
            }

            $key = mb_strtolower($name);
            if (! isset($companyIdByKey[$key])) {
                $existing = DB::table('crm_companies')
                    ->whereRaw('LOWER(name) = ?', [$key])
                    ->whereNull('deleted_at')
                    ->value('id');

                if ($existing) {
                    $companyIdByKey[$key] = (int) $existing;
                } else {
                    $companyIdByKey[$key] = (int) DB::table('crm_companies')->insertGetId([
                        'name' => $name,
                        'email' => $row->email ?: null,
                        'phone' => $row->phone ?: null,
                        'address' => $row->address ?: null,
                        'province' => $row->province ?: null,
                        'industry' => $row->industry ?: null,
                        'status' => $row->status === 'client' ? 'client' : 'lead',
                        'owner_user_id' => $row->owner_user_id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            $companyId = $companyIdByKey[$key];
            $exists = DB::table('crm_company_representatives')
                ->where('company_id', $companyId)
                ->where('customer_id', $row->id)
                ->exists();

            if ($exists) {
                continue;
            }

            $hasPrimary = DB::table('crm_company_representatives')
                ->where('company_id', $companyId)
                ->where('is_primary', true)
                ->exists();

            DB::table('crm_company_representatives')->insert([
                'company_id' => $companyId,
                'customer_id' => $row->id,
                'role' => 'representative',
                'title' => null,
                'is_primary' => ! $hasPrimary,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
};
