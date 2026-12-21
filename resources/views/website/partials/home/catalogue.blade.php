<section id="products" class="scroll-mt-24 border-b border-slate-200 bg-white py-14 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
            <div class="max-w-2xl">
                <p class="text-xs font-black uppercase tracking-[.18em] text-red-700">AddSecurity Systems catalogue</p>
                <h2 class="mt-2 text-3xl font-black tracking-tight text-slate-950 sm:text-4xl">Security products for your home or site.</h2>
                <p class="mt-3 leading-7 text-slate-600">Browse our current range of surveillance, access control, perimeter security and smart building products. Ask us for pricing or availability where a product is not ready for online checkout.</p>
            </div>
            <label class="block w-full md:max-w-sm">
                <span class="sr-only">Search security products</span>
                <input type="search" data-catalog-search placeholder="Search products and categories…" class="min-h-12 w-full rounded-lg border-slate-300 text-sm focus:border-red-600 focus:ring-red-600">
            </label>
        </div>

        <div class="no-scrollbar mt-6 flex gap-2 overflow-x-auto pb-2" aria-label="Filter products by category">
            <button type="button" data-catalog-filter="all" aria-pressed="true" class="shrink-0 rounded-full border border-red-700 bg-red-700 px-4 py-2 text-xs font-extrabold text-white">All products ({{ $products->count() }})</button>
            @foreach ($categories as $category)
                <button type="button" data-catalog-filter="{{ $category->slug }}" aria-pressed="false" class="shrink-0 rounded-full border border-slate-300 bg-white px-4 py-2 text-xs font-bold text-slate-700 transition hover:border-red-600 hover:text-red-700">{{ $category->name }} ({{ $category->products_count }})</button>
            @endforeach
        </div>

        <div class="mt-5 grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5" data-catalog-grid>
            @forelse ($products as $product)
                @php
                    $categorySlug = $product->category?->slug ?? 'other';
                    $searchText = strtolower($product->name.' '.$product->description.' '.$product->category?->name);
                    $hasPrice = $product->marketplace_price > 0;
                    $canOrder = $product->marketplace_stock_quantity > 0 && $hasPrice;
                @endphp
                <article data-product-card data-category="{{ $categorySlug }}" data-search="{{ $searchText }}" class="group flex min-w-0 flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:border-red-200 hover:shadow-md">
                    <a href="{{ route('website.products.show', $product) }}" class="relative block aspect-square overflow-hidden bg-slate-50" aria-label="View {{ $product->name }}">
                        <span class="absolute left-2 top-2 z-10 rounded-md bg-white/95 px-2 py-1 text-[10px] font-extrabold uppercase text-red-700 shadow-sm">{{ $product->category?->name ?? 'Security product' }}</span>
                        <x-ui.responsive-image :src="$product->image_url" :alt="$product->name" :label="$product->category?->name ?? 'AddSecurity Systems'" fallback-class="grid h-full w-full place-items-center px-4 text-center text-xs font-black uppercase tracking-wide text-slate-500" />
                    </a>
                    <div class="flex flex-1 flex-col p-3 sm:p-4">
                        <a href="{{ route('website.products.show', $product) }}" class="line-clamp-2 min-h-10 text-sm font-extrabold leading-5 text-slate-950 group-hover:text-red-700">{{ $product->name }}</a>
                        <p class="mt-2 line-clamp-2 min-h-10 text-xs leading-5 text-slate-500">{{ $product->description ?: 'Contact our team for product details and recommendations.' }}</p>
                        <p class="mt-3 text-sm font-black text-slate-950">{{ $hasPrice ? 'UGX '.number_format($product->marketplace_price) : 'Price on request' }}</p>
                        @if ($canOrder)
                            <form method="POST" action="{{ route('website.cart.store', $product) }}" class="mt-3 grid grid-cols-[72px_1fr] gap-2">
                                @csrf
                                <label class="sr-only" for="home-product-quantity-{{ $product->id }}">Quantity</label>
                                <input id="home-product-quantity-{{ $product->id }}" name="quantity" type="number" min="1" max="{{ $product->marketplace_stock_quantity }}" value="1" class="h-10 rounded-md border-slate-300 px-2 text-center text-sm font-bold focus:border-red-600 focus:ring-red-600">
                                <button class="min-h-10 rounded-md bg-red-700 px-2 text-xs font-extrabold text-white hover:bg-red-800">Add to cart</button>
                            </form>
                        @else
                            <a href="{{ route('website.home') }}#contact" class="mt-3 inline-flex min-h-10 items-center justify-center rounded-md {{ $hasPrice ? 'border border-red-200 bg-red-50 text-red-800 hover:bg-red-100' : 'bg-red-700 text-white hover:bg-red-800' }} px-3 text-xs font-extrabold">{{ $hasPrice ? 'Ask about availability' : 'Request a quote' }}</a>
                        @endif
                    </div>
                </article>
            @empty
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-8 text-center sm:col-span-2 md:col-span-3 lg:col-span-4 xl:col-span-5">
                    <h3 class="font-extrabold text-slate-950">Our product catalogue is being prepared.</h3>
                    <p class="mt-2 text-sm text-slate-600">Contact our team and we will help you find the right security solution.</p>
                    <a href="#contact" class="mt-4 inline-flex min-h-10 items-center rounded-md bg-red-700 px-4 text-sm font-bold text-white">Contact AddSecurity Systems</a>
                </div>
            @endforelse
        </div>
        <p data-catalog-empty class="mt-8 hidden rounded-xl border border-slate-200 bg-slate-50 p-6 text-center text-sm font-semibold text-slate-600">No products match this search. Try another name or category.</p>
    </div>
</section>

@push('scripts')
    <script>
        (() => {
            const grid = document.querySelector('[data-catalog-grid]');
            if (!grid) return;

            const cards = [...grid.querySelectorAll('[data-product-card]')];
            const filters = [...document.querySelectorAll('[data-catalog-filter]')];
            const search = document.querySelector('[data-catalog-search]');
            const empty = document.querySelector('[data-catalog-empty]');
            let selectedCategory = 'all';

            const update = () => {
                const term = (search?.value || '').trim().toLowerCase();
                let visible = 0;
                cards.forEach((card) => {
                    const matches = (selectedCategory === 'all' || card.dataset.category === selectedCategory)
                        && (!term || card.dataset.search.includes(term));
                    card.hidden = !matches;
                    visible += matches ? 1 : 0;
                });
                if (empty) empty.hidden = visible > 0;
            };

            filters.forEach((button) => button.addEventListener('click', () => {
                selectedCategory = button.dataset.catalogFilter || 'all';
                filters.forEach((item) => {
                    const selected = item === button;
                    item.setAttribute('aria-pressed', selected ? 'true' : 'false');
                    item.classList.toggle('border-red-700', selected);
                    item.classList.toggle('bg-red-700', selected);
                    item.classList.toggle('text-white', selected);
                    item.classList.toggle('border-slate-300', !selected);
                    item.classList.toggle('bg-white', !selected);
                    item.classList.toggle('text-slate-700', !selected);
                });
                update();
            }));

            search?.addEventListener('input', update);
        })();
    </script>
@endpush
