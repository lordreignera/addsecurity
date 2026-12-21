<section class="space-y-3" aria-labelledby="security-inquiries-title">
    <div class="flex flex-wrap items-end justify-between gap-2 px-1">
        <div>
            <h2 id="security-inquiries-title" class="text-base font-extrabold text-[#111111]">Security assessment requests</h2>
            <p class="mt-0.5 text-xs text-slate-500">Enquiries from homes, businesses and institutions.</p>
        </div>
        <a href="{{ route('admin.security-inquiries.index') }}" class="text-sm font-bold text-red-700 hover:text-red-800">Open request inbox</a>
    </div>
    <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4" aria-label="Request summary">
        @foreach ([['New requests', $inquiryStats['new']], ['Contacted', $inquiryStats['contacted']], ['Assessing', $inquiryStats['assessing']], ['Closed', $inquiryStats['closed']]] as [$label, $value])
            <article class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-wide text-slate-500">{{ $label }}</p>
                <p class="mt-2 text-2xl font-extrabold tabular-nums text-[#111111]">{{ number_format($value) }}</p>
            </article>
        @endforeach
    </div>
    <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
        <h3 class="border-b border-slate-100 px-4 py-3 text-sm font-extrabold text-[#111111]">Recent assessment requests</h3>
        @forelse ($recentInquiries as $inquiry)
            <article class="grid gap-2 border-b border-slate-100 px-4 py-3 last:border-b-0 sm:grid-cols-[1fr_1fr_auto] sm:items-center">
                <div>
                    <p class="font-bold text-slate-900">{{ $inquiry->name }}</p>
                    <p class="text-sm text-slate-500">{{ $inquiry->phone }}@if ($inquiry->email) &middot; {{ $inquiry->email }}@endif</p>
                </div>
                <p class="line-clamp-2 text-sm text-slate-600">{{ $inquiry->message }}</p>
                <span class="w-fit rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-700">{{ ucfirst($inquiry->status) }}</span>
            </article>
        @empty
            <p class="px-4 py-8 text-sm text-slate-500">No requests yet. New website enquiries will appear here.</p>
        @endforelse
    </div>
</section>
