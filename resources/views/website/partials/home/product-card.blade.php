@php
    $hasPrice = $product->marketplace_price > 0;
    $canOrder = $hasPrice && $product->marketplace_stock_quantity > 0;
@endphp
<article class="group relative flex min-w-0 flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm transition hover:border-red-200 hover:shadow-md">
    @if ($canOrder)
        <form method="POST" action="{{ route('website.cart.store', $product) }}" class="absolute right-2 top-2 z-10">
            @csrf
            <input type="hidden" name="quantity" value="1">
            <button type="submit" aria-label="Add {{ $product->name }} to cart" title="Add to cart" class="grid size-10 place-items-center rounded-full bg-[#303030] text-2xl font-medium leading-none text-white shadow-md transition hover:scale-105 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2">+</button>
        </form>
    @endif
    <a href="{{ route('website.products.show', $product) }}" class="relative block aspect-square overflow-hidden bg-slate-50" aria-label="View {{ $product->name }}">
        <x-ui.responsive-image :src="$product->image_url" :alt="$product->name" :label="$product->category?->name ?? 'AddSecurity Limited product'" fallback-class="grid h-full w-full place-items-center px-3 text-center text-xs font-bold text-slate-500" />
        @if ($product->is_featured)<span class="absolute left-2 top-2 rounded bg-red-700 px-2 py-1 text-[10px] font-extrabold text-white">Featured</span>@endif
    </a>
    <div class="flex flex-1 flex-col p-2.5 sm:p-3">
        <a href="{{ route('website.products.show', $product) }}" class="line-clamp-2 min-h-10 text-xs font-bold leading-5 text-slate-900 group-hover:text-red-700 sm:text-sm">{{ $product->name }}</a>
        <p class="mt-1 text-sm font-black text-red-700 sm:text-base">{{ $hasPrice ? 'UGX '.number_format($product->marketplace_price) : 'Price on request' }}</p>
        <p class="mt-1 text-[11px] font-semibold {{ $canOrder ? 'text-green-700' : 'text-slate-500' }}">{{ $canOrder ? '● In stock' : ($hasPrice ? 'Out of stock' : 'Quotation available') }}</p>
        @if (! $canOrder)
            <a href="{{ route('website.home') }}#contact" class="mt-auto flex min-h-9 items-center justify-center rounded-md border border-red-200 bg-red-50 px-2 pt-2 text-center text-[11px] font-extrabold text-red-800 hover:bg-red-100 sm:text-xs">Request a quotation</a>
        @endif
    </div>
</article>
