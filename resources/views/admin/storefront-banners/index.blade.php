<x-admin-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div><p class="text-sm font-bold text-red-700">Storefront</p><h1 class="mt-1 text-2xl font-extrabold text-slate-950">Banners and promotions</h1></div>
            @can('banners.manage')<a href="{{ route('admin.storefront-banners.create') }}" class="inline-flex min-h-11 items-center gap-2 rounded-lg bg-red-700 px-4 text-sm font-bold text-white hover:bg-red-800"><x-ui.icon name="plus" size="size-4" /> Add banner</a>@endcan
        </div>
    </x-slot>
    <div class="mx-auto max-w-7xl px-4 py-7 sm:px-6 lg:px-8">
        @if (session('status'))<p role="status" class="mb-5 rounded-lg bg-green-50 p-3 text-sm font-semibold text-green-800">{{ session('status') }}</p>@endif
        <p class="mb-5 text-sm text-slate-600">Hero banners rotate on the homepage. Promotion banners appear under Special Offers. Only enabled banners within their scheduled dates are shown.</p>
        <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-[850px] w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs font-bold uppercase text-slate-500"><tr><th class="px-4 py-3">Banner</th><th class="px-4 py-3">Placement</th><th class="px-4 py-3">Schedule</th><th class="px-4 py-3">Order</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Actions</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($banners as $banner)
                    <tr>
                        <td class="px-4 py-3"><div class="flex items-center gap-3"><img src="{{ $banner->imageUrl() }}" alt="" class="size-16 shrink-0 rounded-md bg-slate-100 object-cover"><div><p class="font-bold text-slate-950">{{ $banner->title }}</p><p class="mt-1 line-clamp-1 text-xs text-slate-500">{{ $banner->eyebrow ?: $banner->subtitle }}</p></div></div></td>
                        <td class="px-4 py-3 capitalize">{{ $banner->placement === 'hero' ? 'Hero carousel' : 'Special offers' }}</td>
                        <td class="px-4 py-3 text-xs text-slate-600">{{ $banner->starts_at?->timezone('Africa/Kampala')->format('d M Y H:i') ?? 'Immediately' }}<br>to {{ $banner->ends_at?->timezone('Africa/Kampala')->format('d M Y H:i') ?? 'No end' }} <span class="text-slate-400">EAT</span></td>
                        <td class="px-4 py-3 font-semibold">{{ $banner->sort_order }}</td>
                        <td class="px-4 py-3"><span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $banner->is_active && (! $banner->starts_at || $banner->starts_at->isPast()) && (! $banner->ends_at || $banner->ends_at->isFuture()) ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-600' }}">{{ ! $banner->is_active ? 'Disabled' : ($banner->starts_at?->isFuture() ? 'Scheduled' : ($banner->ends_at?->isPast() ? 'Ended' : 'Live')) }}</span></td>
                        <td class="px-4 py-3">@can('banners.manage')<div class="flex gap-2"><a href="{{ route('admin.storefront-banners.edit', $banner) }}" class="rounded-md border border-slate-300 px-3 py-2 text-xs font-bold hover:border-red-400">Edit</a><form method="POST" action="{{ route('admin.storefront-banners.destroy', $banner) }}" onsubmit="return confirm('Delete this banner?')">@csrf @method('DELETE')<button class="rounded-md border border-red-200 px-3 py-2 text-xs font-bold text-red-700 hover:bg-red-50">Delete</button></form></div>@endcan</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-5 py-10 text-center text-slate-500">No banners yet. Add a hero banner to start your carousel.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-5">{{ $banners->links() }}</div>
    </div>
</x-admin-layout>
