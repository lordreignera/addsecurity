<x-admin-layout>
    <x-slot name="title">Dashboard</x-slot>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-extrabold text-[#111111]">AddSecurity Limited operations</h1>
                <p class="mt-1 text-sm text-slate-500">Welcome back, {{ str(auth()->user()->name)->before(' ') }}. Manage AddTech commerce and AddSecurity Systems enquiries from one workspace.</p>
            </div>
            <div class="inline-flex w-fit items-center gap-2 rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-bold text-slate-600">
                <x-ui.icon name="clock" size="size-4" />
                {{ now()->format('D, d M Y') }}
            </div>
        </div>
    </x-slot>

    <div class="px-4 py-6 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-[1500px] space-y-4">
            @if (session('status'))
                <div class="flex items-center gap-3 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-800">
                    <x-ui.icon name="check" size="size-5" />
                    {{ session('status') }}
                </div>
            @endif

            <section class="grid gap-3 lg:grid-cols-2" aria-label="Business divisions">
                <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-black uppercase tracking-[.16em] text-red-700">AddTech</p>
                    <h2 class="mt-2 text-lg font-extrabold text-slate-950">Smart Technology for Everyday Living.</h2>
                    <p class="mt-2 text-sm leading-6 text-slate-600">AddTech electronics shopping uses the shared product catalogue, inventory, storefront, customer orders and delivery tools.</p>
                    @can('products.view')<a href="{{ route('admin.products.index') }}" class="mt-4 inline-flex min-h-10 items-center rounded-lg bg-red-700 px-4 text-sm font-bold text-white hover:bg-red-800">Open product catalogue <span class="ml-2" aria-hidden="true">&rarr;</span></a>@endcan
                </article>
                <article class="rounded-xl border border-slate-800 bg-slate-950 p-5 text-white shadow-sm">
                    <p class="text-xs font-black uppercase tracking-[.16em] text-red-300">AddSecurity Systems</p>
                    <h2 class="mt-2 text-lg font-extrabold">Protecting People, Property and Possibilities.</h2>
                    <p class="mt-2 text-sm leading-6 text-slate-300">Manage security assessment requests for surveillance, access control, perimeter protection, automation, installation and support.</p>
                    @can('admin.dashboard.view')<a href="{{ route('admin.security-inquiries.index') }}" class="mt-4 inline-flex min-h-10 items-center rounded-lg border border-white/30 px-4 text-sm font-bold text-white hover:bg-white/10">Open assessment requests ({{ number_format($inquiryStats['new']) }} new) <span class="ml-2" aria-hidden="true">&rarr;</span></a>@endcan
                </article>
            </section>

            @include('admin.partials.dashboard.security-inquiries')

            @include('admin.partials.dashboard.today-order-flow')

            @include('admin.partials.dashboard.period-summary')

            @include('admin.partials.dashboard.order-queues')

            @include('admin.partials.dashboard.trend-charts')

            @include('admin.partials.dashboard.platform-overview')

            @include('admin.partials.dashboard.recent-orders')
        </div>
    </div>
</x-admin-layout>
