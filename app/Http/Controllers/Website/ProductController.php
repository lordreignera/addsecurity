<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = mb_substr(trim((string) $request->query('search')), 0, 100);
        $selectedCategory = (string) $request->query('category');
        $sort = (string) $request->query('sort', 'latest');
        $availability = (string) $request->query('availability');
        $selectedBrand = mb_substr(trim((string) $request->query('brand')), 0, 120);

        $categories = ProductCategory::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
        $brands = Product::query()->active()->whereNotNull('brand')->where('brand', '!=', '')
            ->distinct()->orderBy('brand')->pluck('brand');

        $products = Product::query()
            ->active()
            ->with('category', 'approvedSupplierOffers.supplier')
            ->when($selectedCategory !== '', function ($query) use ($selectedCategory) {
                $query->whereHas('category', fn ($category) => $category->where('slug', $selectedCategory));
            })
            ->when($search !== '', fn (Builder $query) => $this->matchSearch($query, $search))
            ->when($selectedBrand !== '', fn (Builder $query) => $query->where('brand', $selectedBrand))
            ->when($availability === 'in_stock', fn (Builder $query) => $query->where(function (Builder $stock): void {
                $stock->where('stock_quantity', '>', 0)->orWhereHas('approvedSupplierOffers');
            }))
            ->when($sort === 'price_low', fn ($query) => $query->orderByRaw($this->marketplacePriceSql().' ASC'))
            ->when($sort === 'price_high', fn ($query) => $query->orderByRaw($this->marketplacePriceSql().' DESC'))
            ->when($sort === 'name', fn ($query) => $query->orderBy('name'))
            ->when(! in_array($sort, ['price_low', 'price_high', 'name'], true), fn ($query) => $query->latest())
            ->paginate(16)
            ->withQueryString();

        return view('website.products.index', compact('categories', 'brands', 'products', 'search', 'selectedCategory', 'selectedBrand', 'sort', 'availability'));
    }

    public function suggest(Request $request): JsonResponse
    {
        $search = mb_substr(trim((string) $request->query('search')), 0, 100);

        if (mb_strlen($search) < 1) {
            return response()->json(['products' => []]);
        }

        $query = Product::query()->active()->with('category', 'approvedSupplierOffers.supplier');
        $this->matchSearch($query, $search);
        $total = (clone $query)->count();

        $products = $query
            ->orderBy('name')
            ->limit(100)
            ->get();

        return response()->json(['total' => $total, 'products' => $products->map(fn (Product $product) => [
            'name' => $product->name,
            'url' => route('website.products.show', $product),
            'cart_url' => route('website.cart.store', $product),
            'image' => $product->image_url,
            'category' => $product->category?->name ?? 'AddSecurity product',
            'brand' => $product->brand,
            'price' => $product->marketplace_price > 0
                ? 'UGX '.number_format($product->marketplace_price)
                : 'Price on request',
            'in_stock' => $product->marketplace_stock_quantity > 0 && $product->marketplace_price > 0,
        ])]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load('category', 'approvedSupplierOffers.supplier');

        return view('website.products.show', compact('product'));
    }

    private function matchSearch(Builder $query, string $search): void
    {
        $query->where(function (Builder $inner) use ($search): void {
            $inner->where('name', 'like', "%{$search}%")
                ->orWhere('sku', 'like', "%{$search}%")
                ->orWhere('brand', 'like', "%{$search}%")
                ->orWhere('color', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")
                ->orWhereHas('category', fn (Builder $category) => $category->where('name', 'like', "%{$search}%"));
        });
    }

    private function marketplacePriceSql(): string
    {
        return "CASE WHEN products.stock_quantity > 0 THEN products.price ELSE COALESCE((SELECT MIN(supplier_offers.customer_price) FROM supplier_offers INNER JOIN suppliers ON suppliers.id = supplier_offers.supplier_id WHERE supplier_offers.product_id = products.id AND supplier_offers.status = 'approved' AND supplier_offers.direct_fulfilment = 1 AND supplier_offers.quantity_available > 0 AND suppliers.is_active = 1 AND suppliers.is_approved = 1), products.price) END";
    }
}
