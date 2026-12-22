@php($cartCount = array_sum((array) session('cart', [])))
<header class="sticky top-0 z-40 border-b border-slate-200 bg-white shadow-sm">
    <div class="bg-gradient-to-r from-red-800 via-red-700 to-red-800 text-white">
        <div class="mx-auto flex min-h-8 max-w-[1440px] items-center justify-between gap-3 px-4 text-[11px] font-bold sm:px-6 lg:px-8">
            <span class="inline-flex items-center gap-2"><x-ui.icon name="drivers" size="size-4" /> Delivering across Uganda</span>
            <nav class="hidden items-center gap-4 sm:flex" aria-label="Customer service">
                <a href="{{ route('website.track-order') }}" class="inline-flex items-center gap-1 hover:underline"><x-ui.icon name="map-pin" size="size-3.5" /> Track order</a>
                <span aria-hidden="true" class="text-white/50">|</span>
                <a href="{{ route('website.home') }}#contact" class="inline-flex items-center gap-1 hover:underline"><x-ui.icon name="phone" size="size-3.5" /> Help &amp; support</a>
                <span aria-hidden="true" class="text-white/50">|</span>
                <a href="{{ route('login') }}" class="hover:underline">Staff sign in</a>
            </nav>
        </div>
    </div>

    <div class="mx-auto grid max-w-[1440px] grid-cols-[1fr_auto] items-center gap-3 px-4 py-3 sm:px-6 lg:grid-cols-[190px_minmax(0,1fr)_220px] lg:gap-6 lg:px-8">
        <a href="{{ route('website.home') }}" aria-label="AddTech home" class="flex w-fit items-center">
            <img src="{{ asset('images/log.jpeg') }}" alt="AddTech" class="h-10 w-auto max-w-[175px] object-contain sm:h-12">
        </a>
        <form method="GET" action="{{ route('website.products.index') }}" role="search" class="relative order-3 col-span-2 flex min-w-0 rounded-lg border border-slate-300 bg-white shadow-sm focus-within:border-red-600 focus-within:ring-2 focus-within:ring-red-100 lg:order-none lg:col-span-1">
            <label for="site-product-search" class="sr-only">Search products</label>
            <span class="grid w-11 shrink-0 place-items-center text-slate-500"><x-ui.icon name="search" size="size-5" /></span>
            <input id="site-product-search" name="search" type="search" maxlength="100" value="{{ request('search', '') }}" data-suggest-url="{{ route('website.products.suggest') }}" placeholder="Search electronics, security cameras, tablets..." class="min-h-11 min-w-0 flex-1 border-0 px-0 text-sm focus:ring-0" autocomplete="off" aria-controls="site-product-suggestions" aria-expanded="false">
            <button class="min-h-11 shrink-0 bg-red-700 px-4 text-xs font-extrabold text-white hover:bg-red-800 sm:px-6 sm:text-sm">Search</button>
            <div id="site-product-suggestions" class="absolute inset-x-0 top-full z-50 mt-1 hidden max-h-80 overflow-y-auto rounded-lg border border-slate-200 bg-white p-1 text-sm shadow-xl" role="listbox" aria-label="Product suggestions"></div>
        </form>
        <div class="flex items-center justify-end gap-1 sm:gap-3">
            <details class="group relative">
                <summary class="inline-flex min-h-11 cursor-pointer list-none items-center gap-1 rounded-lg px-2 text-sm font-bold text-slate-800 hover:bg-slate-50 [&::-webkit-details-marker]:hidden" aria-label="Account menu">
                    <x-ui.icon name="user" size="size-5" /><span class="hidden sm:inline">Account</span><x-ui.icon name="chevron-down" size="size-3.5" class="hidden sm:block" />
                </summary>
                <div class="absolute right-0 top-full z-50 mt-2 grid w-52 gap-1 rounded-xl border border-slate-200 bg-white p-2 text-sm shadow-xl">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-lg px-3 py-2.5 hover:bg-slate-50">My account</a>
                        <form method="POST" action="{{ route('logout') }}">@csrf<button class="w-full rounded-lg px-3 py-2.5 text-left hover:bg-slate-50">Sign out</button></form>
                    @else
                        <a href="{{ route('login') }}" class="rounded-lg bg-red-700 px-3 py-2.5 text-center font-bold text-white hover:bg-red-800">Sign in</a>
                        <a href="{{ route('customer.register') }}" class="rounded-lg px-3 py-2.5 hover:bg-slate-50">Create account</a>
                    @endauth
                    <a href="{{ route('login') }}" class="rounded-lg px-3 py-2.5 font-semibold text-red-700 hover:bg-red-50">Staff sign in · Admin dashboard</a>
                    <a href="{{ route('website.track-order') }}" class="rounded-lg px-3 py-2.5 hover:bg-slate-50">Track an order</a>
                </div>
            </details>
            <a href="{{ route('website.cart.index') }}" class="relative inline-flex min-h-11 items-center gap-1 rounded-lg px-2 text-sm font-bold text-slate-800 hover:bg-slate-50" aria-label="Cart, {{ $cartCount }} items">
                <x-ui.icon name="cart" size="size-6" /><span class="hidden sm:inline">Cart</span>
                @if ($cartCount > 0)<span class="absolute -right-1 -top-1 grid size-5 place-items-center rounded-full bg-red-700 text-[10px] font-black text-white">{{ $cartCount }}</span>@endif
            </a>
        </div>
    </div>

    <nav class="hidden border-t border-slate-100 sm:block" aria-label="Shop navigation">
        <div class="mx-auto flex max-w-[1440px] items-center gap-6 px-6 py-2 text-xs font-bold text-slate-800 lg:px-8">
            <details class="group relative shrink-0">
                <summary class="inline-flex min-h-8 cursor-pointer list-none items-center gap-2 [&::-webkit-details-marker]:hidden"><x-ui.icon name="menu" size="size-5" /> All categories <x-ui.icon name="chevron-down" size="size-4" /></summary>
                <div class="absolute left-0 top-full z-50 mt-2 w-64 rounded-xl border border-slate-200 bg-white p-2 shadow-xl">
                    <a href="{{ route('website.products.index') }}" class="block rounded-lg px-3 py-2.5 hover:bg-red-50 hover:text-red-700">All products</a>
                    @foreach ($navCategories as $category)
                        <a href="{{ route('website.products.index', ['category' => $category->slug]) }}" class="block rounded-lg px-3 py-2.5 hover:bg-red-50 hover:text-red-700">{{ $category->name }}</a>
                    @endforeach
                </div>
            </details>
            <span class="h-5 border-l border-slate-200" aria-hidden="true"></span>
            <a href="{{ route('website.home') }}#new-arrivals" class="hover:text-red-700">New arrivals</a>
            <a href="{{ route('website.home') }}#featured-products" class="hover:text-red-700">Featured</a>
            <a href="{{ route('website.home') }}#shop-by-category" class="hover:text-red-700">Categories</a>
            <a href="{{ route('website.home') }}#special-offers" class="hover:text-red-700">Special offers</a>
            <a href="{{ route('website.home') }}#solutions" class="hidden hover:text-red-700 lg:inline">Security systems</a>
            <a href="{{ route('website.home') }}#contact" class="hover:text-red-700">Contact us</a>
        </div>
    </nav>
