<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('app_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        DB::table('app_settings')->insert([
            'key' => 'customer_markup_percentage',
            'value' => '12',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('products')
            ->where('cost_price', '>', 0)
            ->update(['price' => DB::raw('ROUND(cost_price * 1.12)')]);

        DB::table('supplier_offers')
            ->where('supplier_price', '>', 0)
            ->update(['customer_price' => DB::raw('ROUND(supplier_price * 1.12)')]);
    }

    public function down(): void
    {
        Schema::dropIfExists('app_settings');
    }
};
