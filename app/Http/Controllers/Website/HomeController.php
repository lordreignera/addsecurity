<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\StorefrontBanner;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $baseProducts = Product::query()
            ->active()
            ->with('category', 'approvedSupplierOffers.supplier')
            ->latest();

        $products = (clone $baseProducts)->limit(18)->get();
        $newArrivals = (clone $baseProducts)->limit(12)->get();
        $featuredProducts = Product::query()->active()->where('is_featured', true)
            ->with('category', 'approvedSupplierOffers.supplier')->latest()->limit(12)->get();
        $brands = Product::query()->active()->whereNotNull('brand')->where('brand', '!=', '')
            ->distinct()->orderBy('brand')->pluck('brand');

        $categories = ProductCategory::query()
            ->where('is_active', true)
            ->whereHas('products', fn ($query) => $query->active())
            ->withCount(['products' => fn ($query) => $query->active()])
            ->with(['products' => fn ($query) => $query->active()->latest()])
            ->orderBy('name')
            ->get();

        $banners = StorefrontBanner::visible()->with('product', 'category')
            ->orderBy('sort_order')->orderBy('id')->get();
        $heroBanners = $banners->where('placement', 'hero');
        $promotionBanners = $banners->where('placement', 'promotion');

        return view('website.home', compact('products', 'newArrivals', 'featuredProducts', 'brands', 'categories', 'heroBanners', 'promotionBanners'));
    }
}