</header>

<nav class="fixed inset-x-0 bottom-0 z-50 grid grid-cols-4 border-t border-slate-200 bg-white/95 pb-[env(safe-area-inset-bottom)] shadow-[0_-5px_24px_rgba(15,23,42,.08)] backdrop-blur sm:hidden" aria-label="Mobile quick navigation">
    <a href="{{ route('website.home') }}" class="grid min-h-14 place-items-center gap-0.5 py-1 text-[10px] font-bold text-slate-700"><x-ui.icon name="home" size="size-5" /> Home</a>
    <a href="{{ route('website.home') }}#shop-by-category" class="grid min-h-14 place-items-center gap-0.5 py-1 text-[10px] font-bold text-slate-700"><x-ui.icon name="menu" size="size-5" /> Categories</a>
    <a href="{{ route('website.cart.index') }}" class="grid min-h-14 place-items-center gap-0.5 py-1 text-[10px] font-bold text-slate-700"><x-ui.icon name="cart" size="size-5" /> Cart @if ($cartCount > 0)<span class="sr-only">, {{ $cartCount }} items</span>@endif</a>
    <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="grid min-h-14 place-items-center gap-0.5 py-1 text-[10px] font-bold text-slate-700"><x-ui.icon name="user" size="size-5" /> Account</a>
