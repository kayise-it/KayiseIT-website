<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('brand_colors', function (Blueprint $table) {
            $table->id();
            $table->string('slot');
            $table->string('hex', 7);
            $table->timestamps();

            $table->unique('slot');
        });

        $now = now();
        $defaults = [
            'navy' => '#0F172A',
            'blue' => '#183EA4',
            'green' => '#28663D',
            'bright_green' => '#22C55E',
            'page' => '#FFFFFF',
            'text' => '#1A1A1A',
            'footer_green' => '#00B050',
            'header_green' => '#59BB55',
        ];

        if (Schema::hasTable('brand_bible_tiles')) {
            $fromTiles = [
                'navy' => ['kicker' => 'Website', 'title' => 'Navy'],
                'blue' => ['kicker' => 'Website', 'title' => 'Blue'],
                'green' => ['kicker' => 'Website', 'title' => 'Green'],
                'bright_green' => ['kicker' => 'Website', 'title' => 'Bright green'],
                'page' => ['kicker' => '60% page', 'title' => 'White'],
                'text' => ['kicker' => '30% text', 'title' => 'Near-black'],
                'footer_green' => ['kicker' => '10% accent', 'title' => 'Footer green'],
                'header_green' => ['kicker' => '10% accent', 'title' => 'Header bar'],
            ];

            foreach ($fromTiles as $slot => $match) {
                $swatch = DB::table('brand_bible_tiles')
                    ->where('kicker', $match['kicker'])
                    ->where('title', $match['title'])
                    ->value('swatch');
                if (is_string($swatch) && preg_match('/^#[0-9A-Fa-f]{6}$/', $swatch)) {
                    $defaults[$slot] = strtoupper($swatch);
                }
            }

            DB::table('brand_bible_tiles')
                ->where(function ($query) {
                    $query->where('kicker', 'Website')
                        ->orWhereIn('kicker', ['60% page', '30% text', '10% accent', 'Colour rule']);
                })
                ->delete();
        }

        foreach ($defaults as $slot => $hex) {
            DB::table('brand_colors')->insert([
                'slot' => $slot,
                'hex' => $hex,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('brand_colors');
    }
};
