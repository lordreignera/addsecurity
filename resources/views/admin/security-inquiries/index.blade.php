<x-admin-layout title="Security assessment requests">
    <div class="mx-auto max-w-7xl space-y-5 px-4 py-6 sm:px-6 lg:px-8">
        <div><p class="text-xs font-bold uppercase tracking-wider text-teal-700">AddSecurity Systems</p><h1 class="mt-1 text-2xl font-extrabold text-slate-950">Security assessment requests</h1><p class="mt-1 text-sm text-slate-600">Customer enquiries submitted through the public website.</p></div>
        @if (session('status'))<p role="status" class="rounded-lg border border-teal-200 bg-teal-50 px-4 py-3 text-sm font-semibold text-teal-900">{{ session('status') }}</p>@endif
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            @forelse ($inquiries as $inquiry)
                <article class="grid gap-2 border-b border-slate-100 p-5 last:border-b-0 md:grid-cols-[1fr_1fr_2fr_auto] md:items-start">
                    <div><p class="font-bold text-slate-950">{{ $inquiry->name }}</p><p class="text-sm text-slate-600">{{ $inquiry->phone }}</p>@if ($inquiry->email)<a class="text-sm text-teal-800 underline" href="mailto:{{ $inquiry->email }}">{{ $inquiry->email }}</a>@endif</div>
                    <form method="POST" action="{{ route('admin.security-inquiries.update', $inquiry) }}" class="flex items-center gap-2">@csrf @method('PATCH')<label class="sr-only" for="inquiry-status-{{ $inquiry->id }}">Request status</label><select id="inquiry-status-{{ $inquiry->id }}" name="status" class="rounded-md border-slate-300 text-xs font-bold">@foreach (['new' => 'New', 'contacted' => 'Contacted', 'assessing' => 'Assessing', 'closed' => 'Closed'] as $value => $label)<option value="{{ $value }}" @selected($inquiry->status === $value)>{{ $label }}</option>@endforeach</select><button class="rounded-md bg-teal-700 px-3 py-2 text-xs font-bold text-white hover:bg-teal-800">Save</button></form>
                    <p class="whitespace-pre-line text-sm leading-6 text-slate-700">{{ $inquiry->message }}</p>
                    <time class="text-xs text-slate-500" datetime="{{ $inquiry->created_at->toIso8601String() }}">{{ $inquiry->created_at->format('d M Y, H:i') }}</time>
                </article>
            @empty
                <p class="p-8 text-sm text-slate-500">No security assessment requests yet.</p>
            @endforelse
            @if ($inquiries->hasPages())<div class="border-t border-slate-100 p-4">{{ $inquiries->links() }}</div>@endif
        </div>
    </div>
</x-admin-layout>
