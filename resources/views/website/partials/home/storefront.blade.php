<div id="home" class="scroll-mt-28 bg-[#f7f7f7] pb-12">
    <div class="mx-auto max-w-[1440px] px-4 pt-4 sm:px-6 lg:px-8">
        <div class="grid gap-3 lg:grid-cols-[195px_minmax(0,1fr)_205px] xl:grid-cols-[220px_minmax(0,1fr)_235px]">
            <aside class="hidden overflow-hidden rounded-xl border border-slate-200 bg-white lg:block" aria-label="Browse categories">
                <h2 class="border-b border-slate-100 px-4 py-3 text-sm font-extrabold">Shop by category</h2>
                <nav class="grid py-1 text-xs font-semibold">
                    @foreach ($categories->take(8) as $category)
                        <a href="{{ route('website.products.index', ['category' => $category->slug]) }}" class="flex min-h-10 items-center justify-between gap-2 px-4 hover:bg-red-50 hover:text-red-700"><span class="truncate">{{ $category->name }}</span><span aria-hidden="true">›</span></a>
                    @endforeach
                    <a href="{{ route('website.products.index') }}" class="flex min-h-10 items-center px-4 font-extrabold text-red-700 hover:bg-red-50">View all products →</a>
                </nav>
            </aside>

            <section class="relative min-w-0 overflow-hidden rounded-xl bg-gradient-to-r from-[#240307] via-red-900 to-[#b40915] text-white" data-hero-carousel aria-label="Featured products and promotions" aria-roledescription="carousel">
                @if ($heroBanners->isNotEmpty() || $heroProducts->isNotEmpty())
                    @foreach ($heroBanners as $banner)
                        <article data-hero-slide class="{{ $loop->first ? '' : 'hidden' }} relative min-h-[250px] sm:min-h-[320px]" aria-roledescription="slide" aria-label="Slide {{ $loop->iteration }} of {{ $heroBanners->count() + $heroProducts->count() }}" aria-hidden="{{ $loop->first ? 'false' : 'true' }}">
                            <picture class="absolute inset-0">
                                @if ($banner->mobile_image_path)<source media="(max-width: 639px)" srcset="{{ $banner->imageUrl(true) }}">@endif
                                <img src="{{ $banner->imageUrl() }}" alt="" class="h-full w-full object-cover" @if($loop->first) fetchpriority="high" @else loading="lazy" @endif>
                            </picture>
                            <div class="absolute inset-0 bg-gradient-to-r from-slate-950/85 via-slate-950/50 to-transparent"></div>
                            <div class="relative flex min-h-[250px] max-w-[70%] flex-col items-start justify-center p-6 pb-12 sm:min-h-[320px] sm:p-9">
                                @if ($banner->eyebrow)<p class="text-[10px] font-black uppercase tracking-[.2em] text-red-200">{{ $banner->eyebrow }}</p>@endif
                                <h2 class="mt-2 text-2xl font-black leading-tight sm:text-4xl">{{ $banner->title }}</h2>
                                @if ($banner->subtitle)<p class="mt-2 line-clamp-3 text-xs leading-5 text-white/90 sm:text-sm">{{ $banner->subtitle }}</p>@endif
                                <a href="{{ $banner->targetUrl() }}" class="mt-5 inline-flex min-h-10 items-center rounded-md bg-white px-4 text-xs font-extrabold text-red-700 hover:bg-red-50 sm:text-sm">{{ $banner->button_label }} <span class="ml-2" aria-hidden="true">→</span></a>
                            </div>
                        </article>
                    @endforeach
                    @foreach ($heroProducts as $product)
                        @php($slideNumber = $heroBanners->count() + $loop->iteration)
                        <article data-hero-slide class="{{ $slideNumber === 1 ? '' : 'hidden' }} relative min-h-[250px] sm:min-h-[320px]" aria-roledescription="slide" aria-label="Slide {{ $slideNumber }} of {{ $heroBanners->count() + $heroProducts->count() }}" aria-hidden="{{ $slideNumber === 1 ? 'false' : 'true' }}">
                            <div class="flex min-h-[250px] items-center gap-2 p-6 pb-12 sm:min-h-[320px] sm:gap-5 sm:p-9">
                                <div class="relative z-10 max-w-[57%]">
                                    <p class="text-[10px] font-black uppercase tracking-[.2em] text-red-200">New arrival</p>
                                    <h2 class="mt-2 line-clamp-3 text-2xl font-black leading-tight sm:text-4xl">{{ $product->name }}</h2>
                                    <p class="mt-3 text-sm font-bold">{{ $product->marketplace_price > 0 ? 'UGX '.number_format($product->marketplace_price) : 'Price on request' }}</p>
                                    <a href="{{ route('website.products.show', $product) }}" class="mt-5 inline-flex min-h-10 items-center rounded-md bg-white px-4 text-xs font-extrabold text-red-700 hover:bg-red-50 sm:text-sm">Shop now <span class="ml-2" aria-hidden="true">&rarr;</span></a>
                                </div>
                                <div class="ml-auto aspect-square w-[42%] overflow-hidden rounded-xl bg-white/95 p-2 shadow-2xl sm:w-[38%]"><x-ui.responsive-image :src="$product->image_url" :alt="$product->name" :label="$product->name" fallback-class="grid h-full w-full place-items-center px-3 text-center text-xs font-bold text-slate-500" /></div>
                            </div>
                        </article>
                    @endforeach
                @else
                    <div class="flex min-h-[250px] flex-col items-start justify-center p-8 sm:min-h-[320px]"><h2 class="text-3xl font-black">Technology for every day.</h2><p class="mt-3 text-sm">Explore electronics, gadgets and security systems.</p><a href="{{ route('website.products.index') }}" class="mt-5 rounded-md bg-white px-4 py-3 text-sm font-bold text-red-700">Browse products</a></div>
                @endif
                <div class="absolute inset-x-0 bottom-3 z-10 flex items-center justify-center gap-2" data-hero-dots aria-label="Choose slide"></div>
                <button type="button" data-hero-prev aria-label="Previous slide" class="absolute left-2 top-1/2 z-10 grid size-8 -translate-y-1/2 place-items-center rounded-full bg-white/85 text-red-800 hover:bg-white">‹</button>
                <button type="button" data-hero-next aria-label="Next slide" class="absolute right-2 top-1/2 z-10 grid size-8 -translate-y-1/2 place-items-center rounded-full bg-white/85 text-red-800 hover:bg-white">›</button>
            </section>

            <aside class="grid gap-3 sm:grid-cols-2 lg:grid-cols-1">
                <div class="flex flex-col rounded-xl border border-slate-200 bg-white p-5">
                    <span class="text-2xl text-red-700" aria-hidden="true">▤</span>
                    <h2 class="mt-2 text-sm font-black">Planning a security project?</h2>
                    <p class="mt-1 text-xs leading-5 text-slate-600">Ask AddSecurity Systems for an assessment and a tailored protection plan.</p>
                    <a href="{{ route('website.home') }}#contact" class="mt-auto pt-4"><span class="block rounded-md bg-red-700 px-3 py-2.5 text-center text-xs font-extrabold text-white hover:bg-red-800">Request a security assessment →</span></a>
                </div>
                <div class="rounded-xl border border-slate-200 bg-white p-5">
                    <span class="text-2xl text-red-700" aria-hidden="true">◉</span>
                    <h2 class="mt-2 text-sm font-black">Expert support</h2>
                    <p class="mt-1 text-xs leading-5 text-slate-600">Get product advice, setup help and after sales support.</p>
                    <a href="{{ route('website.home') }}#contact" class="mt-3 inline-block text-xs font-extrabold text-red-700 hover:underline">Contact our team →</a>
                </div>
            </aside>
        </div>

        <div class="mt-3 grid gap-2 rounded-xl border border-slate-200 bg-white p-3 sm:grid-cols-3 sm:gap-0">
            <div class="flex items-center gap-3 px-3 py-1"><x-ui.icon name="drivers" size="size-7 text-red-700" /><div><p class="text-xs font-extrabold">Delivery across Uganda</p><p class="text-[11px] text-slate-600">Reliable delivery to your location.</p></div></div>
            <div class="flex items-center gap-3 border-slate-200 px-3 py-1 sm:border-x"><x-ui.icon name="lock" size="size-7 text-red-700" /><div><p class="text-xs font-extrabold">Secure checkout</p><p class="text-[11px] text-slate-600">Shop with confidence.</p></div></div>
            <div class="flex items-center gap-3 px-3 py-1"><x-ui.icon name="phone" size="size-7 text-red-700" /><div><p class="text-xs font-extrabold">Product support</p><p class="text-[11px] text-slate-600">Help before and after purchase.</p></div></div>
        </div>

        <section id="products" class="scroll-mt-28 pt-7">
            <div class="mb-4 flex items-center justify-between gap-3"><div><p class="text-xs font-extrabold uppercase tracking-wide text-red-700">Shared AddSecurity Limited marketplace</p><h2 data-live-product-heading class="text-2xl font-black sm:text-3xl">Explore AddTech and security products</h2><p data-live-product-count class="mt-1 text-xs text-slate-600">{{ number_format($activeProductCount) }} products available across both divisions</p></div><a href="{{ route('website.products.index') }}" class="text-xs font-extrabold text-red-700 hover:underline">View all →</a></div>
            <form method="GET" action="{{ route('website.products.index') }}" class="mb-4 flex flex-wrap gap-2" aria-label="Filter all products">
                <label class="sr-only" for="home-sort">Sort products</label><select id="home-sort" name="sort" class="rounded-md border-slate-300 py-2 text-xs"><option value="latest">Sort: Newest</option><option value="price_low">Price: Low to high</option><option value="price_high">Price: High to low</option></select>
                <label class="sr-only" for="home-category">Category</label><select id="home-category" name="category" class="rounded-md border-slate-300 py-2 text-xs"><option value="">All categories</option>@foreach ($categories as $category)<option value="{{ $category->slug }}">{{ $category->name }}</option>@endforeach</select>
                <label class="sr-only" for="home-brand">Brand</label><select id="home-brand" name="brand" class="rounded-md border-slate-300 py-2 text-xs"><option value="">All brands</option>@foreach ($brands as $brand)<option value="{{ $brand }}">{{ $brand }}</option>@endforeach</select>
                <label class="sr-only" for="home-availability">Availability</label><select id="home-availability" name="availability" class="rounded-md border-slate-300 py-2 text-xs"><option value="">All availability</option><option value="in_stock">In stock</option></select>
                <button class="rounded-md bg-slate-900 px-4 text-xs font-bold text-white hover:bg-red-700">Apply</button>
            </form>
            <div data-live-product-default class="grid grid-cols-2 gap-2.5 sm:gap-3 lg:grid-cols-4 2xl:grid-cols-6">
                @forelse ($products as $product) @include('website.partials.home.product-card', ['product' => $product]) @empty <p class="col-span-full rounded-xl border border-slate-200 bg-white p-8 text-sm">Our product catalogue is being prepared.</p> @endforelse
            </div>
            <div data-live-product-grid hidden aria-live="polite" class="grid grid-cols-2 gap-2.5 sm:gap-3 lg:grid-cols-4 2xl:grid-cols-6"></div>
        </section>

        <section id="new-arrivals" data-live-product-hide class="scroll-mt-28 pt-10">
            <div class="mb-4 flex items-center justify-between"><h2 class="text-xl font-black sm:text-2xl">New Arrivals</h2><a href="{{ route('website.products.index', ['sort' => 'latest']) }}" class="text-xs font-extrabold text-red-700 hover:underline">View all →</a></div>
            <div class="grid grid-cols-2 gap-2.5 sm:gap-3 lg:grid-cols-4 2xl:grid-cols-6">@forelse ($newArrivals as $product) @include('website.partials.home.product-card', ['product' => $product]) @empty <p class="col-span-full text-sm text-slate-600">New products will appear here.</p> @endforelse</div>
        </section>

        <section id="featured-products" data-live-product-hide class="scroll-mt-28 pt-10">
            <div class="mb-4 flex items-center justify-between"><h2 class="text-xl font-black sm:text-2xl">Featured Products</h2><a href="{{ route('website.products.index') }}" class="text-xs font-extrabold text-red-700 hover:underline">View all →</a></div>
            <div class="grid grid-cols-2 gap-2.5 sm:gap-3 lg:grid-cols-4 2xl:grid-cols-6">@forelse ($featuredProducts as $product) @include('website.partials.home.product-card', ['product' => $product]) @empty <p class="col-span-full rounded-xl border border-slate-200 bg-white p-5 text-sm text-slate-600">Featured products will appear here soon. <a href="{{ route('website.products.index') }}" class="font-bold text-red-700 hover:underline">Browse all products</a></p> @endforelse</div>
        </section>

        <section id="shop-by-category" data-live-product-hide class="scroll-mt-28 pt-10">
            <h2 class="mb-4 text-xl font-black sm:text-2xl">Shop by Category</h2>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6">
                @foreach ($categories as $category)
                    @php($sample = $category->products->first())
                    <a href="{{ route('website.products.index', ['category' => $category->slug]) }}" class="group overflow-hidden rounded-xl border border-slate-200 bg-white p-3 text-center hover:border-red-300 hover:shadow-md">
                        <div class="mx-auto aspect-square max-w-32 overflow-hidden rounded-lg bg-slate-50">@if($sample)<x-ui.responsive-image :src="$sample->image_url" :alt="$category->name" :label="$category->name" fallback-class="grid h-full w-full place-items-center px-2 text-xs text-slate-500" />@endif</div>
                        <h3 class="mt-2 line-clamp-2 text-xs font-extrabold group-hover:text-red-700 sm:text-sm">{{ $category->name }}</h3><p class="mt-1 text-[11px] text-slate-500">{{ $category->products_count }} products</p>
                    </a>
                @endforeach
            </div>
        </section>

        <section id="special-offers" data-live-product-hide class="scroll-mt-28 pt-10">
            <h2 class="mb-4 text-xl font-black sm:text-2xl">Special Offers</h2>
            @if ($promotionBanners->isNotEmpty())
                <div class="grid gap-3 sm:grid-cols-2">
                    @foreach ($promotionBanners as $banner)
                        <a href="{{ $banner->targetUrl() }}" class="group relative min-h-48 overflow-hidden rounded-xl bg-slate-900 text-white">
                            <picture class="absolute inset-0">@if($banner->mobile_image_path)<source media="(max-width: 639px)" srcset="{{ $banner->imageUrl(true) }}">@endif<img src="{{ $banner->imageUrl() }}" alt="" loading="lazy" class="h-full w-full object-cover"></picture>
                            <div class="absolute inset-0 bg-gradient-to-r from-slate-950/85 to-transparent"></div><div class="relative max-w-[70%] p-5"><p class="text-[10px] font-black uppercase tracking-widest text-red-200">{{ $banner->eyebrow }}</p><h3 class="mt-2 text-xl font-black">{{ $banner->title }}</h3><p class="mt-1 line-clamp-2 text-xs">{{ $banner->subtitle }}</p><span class="mt-4 inline-block rounded-md bg-white px-3 py-2 text-xs font-extrabold text-red-700">{{ $banner->button_label }} →</span></div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="rounded-xl border border-slate-200 bg-white p-5 text-sm text-slate-600">Check back for upcoming promotions. <a href="{{ route('website.products.index') }}" class="font-bold text-red-700 hover:underline">Browse all products</a></div>
            @endif
        </section>
    </div>
