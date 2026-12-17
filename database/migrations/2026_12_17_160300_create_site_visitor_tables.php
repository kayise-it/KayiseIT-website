<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_visitors', function (Blueprint $table) {
            $table->id();
            $table->char('token', 32)->unique();
            $table->timestamp('first_seen_at');
            $table->timestamp('last_seen_at');
            $table->index('first_seen_at');
        });

        Schema::create('site_visitor_days', function (Blueprint $table) {
            $table->id();
            $table->foreignId('site_visitor_id')->constrained('site_visitors')->cascadeOnDelete();
            $table->date('visited_on');
            $table->unsignedInteger('pageviews')->default(0);
            $table->unique(['site_visitor_id', 'visited_on']);
            $table->index('visited_on');
        });

        Schema::create('site_page_days', function (Blueprint $table) {
            $table->id();
            $table->date('visited_on');
            $table->string('path', 180);
            $table->unsignedInteger('views')->default(0);
            $table->unique(['visited_on', 'path']);
            $table->index('visited_on');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_page_days');
        Schema::dropIfExists('site_visitor_days');
        Schema::dropIfExists('site_visitors');
    }
};
