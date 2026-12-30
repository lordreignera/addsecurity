<?php

namespace App\Services;

use App\Models\ShoppingList;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class OrderStockLines
{
    /** Group duplicate lines before both availability checks and stock allocation. */
    public static function forSource(ShoppingList $order, string $source): Collection
    {
        $key = $source === 'supplier' ? 'supplier_offer_id' : 'product_id';

        return $order->fulfilmentItems()
            ->filter(fn (array $item): bool => ($item['fulfilment_source'] ?? 'addsecurity') === $source
                && (int) ($item['quantity'] ?? 0) > 0)
            ->groupBy($key)
            ->map(function (Collection $lines): array {
                if ($lines->map(fn ($line) => round((float) ($line['unit_price'] ?? 0), 2))->unique()->count() > 1) {
                    throw ValidationException::withMessages(['payment' => 'Duplicate item lines must use the same selling price. Review the quotation before payment.']);
                }
                $item = $lines->first();
                $item['quantity'] = (int) $lines->sum('quantity');

                return $item;
            })->sortBy($key)->values();
    }
}
