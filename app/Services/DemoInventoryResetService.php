<?php

namespace App\Services;

use App\Models\InventoryBatch;
use App\Models\InventoryMovement;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use RuntimeException;

class DemoInventoryResetService
{
    public static function enabled(): bool
    {
        return (app()->environment(['local', 'testing']) && \App\Support\PaymentMode::demoEnabled())
            || (bool) config('addsecurity.allow_demo_inventory_reset_online');
    }

    public function reset(): array
    {
        if (! self::enabled()) {
            throw new RuntimeException('Demo inventory reset is not enabled for this environment.');
        }

        $catalogue = json_decode(File::get(database_path('seeders/data/addsecurity_catalogue.json')), true, flags: JSON_THROW_ON_ERROR);
        $seedBySlug = collect($catalogue['products'])->keyBy(fn (array $item): string => \Illuminate\Support\Str::slug($item['name']));
        $products = Product::query()->whereIn('slug', $seedBySlug->keys())->get();
        $productIds = $products->modelKeys();
        $pricing = app(PricingSettings::class);
        $markup = $pricing->markupPercentage();

        DB::transaction(function () use ($products, $seedBySlug, $productIds, $pricing, $markup): void {
            InventoryMovement::query()->whereIn('product_id', $productIds)->delete();
            InventoryBatch::query()->whereIn('product_id', $productIds)->delete();

            foreach ($products as $product) {
                $item = $seedBySlug->get($product->slug);
                $cost = (int) ($item['supplier_cost'] ?? 0);
                $price = $cost > 0 ? $pricing->customerPrice($cost, $markup) : 0;
                $product->forceFill([
                    'cost_price' => $cost,
                    'price' => $price,
                    'warehouse_stock_quantity' => 0,
                    'stock_quantity' => 0,
                    'is_active' => $price > 0,
                ])->save();
            }

            $inventory = app(InventoryService::class);
            foreach ($products as $product) {
                if ($product->price <= 0 || $product->cost_price <= 0) {
                    continue;
                }

                $inventory->recordOpeningStock($product, [
                    'warehouse_quantity' => 10,
                    'display_quantity' => 10,
                    'unit_cost' => (float) $product->cost_price,
                    'unit_price' => (float) $product->price,
                    'occurred_at' => now()->toDateString(),
                    'notes' => 'Demo inventory reset to seeded opening values.',
                ]);
            }

            $products->each->refresh();
        }, 3);

        return [
            'catalogue_products' => $products->count(),
            'priced_products' => $products->where('price', '>', 0)->count(),
            'display_units' => $products->sum('stock_quantity'),
            'warehouse_units' => $products->sum('warehouse_stock_quantity'),
        ];
    }
}
