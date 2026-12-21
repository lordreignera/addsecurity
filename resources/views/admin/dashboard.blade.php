<x-admin-layout title="Security operations">
    <div class="mx-auto max-w-7xl space-y-7 px-4 py-7 sm:px-6 lg:px-8">
        <header><p class="text-xs font-extrabold uppercase tracking-[.18em] text-teal-700">AddSecurity Systems</p><h1 class="mt-2 text-3xl font-black tracking-tight text-slate-950">Security operations</h1><p class="mt-2 text-sm text-slate-600">Review assessment requests and keep customer conversations moving.</p></header>
        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Request summary">
            @foreach ([['New requests', $stats['new'], 'bg-teal-50 text-teal-900'], ['Contacted', $stats['contacted'], 'bg-blue-50 text-blue-900'], ['Assessing', $stats['assessing'], 'bg-amber-50 text-amber-900'], ['Closed', $stats['closed'], 'bg-slate-100 text-slate-800']] as [$label, $value, $tone])
                <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm font-bold text-slate-600">{{ $label }}</p><p class="mt-3 text-3xl font-black {{ $tone }} inline-flex rounded-lg px-3 py-1">{{ number_format($value) }}</p></article>
            @endforeach
        </section>
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4"><div><h2 class="font-extrabold text-slate-950">Recent assessment requests</h2><p class="mt-1 text-sm text-slate-500">New enquiries from homes, businesses and institutions.</p></div><a href="{{ route('admin.security-inquiries.index') }}" class="rounded-lg bg-teal-700 px-4 py-2.5 text-sm font-bold text-white hover:bg-teal-800">Open request inbox</a></div>
            @forelse ($recentInquiries as $inquiry)
                <article class="grid gap-2 border-b border-slate-100 px-5 py-4 last:border-b-0 sm:grid-cols-[1fr_1fr_auto] sm:items-center"><div><p class="font-bold text-slate-900">{{ $inquiry->name }}</p><p class="text-sm text-slate-500">{{ $inquiry->phone }}@if ($inquiry->email) · {{ $inquiry->email }}@endif</p></div><p class="line-clamp-2 text-sm text-slate-600">{{ $inquiry->message }}</p><span class="w-fit rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-700">{{ ucfirst($inquiry->status) }}</span></article>
            @empty
                <p class="px-5 py-10 text-center text-sm text-slate-500">No requests yet. New website enquiries will appear here.</p>
            @endforelse
        </section>
    </div>
</x-admin-layout>
