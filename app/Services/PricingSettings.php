<?php

namespace App\Services;

use App\Models\AppSetting;
use App\Models\Product;
use App\Models\SupplierOffer;
use Illuminate\Support\Facades\DB;

class PricingSettings
{
    public const MARKUP_KEY = 'customer_markup_percentage';
    public const DEFAULT_MARKUP_PERCENTAGE = 12.0;

    public function markupPercentage(): float
    {
        return (float) (AppSetting::query()->where('key', self::MARKUP_KEY)->value('value')
            ?? self::DEFAULT_MARKUP_PERCENTAGE);
    }

    public function customerPrice(float|int|string $wholesalePrice, ?float $percentage = null): int
    {
        $markup = $percentage ?? $this->markupPercentage();

        $cost = (float) $wholesalePrice;
        $calculated = (int) round($cost * (1 + ($markup / 100)));

        return $markup > 0 && $cost > 0 ? max($calculated, (int) floor($cost) + 1) : $calculated;
    }

    /** Save the rule and apply it to all catalogue and supplier wholesale prices. */
    public function updateMarkupAndReprice(float $percentage): array
    {
        return DB::transaction(function () use ($percentage): array {
            AppSetting::query()->updateOrCreate(
                ['key' => self::MARKUP_KEY],
                ['value' => (string) $percentage],
            );

            $products = Product::query()->where('cost_price', '>', 0)->get();
            foreach ($products as $product) {
                $product->forceFill(['price' => $this->customerPrice($product->cost_price, $percentage)])->save();
            }

            $offers = SupplierOffer::query()->where('supplier_price', '>', 0)->get();
            foreach ($offers as $offer) {
                $offer->forceFill(['customer_price' => $this->customerPrice($offer->supplier_price, $percentage)])->save();
            }

            return ['products' => $products->count(), 'supplier_offers' => $offers->count()];
        }, 3);
    }
}
