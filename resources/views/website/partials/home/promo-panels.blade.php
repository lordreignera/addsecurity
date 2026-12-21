<section class="mx-auto grid max-w-7xl gap-4 px-4 py-5 sm:px-6 md:grid-cols-3 lg:px-8">
    <a href="{{ route('website.products.index') }}" class="group grid min-h-[150px] grid-cols-[1fr_118px] overflow-hidden rounded-md border border-[#e5e5e5] bg-white shadow-sm transition hover:border-orange-400">
        <div class="p-5">
            <p class="text-[11px] font-black uppercase text-orange-700">Shop now</p>
            <p class="mt-1 text-[20px] font-black leading-7 text-[#111111]">Daily school essentials</p>
            <p class="mt-2 text-sm font-semibold leading-6 text-slate-600">Browse books, stationery, bags and hygiene items.</p>
            <span class="mt-4 inline-flex rounded-md bg-orange-600 px-4 py-2 text-xs font-black text-white group-hover:bg-orange-700">Open shop</span>
        </div>
        <div class="h-full w-full bg-cover bg-center" style="background-image: url('/images/products/school_equipment.jpeg')"></div>
    </a>

    <a href="{{ route('website.upload-list') }}" class="group grid min-h-[150px] grid-cols-[1fr_118px] overflow-hidden rounded-md border border-[#e5e5e5] bg-white shadow-sm transition hover:border-sky-400">
        <div class="p-5">
            <p class="text-[11px] font-black uppercase text-blue-700">List service</p>
            <p class="mt-1 text-[20px] font-black leading-7 text-[#111111]">Upload and let us price</p>
            <p class="mt-2 text-sm font-semibold leading-6 text-slate-600">The convenience fee is shown before review.</p>
            <span class="mt-4 inline-flex rounded-md bg-[#c90018] px-4 py-2 text-xs font-black text-white group-hover:bg-[#111111]">Upload list</span>
        </div>
        <div class="h-full w-full bg-cover bg-center" style="background-image: url('/images/products/shoopinggcart.jpeg')"></div>
    </a>

    <a href="{{ route('website.track-order') }}" class="group grid min-h-[150px] grid-cols-[1fr_118px] overflow-hidden rounded-md border border-[#e5e5e5] bg-white shadow-sm transition hover:border-amber-400">
        <div class="p-5">
            <p class="text-[11px] font-black uppercase text-amber-700">Order tracking</p>
            <p class="mt-1 text-[20px] font-black leading-7 text-[#111111]">Follow payment and delivery</p>
            <p class="mt-2 text-sm font-semibold leading-6 text-slate-600">Keep the order page opened after checkout to follow its progress.</p>
            <span class="mt-4 inline-flex rounded-md bg-[#111111] px-4 py-2 text-xs font-black text-white group-hover:bg-orange-700">Tracking help</span>
        </div>
        <div class="h-full w-full bg-cover bg-center" style="background-image: url('/images/products/all.jpeg')"></div>
    </a>
</section>
