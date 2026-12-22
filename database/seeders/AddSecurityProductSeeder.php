<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\InventoryBatch;
use App\Services\InventoryService;
use App\Services\ProductCodeGenerator;
use App\Services\PricingSettings;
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
            $category = ProductCategory::firstOrCreate(
                ['slug' => Str::slug($categoryName)],
                ['name' => $categoryName, 'is_active' => true],
            );

            Product::firstOrCreate(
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
        $inventory = app(InventoryService::class);
        $pricing = app(PricingSettings::class);
        $markup = $pricing->markupPercentage();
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
            $supplierCost = (int) ($item['supplier_cost'] ?? 0);
            $customerPrice = $supplierCost > 0 ? $pricing->customerPrice($supplierCost, $markup) : 0;

            if (! is_file($imagePath)) {
                throw new \RuntimeException('Catalogue image not found: '.$item['image_path']);
            }

            $product = Product::firstOrCreate(
                ['slug' => $slug],
                [
                    'product_category_id' => $category->id,
                    'name' => $item['name'],
                    'sku' => $codes->next(),
                    'brand' => $item['brand'],
                    'color' => $item['color'] ?? null,
                    'description' => $item['description'],
                    'unit' => $item['unit'] ?? 'Piece',
                    'cost_price' => $supplierCost,
                    'price' => $customerPrice,
                    'warehouse_stock_quantity' => 0,
                    'stock_quantity' => 0,
                    'reorder_level' => 0,
                    'image_path' => $item['image_path'],
                    'is_active' => $customerPrice > 0,
                    'is_featured' => false,
                ],
            );

            // One-time, costed demo stock for fresh databases and empty legacy rows.
            // Existing inventory (including exhausted batches) is never replenished
            // by rerunning the catalogue seeder.
            if ($product->price > 0
                && $product->cost_price > 0
                && (int) $product->stock_quantity === 0
                && (int) $product->warehouse_stock_quantity === 0
                && ! InventoryBatch::query()->where('product_id', $product->id)->exists()) {
                $inventory->recordOpeningStock($product, [
                    'warehouse_quantity' => 10,
                    'display_quantity' => 10,
                    'unit_cost' => (float) $product->cost_price,
                    'unit_price' => (float) $product->price,
                    'occurred_at' => now()->toDateString(),
                    'notes' => 'Initial demo inventory seeded for AddSecurity catalogue dry run.',
                ]);
            }
        }
    }
}
