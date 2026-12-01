<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE clients MODIFY email VARCHAR(255) NULL');
    }

    public function down(): void
    {
        DB::statement("UPDATE clients SET email = CONCAT('missing-', id, '@offline.kayise.local') WHERE email IS NULL OR email = ''");
        DB::statement('ALTER TABLE clients MODIFY email VARCHAR(255) NOT NULL');
    }
};
