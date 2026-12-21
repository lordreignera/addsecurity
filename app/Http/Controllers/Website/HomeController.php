<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $products = Product::query()
            ->active()
            ->with('category', 'approvedSupplierOffers.supplier')
            ->orderBy('name')
            ->get();

        $categories = ProductCategory::query()
            ->where('is_active', true)
            ->whereHas('products', fn ($query) => $query->active())
            ->withCount(['products' => fn ($query) => $query->active()])
            ->orderBy('name')
            ->get();

        return view('website.home', compact('products', 'categories'));
    }
}
