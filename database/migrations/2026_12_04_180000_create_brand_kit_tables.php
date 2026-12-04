<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('brand_fonts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->boolean('is_company')->default(false);
            $table->timestamps();

            $table->unique('name');
        });

        Schema::create('brand_font_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_font_id')->constrained('brand_fonts')->cascadeOnDelete();
            $table->unsignedSmallInteger('weight')->default(400);
            $table->string('style', 16)->default('normal');
            $table->string('path');
            $table->string('original_name')->nullable();
            $table->timestamps();
        });

        Schema::create('brand_font_uses', function (Blueprint $table) {
            $table->id();
            $table->string('target');
            $table->foreignId('brand_font_id')->constrained('brand_fonts')->cascadeOnDelete();
            $table->timestamps();

            $table->unique('target');
        });

        Schema::create('brand_logos', function (Blueprint $table) {
            $table->id();
            $table->string('slot');
            $table->string('path');
            $table->string('original_name')->nullable();
            $table->timestamps();

            $table->unique('slot');
        });

        if (Schema::hasTable('brand_bible_tiles')) {
            DB::table('brand_bible_tiles')->where('title', 'Montserrat')->update([
                'body' => 'Until a company font is uploaded on this page, the public website stays on Montserrat and documents stay on Aptos. The company font then replaces both. A heading, buttons, documents, or emails can keep a different uploaded font.',
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('brand_logos');
        Schema::dropIfExists('brand_font_uses');
        Schema::dropIfExists('brand_font_files');
        Schema::dropIfExists('brand_fonts');
    }
};
