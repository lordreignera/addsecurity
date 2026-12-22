<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('products')
            ->where('cost_price', '>', 0)
            ->where('price', '<=', 0)
            ->orderBy('id')
            ->chunkById(200, function ($products): void {
                foreach ($products as $product) {
                    // Temporary customer pricing uses a 30% markup, rounded to the nearest UGX 1,000.
                    $price = (int) (round(((float) $product->cost_price * 1.3) / 1000) * 1000);

                    DB::table('products')->where('id', $product->id)->update([
                        'price' => $price,
                        'updated_at' => now(),
                    ]);
                }
            });

        // Hide catalogue entries whose supplier cost has not yet been confirmed.
        DB::table('products')
            ->where('cost_price', '<=', 0)
            ->where('price', '<=', 0)
            ->update(['is_active' => false, 'updated_at' => now()]);
    }

    public function down(): void
    {
        // Do not overwrite prices that staff may edit after this migration runs.
    }
};