</nav>

@push('scripts')
<script>
(() => {
    const input = document.getElementById('site-product-search');
    const panel = document.getElementById('site-product-suggestions');
    if (!input || !panel) return;
    const liveGrid = document.querySelector('[data-live-product-grid]');
    const defaultGrid = document.querySelector('[data-live-product-default]');
    const count = document.querySelector('[data-live-product-count]');
    const heading = document.querySelector('[data-live-product-heading]');
    const pagination = document.querySelector('[data-live-product-pagination]');
    const hiddenSections = [...document.querySelectorAll('[data-live-product-hide]')];
    const originalGrid = liveGrid?.innerHTML ?? '';
    const originalCount = count?.textContent ?? '';
    const originalHeading = heading?.textContent ?? '';
    let timer;
    let controller;
    const close = () => {
        panel.replaceChildren();
        panel.classList.add('hidden');
        input.setAttribute('aria-expanded', 'false');
    };
    const renderCard = (product) => {
        const article = document.createElement('article');
        article.className = 'group relative flex min-w-0 flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm transition hover:border-red-200 hover:shadow-md';

        const details = document.createElement('a');
        details.href = product.url;
        details.className = 'relative block aspect-square overflow-hidden bg-slate-50';
        details.setAttribute('aria-label', `View ${product.name}`);
        if (product.image) {
            const image = document.createElement('img');
            image.src = product.image;
            image.alt = product.name;
            image.loading = 'lazy';
            image.className = 'h-full w-full object-contain';
            details.append(image);
        } else {
            const fallback = document.createElement('span');
            fallback.className = 'grid h-full w-full place-items-center px-3 text-center text-xs font-bold text-slate-500';
            fallback.textContent = product.category;
            details.append(fallback);
        }
        article.append(details);

        const content = document.createElement('div');
        content.className = 'flex flex-1 flex-col p-2.5 sm:p-3';
        const name = document.createElement('a');
        name.href = product.url;
        name.className = 'line-clamp-2 min-h-10 text-xs font-bold leading-5 text-slate-900 group-hover:text-red-700 sm:text-sm';
        name.textContent = product.name;
        const price = document.createElement('p');
        price.className = 'mt-1 text-sm font-black text-red-700 sm:text-base';
        price.textContent = product.price;
        const availability = document.createElement('p');
        availability.className = `mt-1 text-[11px] font-semibold ${product.in_stock ? 'text-green-700' : 'text-slate-500'}`;
        availability.textContent = product.in_stock ? '● In stock' : 'Out of stock';
        content.append(name, price, availability);

        if (product.in_stock) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = product.cart_url;
            form.className = 'absolute right-2 top-2 z-10';
            const token = document.querySelector('meta[name="csrf-token"]')?.content;
            if (token) {
                const csrf = document.createElement('input');
                csrf.type = 'hidden'; csrf.name = '_token'; csrf.value = token;
                form.append(csrf);
            }
            const quantity = document.createElement('input');
            quantity.type = 'hidden'; quantity.name = 'quantity'; quantity.value = '1';
            const add = document.createElement('button');
            add.type = 'submit'; add.title = 'Add to cart'; add.setAttribute('aria-label', `Add ${product.name} to cart`);
            add.className = 'grid size-10 place-items-center rounded-full bg-[#303030] text-2xl font-medium leading-none text-white shadow-md transition hover:scale-105 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2';
            add.textContent = '+';
            form.append(quantity, add);
            article.append(form);
        }

        article.append(content);
        return article;
    };
    const restoreResults = () => {
        if (!liveGrid) return;
        if (defaultGrid) {
            defaultGrid.hidden = false;
            liveGrid.hidden = true;
            liveGrid.replaceChildren();
        } else {
            liveGrid.innerHTML = originalGrid;
        }
        if (count) count.textContent = originalCount;
        if (heading) heading.textContent = originalHeading;
        if (pagination) pagination.hidden = false;
        hiddenSections.forEach((section) => { section.hidden = false; });
    };
    input.addEventListener('input', () => {
        const term = input.value.trim();
        clearTimeout(timer);
        controller?.abort();
        if (!term) {\n            close();\n            const currentUrl = new URL(window.location.href);\n            if (liveGrid && !defaultGrid && currentUrl.searchParams.has('search')) {\n                currentUrl.searchParams.delete('search');\n                window.location.assign(currentUrl.pathname + currentUrl.search + currentUrl.hash);\n                return;\n            }\n            restoreResults();\n            return;\n        }
        timer = setTimeout(async () => {
            controller = new AbortController();
            const url = new URL(input.dataset.suggestUrl, window.location.origin);
            url.searchParams.set('search', term);
            try {
                const response = await fetch(url, { signal: controller.signal, headers: { Accept: 'application/json' } });
                if (!response.ok) throw new Error('Suggestions unavailable');
                const data = await response.json();
                if (input.value.trim() !== term) return;
                panel.replaceChildren();
                data.products.slice(0, 8).forEach((product) => {
                    const link = document.createElement('a');
                    link.href = product.url;
                    link.setAttribute('role', 'option');
                    link.className = 'flex items-center justify-between gap-3 rounded-md px-3 py-2.5 hover:bg-red-50';
                    const name = document.createElement('span');
                    name.className = 'min-w-0 truncate font-semibold text-slate-800';
                    name.textContent = product.name;
                    const price = document.createElement('span');
                    price.className = 'shrink-0 text-xs font-bold text-red-700';
                    price.textContent = product.price;
                    link.append(name, price);
                    panel.append(link);
                });
                if (!data.products.length) {
                    const empty = document.createElement('p');
                    empty.className = 'px-3 py-3 text-xs text-slate-500';
                    empty.textContent = 'No matching products';
                    panel.append(empty);
                }
                panel.classList.remove('hidden');
                input.setAttribute('aria-expanded', 'true');
                if (liveGrid) {
                    liveGrid.replaceChildren(...data.products.map(renderCard));
                    liveGrid.hidden = false;
                    if (defaultGrid) defaultGrid.hidden = true;
                    if (count) count.textContent = `${data.total} product${data.total === 1 ? '' : 's'} matching “${term}”`;
                    if (heading) heading.textContent = 'Search results';
                    if (pagination) pagination.hidden = true;
                    hiddenSections.forEach((section) => { section.hidden = true; });
                }
            } catch (error) {
                if (error.name !== 'AbortError') close();
            }
        }, 100);
    });
    input.addEventListener('keydown', (event) => { if (event.key === 'Escape') close(); });
    document.addEventListener('click', (event) => { if (!event.target.closest('#site-product-search') && !panel.contains(event.target)) close(); });
    input.addEventListener('search', () => input.dispatchEvent(new Event('input')));
    if (input.value.trim()) input.dispatchEvent(new Event('input'));
})();
</script>
@endpush
