<footer class="border-t border-slate-800 bg-slate-950 text-slate-300">
    <div class="mx-auto grid max-w-7xl gap-8 px-4 py-10 sm:grid-cols-2 sm:px-6 lg:grid-cols-[1.5fr_1fr_1fr] lg:px-8">
        <div>
            <a href="{{ route('website.home') }}" aria-label="AddSecurity Systems home"><x-addsecurity-logo class="h-12 w-auto object-contain" /></a>
            <p class="mt-4 max-w-md text-sm leading-6 text-slate-400">The physical and electronic security solutions division of AddSecurity Limited. Protecting People, Property and Possibilities.</p>
        </div>
        <div><p class="font-extrabold text-white">Explore</p><nav class="mt-3 grid gap-2 text-sm" aria-label="Footer navigation"><a href="{{ route('website.home') }}#products" class="hover:text-red-300">Products</a><a href="{{ route('website.home') }}#cart" class="hover:text-red-300">Cart and checkout</a><a href="{{ route('website.home') }}#about" class="hover:text-red-300">About AddSecurity Systems</a><a href="{{ route('website.home') }}#solutions" class="hover:text-red-300">Security solutions</a></nav></div>
        <div><p class="font-extrabold text-white">Get started</p><div class="mt-3 grid gap-2 text-sm"><a href="{{ route('website.home') }}#contact" class="hover:text-red-300">Request a security assessment</a><a href="{{ route('login') }}" class="hover:text-red-300">Staff sign in</a></div></div>
    </div>
    <div class="border-t border-white/10"><div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-5 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8"><p>&copy; {{ date('Y') }} AddSecurity Limited. All rights reserved.</p><p>Protecting People, Property and Possibilities.</p></div></div>
</footer>
