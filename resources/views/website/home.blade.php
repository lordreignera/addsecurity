@extends('website.layout')

@section('title', 'AddSecurity Systems | Protecting People, Property and Possibilities')

@section('content')
    @include('website.partials.home.catalogue')

    <section id="home" class="relative isolate scroll-mt-24 overflow-hidden bg-slate-950 text-white">
        <div class="absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_70%_20%,rgba(201,0,24,.24),transparent_45%),linear-gradient(120deg,#111111,#111111_58%,#111111)]"></div>
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 py-20 sm:px-6 sm:py-28 lg:grid-cols-[1.1fr_.9fr] lg:px-8">
            <div>
                <p class="inline-flex items-center gap-2 rounded-full border border-teal-300/30 bg-teal-300/10 px-3 py-1.5 text-xs font-bold uppercase tracking-[.16em] text-teal-200"><span class="size-2 rounded-full bg-teal-300"></span> Security, intelligently connected</p>
                <h1 class="mt-6 max-w-3xl text-4xl font-black leading-[1.08] tracking-tight sm:text-6xl">Protecting People, Property and <span class="text-teal-300">Possibilities.</span></h1>
                <p class="mt-6 max-w-2xl text-base leading-7 text-slate-300 sm:text-lg">Intelligent security and automation designed around your site. From surveillance and access control to perimeter protection, we help you see more, control access and respond with confidence.</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#contact" class="inline-flex min-h-12 items-center justify-center rounded-lg bg-teal-400 px-6 text-sm font-extrabold text-slate-950 transition hover:bg-teal-300">Request a security assessment <span class="ml-2" aria-hidden="true">→</span></a>
                    <a href="#solutions" class="inline-flex min-h-12 items-center justify-center rounded-lg border border-white/20 px-6 text-sm font-bold text-white hover:bg-white/10">Explore our solutions</a>
                </div>
                <p class="mt-6 text-xs font-semibold text-slate-400">A physical and electronic security division of AddSecurity Limited</p>
            </div>
            <div class="relative mx-auto w-full max-w-xl">
                <div class="absolute -inset-4 rounded-[2rem] border border-teal-300/20"></div>
                <figure class="relative overflow-hidden rounded-2xl border border-white/10 bg-slate-900 shadow-2xl">
                    <img src="{{ asset('images/website/addsecurity-products.png') }}" alt="CCTV cameras, biometric access reader, smart lock, video intercom, gate barrier and alarm equipment" class="aspect-[4/3] w-full object-cover" fetchpriority="high">
                    <figcaption class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-950 via-slate-950/85 to-transparent px-5 pb-5 pt-16 sm:px-7 sm:pb-7"><p class="text-xs font-extrabold uppercase tracking-[.18em] text-teal-300">Integrated protection</p><p class="mt-1 text-xl font-black text-white">One coordinated system, built for your site.</p></figcaption>
                </figure>
            </div>
        </div>
    </section>

    <section id="cart" class="scroll-mt-24 border-y border-slate-200 bg-slate-100 py-12 sm:py-16">
        <div class="mx-auto flex max-w-7xl flex-col gap-5 px-4 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
            <div>
                <p class="text-xs font-black uppercase tracking-[.16em] text-red-700">Your cart</p>
                <h2 class="mt-2 text-2xl font-black text-slate-950">Ready to review your security products?</h2>
                <p class="mt-2 text-sm text-slate-600">You have {{ array_sum((array) session('cart', [])) }} item(s) in your cart. Review availability and delivery details before submitting your order.</p>
            </div>
            <a href="{{ route('website.cart.index') }}" class="inline-flex min-h-12 shrink-0 items-center justify-center rounded-lg bg-red-700 px-6 text-sm font-extrabold text-white hover:bg-red-800">Open cart and checkout <span class="ml-2" aria-hidden="true">&rarr;</span></a>
        </div>
    </section>

    <section class="bg-slate-100 py-12 sm:py-16">
        <div class="mx-auto grid max-w-7xl gap-5 px-4 sm:px-6 md:grid-cols-2 lg:px-8">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"><img src="{{ asset('images/website/addsecurity-home-security.png') }}" alt="Secure home with CCTV camera, automated gate and protected perimeter" class="aspect-[16/8] w-full object-cover" loading="lazy"><div class="p-5 sm:p-6"><p class="text-xs font-extrabold uppercase tracking-[.16em] text-teal-700">For homes</p><h2 class="mt-2 text-xl font-black text-slate-950">Security that fits your home.</h2><p class="mt-2 text-sm leading-6 text-slate-600">Cameras, electric fencing, gates, smart locks, alarms and automation planned around your property.</p></div></article>
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"><img src="{{ asset('images/website/addsecurity-products.png') }}" alt="Security equipment for surveillance, access management and smart building controls" class="aspect-[16/8] w-full object-cover object-right" loading="lazy"><div class="p-5 sm:p-6"><p class="text-xs font-extrabold uppercase tracking-[.16em] text-teal-700">For businesses and institutions</p><h2 class="mt-2 text-xl font-black text-slate-950">Connected protection for busy sites.</h2><p class="mt-2 text-sm leading-6 text-slate-600">Coordinate surveillance, controlled entry, perimeter protection and building systems for better oversight.</p></div></article>
        </div>
    </section>

    <section id="about" class="scroll-mt-24 border-b border-slate-200 bg-white">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-14 sm:px-6 lg:grid-cols-[.8fr_1.2fr] lg:px-8">
            <div><p class="text-xs font-extrabold uppercase tracking-[.18em] text-teal-700">About AddSecurity Systems</p><h2 class="mt-3 text-3xl font-black tracking-tight text-slate-950">Security designed for the way you operate.</h2></div>
            <div class="space-y-4 text-sm leading-7 text-slate-600 sm:text-base">
                <p>AddSecurity Systems is the physical and electronic security solutions division of AddSecurity Limited, specialising in the design, supply, installation and maintenance of intelligent security and automation systems.</p>
                <p>We help homes, businesses and institutions protect their people, property and assets through modern, integrated security technologies. Our solutions combine electronic surveillance, access control, perimeter protection and smart building technologies to create safer, more secure and efficient environments.</p>
                <p>We take a solutions-driven approach: assessing each customer's requirements and recommending systems that provide appropriate levels of protection, convenience and operational control.</p>
            </div>
        </div>
    </section>

    <section id="solutions" class="scroll-mt-24 bg-slate-50 py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl"><p class="text-xs font-extrabold uppercase tracking-[.18em] text-teal-700">Our solutions</p><h2 class="mt-3 text-3xl font-black tracking-tight text-slate-950 sm:text-4xl">The right layers of protection for your space.</h2><p class="mt-4 leading-7 text-slate-600">Choose a focused upgrade or bring your security systems together under one considered plan.</p></div>
            @php($solutions = [
                ['CCTV surveillance systems','Monitor key spaces with modern video surveillance built around your coverage needs.', '01'],
                ['Electric fencing and perimeter security','Strengthen your boundary with deterrence and perimeter detection.', '02'],
                ['Access control systems','Manage who can enter, where they can go and when access is allowed.', '03'],
                ['Biometric identification systems','Use biometric credentials to support accountable, convenient access.', '04'],
                ['Automatic gates and barriers','Control vehicle and pedestrian entry with dependable automation.', '05'],
                ['Video intercom and communication','Identify visitors and communicate before granting entry.', '06'],
                ['Smart locks and intelligent doors','Modernise door security with connected locking and entry options.', '07'],
                ['Smart lighting and home automation','Coordinate lighting and building controls for comfort and awareness.', '08'],
                ['Intruder detection and alarm systems','Detect unusual activity and prompt a timely response.', '09'],
                ['Maintenance and support','Keep installed systems dependable with ongoing service and support.', '10'],
            ])
            <div class="mt-9 grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">
                @foreach ($solutions as [$title,$copy,$icon])
                    <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:border-teal-300 hover:shadow-md"><span class="grid size-10 place-items-center rounded-lg bg-teal-50 text-xl font-black text-teal-700" aria-hidden="true">{{ $icon }}</span><h3 class="mt-4 text-base font-extrabold leading-6 text-slate-950">{{ $title }}</h3><p class="mt-2 text-sm leading-6 text-slate-600">{{ $copy }}</p></article>
                @endforeach
            </div>
        </div>
    </section>

    <section id="commitment" class="scroll-mt-24 bg-slate-950 text-white">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-14 sm:px-6 md:grid-cols-[1fr_1fr] lg:px-8">
            <div><p class="text-xs font-extrabold uppercase tracking-[.18em] text-teal-300">Our commitment</p><h2 class="mt-3 text-3xl font-black">Dependable protection. Greater peace of mind.</h2></div>
            <p class="self-center text-lg leading-8 text-slate-300">To deliver dependable, intelligent and integrated security solutions that give our customers greater control, confidence and peace of mind.</p>
        </div>
    </section>

    <section id="contact" class="scroll-mt-24 bg-white py-16 sm:py-20">
        <div class="mx-auto grid max-w-7xl items-center gap-8 px-4 sm:px-6 md:grid-cols-[1fr_auto] lg:px-8">
            <div><p class="text-xs font-extrabold uppercase tracking-[.18em] text-teal-700">Start a conversation</p><h2 class="mt-3 text-3xl font-black tracking-tight text-slate-950 sm:text-4xl">Let's make your site more secure.</h2><p class="mt-4 max-w-2xl leading-7 text-slate-600">Tell us what you need protected and our team can help you plan the next step.</p></div>
            <form method="POST" action="{{ route('website.security-inquiries.store') }}" class="grid w-full max-w-xl gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-5 sm:grid-cols-2">
                @csrf
                @if ($errors->any())<div role="alert" class="rounded-lg bg-red-50 p-3 text-sm font-semibold text-red-800 sm:col-span-2">Please check the highlighted fields and try again.</div>@endif
                <label class="grid gap-1 text-xs font-bold text-slate-700">Your name<input required name="name" maxlength="120" value="{{ old('name') }}" autocomplete="name" class="rounded-lg border-slate-300 text-sm" /></label>
                <label class="grid gap-1 text-xs font-bold text-slate-700">Phone number<input required name="phone" maxlength="40" value="{{ old('phone') }}" autocomplete="tel" class="rounded-lg border-slate-300 text-sm" /></label>
                <label class="grid gap-1 text-xs font-bold text-slate-700 sm:col-span-2">Email address <span class="font-normal text-slate-500">(optional)</span><input type="email" name="email" maxlength="255" value="{{ old('email') }}" autocomplete="email" class="rounded-lg border-slate-300 text-sm" /></label>
                <label class="grid gap-1 text-xs font-bold text-slate-700 sm:col-span-2">What do you need help securing?<textarea required name="message" rows="4" maxlength="3000" class="rounded-lg border-slate-300 text-sm">{{ old('message') }}</textarea></label>
                <button class="min-h-12 rounded-lg bg-teal-700 px-5 text-sm font-extrabold text-white hover:bg-teal-800 sm:col-span-2">Send assessment request <span aria-hidden="true">-&gt;</span></button>
            </form>
        </div>
        @if (session('status')) <p role="status" class="mx-auto mt-4 max-w-7xl px-4 text-sm font-bold text-teal-800 sm:px-6 lg:px-8">{{ session('status') }}</p> @endif
    </section>
@endsection
