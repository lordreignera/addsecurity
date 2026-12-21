<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class StorefrontBanner extends Model
{
    protected $fillable = [
        'placement', 'eyebrow', 'title', 'subtitle', 'button_label',
        'desktop_image_path', 'mobile_image_path', 'target_type',
        'product_id', 'product_category_id', 'collection', 'sort_order',
        'starts_at', 'ends_at', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where(fn (Builder $q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn (Builder $q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', now()));
    }

    public function imageUrl(bool $mobile = false): string
    {
        $path = $mobile && $this->mobile_image_path ? $this->mobile_image_path : $this->desktop_image_path;

        if (is_file(public_path($path))) {
            return asset($path);
        }

        return Storage::disk(Product::imageDisk())->url($path);
    }

    public function targetUrl(): string
    {
        return match ($this->target_type) {
            'product' => $this->product?->is_active ? route('website.products.show', $this->product) : route('website.products.index'),
            'category' => $this->category?->is_active ? route('website.products.index', ['category' => $this->category->slug]) : route('website.products.index'),
            'collection' => match ($this->collection) {
                'new_arrivals' => route('website.home').'#new-arrivals',
                'featured' => route('website.home').'#featured-products',
                'special_offers' => route('website.home').'#special-offers',
                default => route('website.products.index'),
            },
            default => route('website.products.index'),
        };
    }
}
