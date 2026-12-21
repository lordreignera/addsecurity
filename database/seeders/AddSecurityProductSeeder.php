<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Services\ProductCodeGenerator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class AddSecurityProductSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['CCTV Surveillance', 'CCTV Camera System', 'Integrated cameras and recording for home and business surveillance.'],
            ['Access Control', 'Biometric Access Reader', 'Biometric identification hardware for controlled entry points.'],
            ['Video Intercoms', 'Video Intercom System', 'Two way video communication and visitor screening at the entrance.'],
            ['Smart Locks', 'Smart Door Lock', 'Intelligent door access with convenient and secure entry control.'],
            ['Automatic Gates and Barriers', 'Automatic Gate System', 'Automated access for residential and commercial entrances.'],
            ['Intruder Alarms', 'Intruder Detection System', 'Sensors and alarm controls for detecting unauthorised entry.'],
            ['Perimeter Security', 'Electric Fence System', 'Perimeter protection designed for a property’s boundary.'],
            ['Smart Lighting and Automation', 'Smart Lighting Control', 'Connected lighting and automation for smarter buildings.'],
        ];

        $image = 'images/website/addsecurity-products.png';

        foreach ($items as [$categoryName, $name, $description]) {
            $category = ProductCategory::updateOrCreate(
                ['slug' => Str::slug($categoryName)],
                ['name' => $categoryName, 'is_active' => true],
            );

            Product::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'product_category_id' => $category->id,
                    'name' => $name,
                    'sku' => 'AS-'.Str::upper(Str::substr(Str::slug($name, ''), 0, 8)),
                    'description' => $description,
                    'brand' => 'AddSecurity Systems',
                    'unit' => 'system',
                    'cost_price' => 0,
                    'price' => 0,
                    'warehouse_stock_quantity' => 0,
                    'stock_quantity' => 0,
                    'reorder_level' => 0,
                    'image_path' => $image,
                    // Keep catalogue examples out of checkout until real prices and stock are entered.
                    'is_active' => false,
                    'is_featured' => false,
                ],
            );
        }

        $cataloguePath = database_path('seeders/data/addsecurity_catalogue.json');
        $catalogue = json_decode(File::get($cataloguePath), true, flags: JSON_THROW_ON_ERROR);
        $codes = app(ProductCodeGenerator::class);
        foreach ($catalogue['categories'] as $category) {
            ProductCategory::firstOrCreate(
                ['slug' => Str::slug($category)],
                ['name' => $category, 'is_active' => true],
            );
        }

        foreach ($catalogue['products'] as $item) {
            $category = ProductCategory::where('slug', Str::slug($item['category']))->firstOrFail();
            $slug = Str::slug($item['name']);
            $imagePath = public_path($item['image_path']);

            if (! is_file($imagePath)) {
                throw new \RuntimeException('Catalogue image not found: '.$item['image_path']);
            }

            Product::firstOrCreate(
                ['slug' => $slug],
                [
                    'product_category_id' => $category->id,
                    'name' => $item['name'],
                    'sku' => $codes->next(),
                    'brand' => $item['brand'],
                    'color' => $item['color'] ?? null,
                    'description' => $item['description'],
                    'unit' => $item['unit'] ?? 'Piece',
                    'cost_price' => $item['supplier_cost'] ?? 0,
                    'price' => 0,
                    'warehouse_stock_quantity' => 0,
                    'stock_quantity' => 0,
                    'reorder_level' => 0,
                    'image_path' => $item['image_path'],
                    'is_active' => true,
                    'is_featured' => false,
                ],
            );
        }
    }
}
