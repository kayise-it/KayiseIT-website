<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Extend clients into full CRM records (Kit lead pipeline fields).
 * users.id / clients.id are INT UNSIGNED on this app — do not use foreignId() (bigint).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            if (! Schema::hasColumn('clients', 'title')) {
                $table->string('title')->nullable()->after('company');
            }
            if (! Schema::hasColumn('clients', 'industry')) {
                $table->string('industry')->nullable()->after('province');
            }
            if (! Schema::hasColumn('clients', 'lead_source')) {
                $table->string('lead_source')->nullable()->index()->after('industry');
            }
            if (! Schema::hasColumn('clients', 'pipeline_status')) {
                $table->string('pipeline_status', 32)->nullable()->index()->after('status');
            }
            if (! Schema::hasColumn('clients', 'stage')) {
                $table->string('stage')->nullable()->index()->after('pipeline_status');
            }
            if (! Schema::hasColumn('clients', 'priority')) {
                $table->string('priority', 16)->nullable()->index()->after('stage');
            }
            if (! Schema::hasColumn('clients', 'expected_value')) {
                $table->decimal('expected_value', 14, 2)->default(0)->after('priority');
            }
            if (! Schema::hasColumn('clients', 'owner_user_id')) {
                $table->unsignedInteger('owner_user_id')->nullable()->after('user_id');
            }
            if (! Schema::hasColumn('clients', 'next_follow_up_at')) {
                $table->timestamp('next_follow_up_at')->nullable()->index()->after('converted_at');
            }
            if (! Schema::hasColumn('clients', 'last_contacted_at')) {
                $table->timestamp('last_contacted_at')->nullable()->after('next_follow_up_at');
            }
            if (! Schema::hasColumn('clients', 'tags')) {
                $table->json('tags')->nullable()->after('last_contacted_at');
            }
            if (! Schema::hasColumn('clients', 'qualification')) {
                $table->json('qualification')->nullable()->after('tags');
            }
            if (! Schema::hasColumn('clients', 'kit_lead_id')) {
                $table->string('kit_lead_id', 64)->nullable()->unique()->after('kit_customer_id');
            }
            if (! Schema::hasColumn('clients', 'archived_at')) {
                $table->timestamp('archived_at')->nullable()->index()->after('kit_shared_at');
            }
            if (! Schema::hasColumn('clients', 'archive_reason')) {
                $table->string('archive_reason')->nullable()->after('archived_at');
            }
            if (! Schema::hasColumn('clients', 'deleted_at')) {
                $table->softDeletes();
            }
        });

        // Repair bigint owner_user_id from a partial prior run.
        $ownerType = collect(DB::select("SHOW COLUMNS FROM clients WHERE Field = 'owner_user_id'"))->first();
        if ($ownerType && stripos((string) $ownerType->Type, 'bigint') !== false) {
            Schema::table('clients', function (Blueprint $table) {
                $table->unsignedInteger('owner_user_id')->nullable()->change();
            });
        }

        $fkExists = collect(DB::select('SHOW INDEX FROM clients WHERE Key_name = ?', ['clients_owner_user_id_foreign']))->isNotEmpty();
        if (! $fkExists && Schema::hasColumn('clients', 'owner_user_id')) {
            Schema::table('clients', function (Blueprint $table) {
                $table->foreign('owner_user_id')->references('id')->on('users')->nullOnDelete();
            });
        }

        DB::table('clients')->whereNull('pipeline_status')->where('status', 'lead')->update([
            'pipeline_status' => 'new',
            'stage' => 'New',
            'priority' => 'medium',
        ]);
        DB::table('clients')->whereNull('lead_source')->where('status', 'lead')->update([
            'lead_source' => 'website',
        ]);
        DB::table('clients')->whereNull('pipeline_status')->where('status', 'client')->update([
            'pipeline_status' => 'won',
            'stage' => 'Won',
            'priority' => 'medium',
        ]);
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            try {
                $table->dropForeign(['owner_user_id']);
            } catch (\Throwable $e) {
                //
            }

            $columns = [
                'title', 'industry', 'lead_source', 'pipeline_status', 'stage', 'priority',
                'expected_value', 'owner_user_id', 'next_follow_up_at', 'last_contacted_at',
                'tags', 'qualification', 'kit_lead_id', 'archived_at', 'archive_reason',
            ];
            foreach ($columns as $column) {
                if (Schema::hasColumn('clients', $column)) {
                    $table->dropColumn($column);
                }
            }
            if (Schema::hasColumn('clients', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });
    }
};