</div>

@push('scripts')
<script>
(() => {
    const carousel = document.querySelector('[data-hero-carousel]');
    if (!carousel) return;
    const slides = [...carousel.querySelectorAll('[data-hero-slide]')];
    const dots = carousel.querySelector('[data-hero-dots]');
    const prev = carousel.querySelector('[data-hero-prev]');
    const next = carousel.querySelector('[data-hero-next]');
    if (slides.length < 2) { prev?.remove(); next?.remove(); return; }
    let current = 0, timer, touchStartX = null;
    const show = (index) => {
        current = (index + slides.length) % slides.length;
        slides.forEach((slide, i) => {
            slide.classList.toggle('hidden', i !== current);
            slide.setAttribute('aria-hidden', i === current ? 'false' : 'true');
        });
        [...dots.children].forEach((dot, i) => dot.setAttribute('aria-current', i === current ? 'true' : 'false'));
    };
    const pause = () => clearInterval(timer);
    const play = () => {
        pause();
        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) timer = setInterval(() => show(current + 1), 6000);
    };
    slides.forEach((_, i) => {
        const dot = document.createElement('button');
        dot.type = 'button';
        dot.setAttribute('aria-label', 'Show slide ' + (i + 1));
        dot.className = 'size-2.5 rounded-full bg-white/70 aria-[current=true]:w-6 aria-[current=true]:bg-white';
        dot.addEventListener('click', () => { show(i); pause(); });
        dots.appendChild(dot);
    });
    prev.addEventListener('click', () => { show(current - 1); pause(); });
    next.addEventListener('click', () => { show(current + 1); pause(); });
    carousel.addEventListener('mouseenter', pause);
    carousel.addEventListener('mouseleave', play);
    carousel.addEventListener('focusin', pause);
    carousel.addEventListener('focusout', (event) => { if (!carousel.contains(event.relatedTarget)) play(); });
    carousel.addEventListener('touchstart', (event) => { touchStartX = event.changedTouches[0]?.screenX; pause(); }, { passive: true });
    carousel.addEventListener('touchend', (event) => {
        if (touchStartX === null) return;
        const delta = event.changedTouches[0]?.screenX - touchStartX;
        if (Math.abs(delta) > 40) show(current + (delta < 0 ? 1 : -1));
        touchStartX = null;
    }, { passive: true });
    document.addEventListener('visibilitychange', () => document.hidden ? pause() : play());
    show(0); play();
})();
</script>
@endpush
