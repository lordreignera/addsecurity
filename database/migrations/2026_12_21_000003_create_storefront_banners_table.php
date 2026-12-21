<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('storefront_banners', function (Blueprint $table): void {
            $table->id();
            $table->string('placement', 20)->default('hero');
            $table->string('eyebrow', 80)->nullable();
            $table->string('title', 180);
            $table->text('subtitle')->nullable();
            $table->string('button_label', 60)->default('Shop now');
            $table->string('desktop_image_path');
            $table->string('mobile_image_path')->nullable();
            $table->string('target_type', 20);
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('product_category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('collection', 30)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['placement', 'is_active', 'sort_order']);
            $table->index(['starts_at', 'ends_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('storefront_banners');
    }
};
