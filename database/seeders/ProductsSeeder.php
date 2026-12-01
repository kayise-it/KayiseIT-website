<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $products = [
            [
                'name' => 'KIT Accounting',
                'slug' => 'kit-accounting',
                'description' => 'Run invoices, VAT, and payments from one ledger.',
                'status' => 'available',
                'icon_color' => 'green',
                'features' => [
                    'Invoice Management & Tracking',
                    'Financial Reporting & Analytics',
                    'Expense Tracking',
                ],
                'cta_text' => 'Learn More',
                'cta_route' => 'contact',
                'show_on_frontend' => true,
                'display_order' => 1,
            ],
            [
                'name' => 'QR Code Generator',
                'slug' => 'qr-code-generator',
                'description' => 'Make a code for a poster, form, or counter in a minute.',
                'status' => 'available',
                'icon_color' => 'blue',
                'features' => [
                    'Multiple QR Code Types',
                    'Customizable Design & Colors',
                    'High-Quality Export Options',
                ],
                'cta_text' => 'Generate QR Code',
                'cta_route' => 'qr-code-generator',
                'show_on_frontend' => true,
                'display_order' => 2,
            ],
            [
                'name' => 'Asset Management',
                'slug' => 'asset-management',
                'description' => 'Know what you own, where it is, and who has it.',
                'status' => 'coming_soon',
                'icon_color' => 'purple',
                'features' => null,
                'cta_text' => 'Learn More',
                'cta_route' => 'contact',
                'show_on_frontend' => true,
                'display_order' => 3,
            ],
            [
                'name' => 'Project Management',
                'slug' => 'project-management',
                'description' => 'See the work, the owner, and the date in one place.',
                'status' => 'coming_soon',
                'icon_color' => 'indigo',
                'features' => null,
                'cta_text' => 'Learn More',
                'cta_route' => 'contact',
                'show_on_frontend' => true,
                'display_order' => 4,
            ],
            [
                'name' => 'Document Management',
                'slug' => 'document-management',
                'description' => 'Pull up the file a client asked for without searching inboxes.',
                'status' => 'coming_soon',
                'icon_color' => 'teal',
                'features' => null,
                'cta_text' => 'Learn More',
                'cta_route' => 'contact',
                'show_on_frontend' => true,
                'display_order' => 5,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['slug' => $product['slug']],
                $product
            );
        }
    }
}
