@php($cartCount = array_sum((array) session('cart', [])))
<header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 shadow-sm backdrop-blur">
    <div class="mx-auto flex min-h-[76px] max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('website.home') }}#home" class="flex min-w-0 items-center gap-3" aria-label="AddSecurity Systems home">
            <x-addsecurity-logo class="h-8 w-auto object-contain sm:h-10 lg:h-12" />
        </a>
        <nav class="hidden items-center gap-4 text-sm font-bold text-slate-700 lg:flex xl:gap-6" aria-label="Primary navigation">
            <a href="{{ route('website.home') }}#home" class="hover:text-teal-700">Home</a>
            <a href="{{ route('website.home') }}#products" class="hover:text-teal-700">Products</a>
            <a href="{{ route('website.home') }}#cart" class="hover:text-teal-700">Cart @if ($cartCount > 0)<span class="ml-1 rounded-full bg-red-700 px-2 py-0.5 text-xs text-white">{{ $cartCount }}</span>@endif</a>
            <a href="{{ route('website.home') }}#about" class="hover:text-teal-700">About</a>
            <a href="{{ route('website.home') }}#solutions" class="hover:text-teal-700">Solutions</a>
            <a href="{{ route('website.home') }}#contact" class="hover:text-teal-700">Contact</a>
        </nav>
        <div class="flex items-center gap-2">
            <a href="{{ route('login') }}" class="hidden rounded-lg px-3 py-2 text-sm font-bold text-slate-700 hover:bg-slate-100 sm:inline-flex">Staff sign in</a>
            <a href="{{ route('website.home') }}#contact" class="inline-flex min-h-10 items-center rounded-lg bg-teal-700 px-3 text-xs font-extrabold text-white hover:bg-teal-800 sm:px-4 sm:text-sm">Talk to our team</a>
            <details class="group relative lg:hidden">
                <summary class="grid size-10 cursor-pointer list-none place-items-center rounded-lg border border-slate-200 text-slate-800 [&::-webkit-details-marker]:hidden" aria-label="Open menu"><span class="text-xl" aria-hidden="true">&#9776;</span></summary>
                <nav class="absolute right-0 top-12 grid w-56 rounded-xl border border-slate-200 bg-white p-2 text-sm font-bold text-slate-700 shadow-xl" aria-label="Mobile navigation">
                    <a href="{{ route('website.home') }}#home" class="rounded-lg px-3 py-3 hover:bg-slate-50">Home</a>
                    <a href="{{ route('website.home') }}#products" class="rounded-lg px-3 py-3 hover:bg-slate-50">Products</a>
                    <a href="{{ route('website.home') }}#cart" class="rounded-lg px-3 py-3 hover:bg-slate-50">Cart @if ($cartCount > 0)({{ $cartCount }})@endif</a>
                    <a href="{{ route('website.home') }}#about" class="rounded-lg px-3 py-3 hover:bg-slate-50">About</a>
                    <a href="{{ route('website.home') }}#solutions" class="rounded-lg px-3 py-3 hover:bg-slate-50">Solutions</a>
                    <a href="{{ route('website.home') }}#contact" class="rounded-lg px-3 py-3 hover:bg-slate-50">Contact</a>
                    <a href="{{ route('login') }}" class="rounded-lg px-3 py-3 hover:bg-slate-50">Staff sign in</a>
                </nav>
            </details>
        </div>
    </div>
</header>
