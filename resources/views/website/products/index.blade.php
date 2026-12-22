@extends('website.layout')

@section('title', 'Shop Products | AddTech')

@section('content')
    <section class="border-b border-[#e5e5e5] bg-white">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <p class="text-[11px] font-extrabold uppercase text-red-700">Shared AddSecurity Limited product catalogue</p>
            <h1 class="mt-2 text-[28px] font-extrabold leading-tight text-[#111111] sm:text-[34px]">Shop AddTech technology and AddSecurity Systems products</h1>
            <p class="mt-2 max-w-3xl text-sm leading-6 text-slate-600">Browse electronics, appliances and everyday gadgets from AddTech alongside security equipment and connected protection products from AddSecurity Systems.</p>

            <form id="product-filter-form" method="GET" action="{{ route('website.products.index') }}" class="filter-bar mt-5">
                <input name="search" value="{{ $search }}" maxlength="100" autocomplete="off" placeholder="Search products, brand, SKU or description" class="col-span-2 min-h-11 min-w-0 rounded-md border-[#e5e5e5] text-sm font-medium focus:border-red-600 focus:ring-red-600 md:col-span-1">
                <select name="category" class="min-h-11 min-w-0 rounded-md border-[#e5e5e5] text-sm font-medium focus:border-red-600 focus:ring-red-600">
                    <option value="">All categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected($selectedCategory === $category->slug)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <select name="brand" aria-label="Brand" class="min-h-11 min-w-0 rounded-md border-[#e5e5e5] text-sm font-medium focus:border-red-600 focus:ring-red-600">
                    <option value="">All brands</option>
                    @foreach ($brands as $brand)<option value="{{ $brand }}" @selected($selectedBrand === $brand)>{{ $brand }}</option>@endforeach
                </select>
                <select name="sort" class="min-h-11 min-w-0 rounded-md border-[#e5e5e5] text-sm font-medium focus:border-red-600 focus:ring-red-600">
                    <option value="latest" @selected($sort === 'latest')>Newest</option>
                    <option value="price_low" @selected($sort === 'price_low')>Price: low to high</option>
                    <option value="price_high" @selected($sort === 'price_high')>Price: high to low</option>
                    <option value="name" @selected($sort === 'name')>Name</option>
                </select>
                <select name="availability" aria-label="Availability" class="min-h-11 min-w-0 rounded-md border-[#e5e5e5] text-sm font-medium focus:border-red-600 focus:ring-red-600">
                    <option value="">All availability</option>
                    <option value="in_stock" @selected($availability === 'in_stock')>In stock</option>
                </select>
                <button type="submit" class="filter-apply min-h-11 min-w-0 rounded-md px-3 py-2 text-sm font-extrabold sm:px-5">Filter</button>
                <a href="{{ route('website.products.index') }}" class="grid min-h-11 min-w-0 place-items-center rounded-md border border-[#e5e5e5] bg-white px-3 py-2 text-sm font-extrabold text-[#111111] hover:border-red-500 sm:px-5">Clear</a>
            </form>
        </div>
    </section>

    <section class="mx-auto grid max-w-7xl gap-5 px-4 py-6 sm:px-6 lg:grid-cols-[240px_1fr] lg:px-8">
        <aside class="hidden h-fit rounded-md border border-[#e5e5e5] bg-white shadow-sm lg:block">
            <div class="border-b border-slate-100 px-4 py-3">
                <p class="text-sm font-black text-[#111111]">Departments</p>
            </div>
            <nav class="grid p-2 text-[13px] font-bold text-[#111111]" aria-label="Product categories">
                <a href="{{ route('website.products.index', ['search' => $search, 'sort' => $sort]) }}" class="flex items-center justify-between rounded px-3 py-2.5 {{ $selectedCategory === '' ? 'bg-red-50 text-red-700' : 'hover:bg-slate-50 hover:text-red-700' }}">
                    <span>All products</span>
                </a>
                @foreach ($categories as $category)
                    <a href="{{ route('website.products.index', ['category' => $category->slug, 'sort' => $sort]) }}" class="flex items-center justify-between rounded px-3 py-2.5 {{ $selectedCategory === $category->slug ? 'bg-red-50 text-red-700' : 'hover:bg-slate-50 hover:text-red-700' }}">
                        <span>{{ $category->name }}</span>
                    </a>
                @endforeach
            </nav>
        </aside>

        <div id="product-results" class="min-w-0" aria-live="polite" aria-busy="false">
            <div class="mb-4 flex flex-col gap-3 rounded-md border border-[#e5e5e5] bg-white px-4 py-3 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                <p data-live-product-count class="text-sm font-bold text-slate-600">
                    {{ number_format($products->total()) }} products
                    @if ($search)
                        for <span class="text-[#111111]">{{ $search }}</span>
                    @endif
                </p>
                <div class="no-scrollbar flex gap-2 overflow-x-auto text-xs font-black">
                    @foreach ($categories->take(6) as $category)
                        <a href="{{ route('website.products.index', ['category' => $category->slug]) }}" class="whitespace-nowrap rounded-full border border-[#e5e5e5] px-3 py-1.5 text-[#111111] hover:border-red-500 hover:text-red-700">{{ $category->name }}</a>
                    @endforeach
                </div>
            </div>

            <div data-live-product-grid class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4 2xl:grid-cols-6">
                @forelse ($products as $product)
                    <article class="group relative min-w-0 overflow-hidden rounded-md border border-[#e5e5e5] bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        @if ($product->marketplace_stock_quantity > 0 && $product->marketplace_price > 0)
                            <form method="POST" action="{{ route('website.cart.store', $product) }}" class="absolute right-2 top-2 z-10">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" aria-label="Add {{ $product->name }} to cart" title="Add to cart" class="grid size-10 place-items-center rounded-full bg-[#303030] text-2xl font-medium leading-none text-white shadow-md transition hover:scale-105 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2">+</button>
                            </form>
                        @endif
                        <a href="{{ route('website.products.show', $product) }}" class="relative block aspect-square bg-slate-100">
                            <span class="absolute left-2 top-2 z-10 rounded bg-white/95 px-2 py-1 text-[10px] font-black uppercase text-red-700 shadow-sm">{{ $product->category?->name ?? 'Supply' }}</span>
                            <x-ui.responsive-image
                                :src="$product->image_url"
                                :alt="$product->name"
                                :label="$product->category?->name ?? 'AddSecurity Limited product'"
                                fallback-class="grid h-full w-full place-items-center bg-red-50 px-3 text-center text-xs font-black uppercase tracking-wide text-red-800"
                            />
                        </a>
                        <div class="p-3">
                            <a href="{{ route('website.products.show', $product) }}" class="line-clamp-2 block min-h-10 text-[12px] font-extrabold leading-5 text-[#111111] group-hover:text-red-700 sm:text-[14px]">{{ $product->name }}</a>
                            @if ($product->brand || $product->color)
                                <p class="mt-1 truncate text-[10px] font-semibold text-slate-500 sm:text-[11px]">{{ collect([$product->brand, $product->color])->filter()->join(' · ') }}</p>
                            @endif
                            <p class="mt-2 text-[14px] font-black text-slate-950 sm:mt-3 sm:text-[16px]">{{ $product->marketplace_price > 0 ? 'UGX '.number_format($product->marketplace_price) : 'Price on request' }}</p>
                            <div class="mt-4">
                                @if ($product->marketplace_stock_quantity > 0 && $product->marketplace_price > 0)
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <a href="{{ route('website.products.show', $product) }}" class="inline-flex min-h-9 items-center text-xs font-bold text-red-700 hover:underline">View product details</a>
                                        <a href="{{ route('website.cart.index') }}" class="inline-flex min-h-9 items-center text-xs font-bold text-slate-700 hover:text-red-700">Checkout</a>
                                    </div>
                                @elseif ($product->marketplace_price <= 0)
                                    <a href="{{ route('website.home') }}#contact" class="grid min-h-10 place-items-center rounded-md bg-red-50 px-3 py-2 text-xs font-extrabold text-red-800 hover:bg-red-100">Request a quote</a>
                                @else
                                    <span class="grid min-h-10 place-items-center rounded-md bg-slate-100 px-3 py-2 text-xs font-extrabold text-slate-500">Out of stock</span>
                                @endif
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-2 border border-dashed border-slate-300 bg-white p-8 xl:col-span-4">
                        <p class="font-semibold text-slate-950">No products match this search.</p>
                    </div>
                @endforelse
            </div>

            <div data-live-product-pagination class="mt-8">
                {{ $products->links() }}
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
(() => {
    const form = document.getElementById('product-filter-form');
    const results = document.getElementById('product-results');
    if (!form || !results || !window.fetch) return;
    let timer;
    let controller;
    const load = (url) => {
        controller?.abort();
        controller = new AbortController();
        results.setAttribute('aria-busy', 'true');
        fetch(url, { signal: controller.signal, headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(response => { if (!response.ok) throw new Error('Search failed'); return response.text(); })
            .then(html => {
                const page = new DOMParser().parseFromString(html, 'text/html');
                const next = page.getElementById('product-results');
                if (!next) throw new Error('Search results missing');
                results.innerHTML = next.innerHTML;
                history.replaceState({}, '', url);
            })
            .catch(error => { if (error.name !== 'AbortError') form.submit(); })
            .finally(() => results.setAttribute('aria-busy', 'false'));
    };
    const search = () => {
        clearTimeout(timer);
        timer = setTimeout(() => {
            const url = new URL(form.action);
            new FormData(form).forEach((value, key) => { if (value) url.searchParams.set(key, value); });
            load(url);
        }, 250);
    };
    form.addEventListener('input', search);
    form.addEventListener('change', search);
    form.addEventListener('submit', event => { event.preventDefault(); clearTimeout(timer); search(); });
    results.addEventListener('click', event => {
        const link = event.target.closest('a[href*="page="]');
        if (!link || !results.contains(link)) return;
        event.preventDefault();
        load(link.href);
    });
})();
</script>
@endpush
