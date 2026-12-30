<?php

namespace App\Services;

use App\Models\InventoryMovement;
use App\Models\Product;

class InventoryAuditService
{
    /** Read-only checks: never infer opening stock or rewrite existing records. */
    public function issues(): array
    {
        $issues = [];
        Product::query()->withInventoryBalances()->with('inventoryBatches')
            ->withSum('inventoryMovements as warehouse_ledger_delta', 'warehouse_quantity_delta')
            ->withSum('inventoryMovements as display_ledger_delta', 'display_quantity_delta')
            ->chunkById(100, function ($products) use (&$issues): void {
                foreach ($products as $product) {
                    foreach ([
                        'warehouse' => [(int) $product->warehouse_stock_quantity, (int) $product->warehouse_batch_quantity, (int) $product->warehouse_ledger_delta],
                        'display' => [(int) $product->stock_quantity, (int) $product->display_batch_quantity, (int) $product->display_ledger_delta],
                    ] as $location => [$count, $batches, $movements]) {
                        if ($count !== $batches || $count !== $movements || $count < 0) {
                            $issues[] = [$product->sku, $location.' balance', "Product: {$count}; costed batches: {$batches}; movement balance: {$movements}"];
                        }
                    }
                    foreach ($product->inventoryBatches as $batch) {
                        $locations = $batch->warehouse_remaining_quantity + $batch->display_remaining_quantity;
                        if ($batch->remaining_quantity !== $locations || $batch->quantity_received < $batch->remaining_quantity
                            || min($batch->warehouse_remaining_quantity, $batch->display_remaining_quantity, $batch->remaining_quantity) < 0) {
                            $issues[] = [$product->sku, $batch->batch_reference, 'Received, remaining and location quantities do not reconcile.'];
                        }
                    }
                }
            });

        InventoryMovement::query()->whereIn('type', [InventoryMovement::TYPE_SALE_PAID, InventoryMovement::TYPE_UNAVAILABLE_STOCK_WRITEOFF])
            ->chunkById(200, function ($movements) use (&$issues): void {
                foreach ($movements as $movement) {
                    if (MoneyCalculator::subtract($movement->total_revenue, $movement->total_cost)
                        !== (float) $movement->profit) {
                        $issues[] = [$movement->sku, $movement->reference, 'Recorded profit differs from revenue less recorded acquisition cost.'];
                    }
                }
            });

        return $issues;
    }
}
