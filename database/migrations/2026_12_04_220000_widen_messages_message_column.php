<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('messages') || ! Schema::hasColumn('messages', 'message')) {
            return;
        }

        Schema::table('messages', function (Blueprint $table) {
            $table->text('message')->change();
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('messages') || ! Schema::hasColumn('messages', 'message')) {
            return;
        }

        Schema::table('messages', function (Blueprint $table) {
            $table->string('message', 255)->change();
        });
    }
};
