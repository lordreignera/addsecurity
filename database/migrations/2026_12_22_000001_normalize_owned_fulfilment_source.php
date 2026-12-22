<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('shopping_list_items')
            ->where('fulfilment_source', '!=', 'supplier')
            ->update(['fulfilment_source' => 'addsecurity']);

        Schema::table('shopping_list_items', function (Blueprint $table): void {
            $table->string('fulfilment_source')->default('addsecurity')->change();
        });
    }

    public function down(): void
    {
        // Historical owned-stock rows keep their normalized source marker.
    }
};
