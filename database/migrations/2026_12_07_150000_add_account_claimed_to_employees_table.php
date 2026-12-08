<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('employees')) {
            return;
        }

        Schema::table('employees', function (Blueprint $table) {
            if (! Schema::hasColumn('employees', 'account_claimed')) {
                $table->boolean('account_claimed')->default(false)->after('user_id');
            }
            if (! Schema::hasColumn('employees', 'claim_token')) {
                $table->text('claim_token')->nullable()->after('account_claimed');
            }
            if (! Schema::hasColumn('employees', 'claim_token_hash')) {
                $table->string('claim_token_hash', 64)->nullable()->unique()->after('claim_token');
            }
        });

        $claimedUserIds = DB::table('users')
            ->where(function ($query) {
                $query->whereNotNull('password_set_at')
                    ->orWhereRaw('lower(email) = ?', [strtolower(User::SUPERADMIN_EMAIL)]);
            })
            ->pluck('id');

        if ($claimedUserIds->isNotEmpty()) {
            DB::table('employees')->whereIn('user_id', $claimedUserIds)->update(['account_claimed' => true]);
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('employees')) {
            return;
        }

        Schema::table('employees', function (Blueprint $table) {
            if (Schema::hasColumn('employees', 'claim_token_hash')) {
                $table->dropUnique(['claim_token_hash']);
            }
            $drop = array_values(array_filter(
                ['account_claimed', 'claim_token', 'claim_token_hash'],
                fn (string $column) => Schema::hasColumn('employees', $column)
            ));
            if ($drop !== []) {
                $table->dropColumn($drop);
            }
        });
    }
};
