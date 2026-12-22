<footer class="border-t border-slate-800 bg-slate-950 text-slate-300">
    <div class="mx-auto grid max-w-7xl gap-8 px-4 py-10 sm:grid-cols-2 sm:px-6 lg:grid-cols-[1.5fr_1fr_1fr] lg:px-8">
        <div>
            <a href="{{ route('website.home') }}" aria-label="AddTech home"><img src="{{ asset('images/log.jpeg') }}" alt="AddTech" class="h-12 w-auto max-w-48 rounded bg-white object-contain px-2"></a>
            <p class="mt-4 max-w-md text-sm leading-6 text-slate-400">Electronics, gadgets and security systems delivered across Uganda. AddSecurity Systems provides installation, maintenance and support.</p>
        </div>
        <div><p class="font-extrabold text-white">Explore</p><nav class="mt-3 grid gap-2 text-sm" aria-label="Footer navigation"><a href="{{ route('website.products.index') }}" class="hover:text-red-300">All products</a><a href="{{ route('website.home') }}#shop-by-category" class="hover:text-red-300">Categories</a><a href="{{ route('website.cart.index') }}" class="hover:text-red-300">Cart and checkout</a><a href="{{ route('website.home') }}#about" class="hover:text-red-300">About us</a></nav></div>
        <div><p class="font-extrabold text-white">Help</p><div class="mt-3 grid gap-2 text-sm"><a href="{{ route('website.track-order') }}" class="hover:text-red-300">Track order</a><a href="{{ route('website.home') }}#contact" class="hover:text-red-300">Quotation and support</a><a href="https://wa.me/256780735606" target="_blank" rel="noopener noreferrer" class="hover:text-red-300">WhatsApp: +256 780 735606</a><a href="{{ route('login') }}" class="hover:text-red-300">Sign in</a></div></div>
    </div>
    <div class="border-t border-white/10"><div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-5 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8"><p>&copy; {{ date('Y') }} AddSecurity Limited. All rights reserved.</p><p>Protecting People, Property and Possibilities.</p></div></div>
</footer>
