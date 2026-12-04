<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('brand_bible_tiles', function (Blueprint $table) {
            $table->id();
            $table->string('kicker')->nullable();
            $table->string('title');
            $table->text('body')->nullable();
            $table->string('swatch', 7)->nullable();
            $table->string('image_path')->nullable();
            $table->string('download_label')->nullable();
            $table->string('download_path')->nullable();
            $table->string('size', 12)->default('small');
            $table->unsignedInteger('sort_order')->default(100);
            $table->timestamps();
        });

        $now = now();
        $rows = [
            ['kicker' => 'Trading name', 'title' => 'KAYISE IT', 'body' => 'Write the trading name as KAYISE IT. Use the legal name on contracts, invoices, and the letterhead footer.', 'size' => 'large', 'sort_order' => 10],
            ['kicker' => 'Legal name', 'title' => 'KAYISE IT (Pty) Limited', 'body' => null, 'size' => 'wide', 'sort_order' => 20],
            ['kicker' => 'Logo', 'title' => 'Logo', 'body' => 'images/letterhead/kayise-logo.png', 'image_path' => 'images/letterhead/kayise-logo.png', 'size' => 'tall', 'sort_order' => 30],
            ['kicker' => 'Watermark', 'title' => 'Watermark', 'body' => 'images/letterhead/kayise-watermark.png', 'image_path' => 'images/letterhead/kayise-watermark.png', 'size' => 'tall', 'sort_order' => 40],
            ['kicker' => 'Colour rule', 'title' => '60 / 30 / 10', 'body' => 'Official pages are mostly white, then near-black text, with green only as the accent.', 'size' => 'wide', 'sort_order' => 50],
            ['kicker' => '60% page', 'title' => 'White', 'body' => '#FFFFFF', 'swatch' => '#FFFFFF', 'size' => 'small', 'sort_order' => 60],
            ['kicker' => '30% text', 'title' => 'Near-black', 'body' => '#1A1A1A. Header block text is #111111.', 'swatch' => '#1A1A1A', 'size' => 'small', 'sort_order' => 70],
            ['kicker' => '10% accent', 'title' => 'Footer green', 'body' => '#00B050', 'swatch' => '#00B050', 'size' => 'small', 'sort_order' => 80],
            ['kicker' => '10% accent', 'title' => 'Header bar', 'body' => '#59BB55', 'swatch' => '#59BB55', 'size' => 'small', 'sort_order' => 90],
            ['kicker' => 'Document font', 'title' => 'Aptos', 'body' => '12pt body, 10pt footer. Space after a paragraph is 8pt.', 'size' => 'large', 'sort_order' => 100],
            ['kicker' => 'Email fallback', 'title' => 'Mail clients', 'body' => "Aptos, Calibri, 'Segoe UI', Arial, sans-serif", 'size' => 'wide', 'sort_order' => 110],
            ['kicker' => 'Font files', 'title' => 'Aptos files', 'body' => 'resources/fonts/aptos/ — Aptos.ttf, Aptos-Bold.ttf, Aptos-Italic.ttf, Aptos-Bold-Italic.ttf', 'size' => 'wide', 'sort_order' => 120],
            ['kicker' => 'Website type', 'title' => 'Montserrat', 'body' => 'The public website stays on Montserrat. Do not restyle the site to Aptos.', 'size' => 'wide', 'sort_order' => 130],
            ['kicker' => 'Word template', 'title' => 'Letterhead template', 'body' => "resources/letterhead/source/KIT_Template.dotx\nA4. Margins 1 inch on every side.", 'download_label' => 'Download template', 'download_path' => 'builtin:letterhead', 'size' => 'large', 'sort_order' => 140],
            ['kicker' => 'Invoice letterhead', 'title' => 'Invoice', 'body' => "Invoices use the shared letterhead.\nresources/views/pdf/invoice.blade.php\nresources/views/documents/letterhead.blade.php", 'size' => 'wide', 'sort_order' => 150],
            ['kicker' => 'Quotation letterhead', 'title' => 'Quotation', 'body' => 'resources/views/pdf/quotation.blade.php', 'size' => 'wide', 'sort_order' => 160],
            ['kicker' => 'Registration', 'title' => '2015/184122/07', 'body' => null, 'size' => 'small', 'sort_order' => 170],
            ['kicker' => 'VAT', 'title' => '9321663180', 'body' => null, 'size' => 'small', 'sort_order' => 180],
            ['kicker' => 'Phone', 'title' => '+27 87 702 2625', 'body' => null, 'size' => 'small', 'sort_order' => 190],
            ['kicker' => 'Email', 'title' => 'info@kayiseit.co.za', 'body' => null, 'size' => 'small', 'sort_order' => 200],
            ['kicker' => 'Website', 'title' => 'www.kayiseit.com', 'body' => null, 'size' => 'small', 'sort_order' => 210],
            ['kicker' => 'Header address', 'title' => 'Letterhead address', 'body' => 'Office 2, Second Floor, Nelbro Building, 39B Brown Street, Nelspruit, 1200', 'size' => 'wide', 'sort_order' => 220],
            ['kicker' => 'Footer address', 'title' => 'Footer line', 'body' => '39B Brown Street, Nelspruit , South Africa, 1200', 'size' => 'wide', 'sort_order' => 230],
            ['kicker' => 'Directors', 'title' => 'Thando Hlophe', 'body' => null, 'size' => 'small', 'sort_order' => 240],
            ['kicker' => 'Authorised signatory', 'title' => 'Thando Vuyani Hlophe', 'body' => 'Chief Executive Officer and Director', 'size' => 'wide', 'sort_order' => 250],
            ['kicker' => 'Website', 'title' => 'Navy', 'body' => '#0F172A', 'swatch' => '#0F172A', 'size' => 'small', 'sort_order' => 260],
            ['kicker' => 'Website', 'title' => 'Blue', 'body' => '#183EA4', 'swatch' => '#183EA4', 'size' => 'small', 'sort_order' => 270],
            ['kicker' => 'Website', 'title' => 'Green', 'body' => '#28663D', 'swatch' => '#28663D', 'size' => 'small', 'sort_order' => 280],
            ['kicker' => 'Website', 'title' => 'Bright green', 'body' => '#22C55E', 'swatch' => '#22C55E', 'size' => 'small', 'sort_order' => 290],
        ];

        DB::table('brand_bible_tiles')->insert(array_map(function (array $row) use ($now) {
            return [
                'kicker' => $row['kicker'] ?? null,
                'title' => $row['title'],
                'body' => $row['body'] ?? null,
                'swatch' => $row['swatch'] ?? null,
                'image_path' => $row['image_path'] ?? null,
                'download_label' => $row['download_label'] ?? null,
                'download_path' => $row['download_path'] ?? null,
                'size' => $row['size'],
                'sort_order' => $row['sort_order'],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }, $rows));
    }

    public function down(): void
    {
        Schema::dropIfExists('brand_bible_tiles');
    }
};
