<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('carousels', function (Blueprint $table) {
            if (! Schema::hasColumn('carousels', 'ends_at')) {
                $table->timestamp('ends_at')->nullable()->after('cta_label');
            }
            if (! Schema::hasColumn('carousels', 'review_at')) {
                $table->timestamp('review_at')->nullable()->after('ends_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('carousels', function (Blueprint $table) {
            foreach (['review_at', 'ends_at'] as $column) {
                if (Schema::hasColumn('carousels', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
