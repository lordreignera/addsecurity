<dl class="mt-5 grid gap-4 text-sm sm:grid-cols-2">
    <div>
        <dt class="font-semibold text-gray-500">Customer</dt>
        <dd class="mt-1 text-gray-950">{{ $invoice->parent_name }}</dd>
    </div>
    <div>
        <dt class="font-semibold text-gray-500">Mobile Money phone</dt>
        <dd class="mt-1 text-gray-950">{{ $invoice->phone }}</dd>
    </div>
    <div>
        <dt class="font-semibold text-gray-500">Email</dt>
        <dd class="mt-1 text-gray-950">{{ $invoice->email ?? '-' }}</dd>
    </div>
    <div>
        <dt class="font-semibold text-gray-500">Delivery type</dt>
        <dd class="mt-1 text-gray-950">{{ $invoice->delivery_preference === 'home' ? 'Home delivery' : ucfirst($invoice->delivery_preference) }}</dd>
    </div>
    <div>
        <dt class="font-semibold text-gray-500">District</dt>
        <dd class="mt-1 text-gray-950">{{ $invoice->district?->name ?? '-' }}</dd>
    </div>
    <div>
        <dt class="font-semibold text-gray-500">Location</dt>
        <dd class="mt-1 text-gray-950">{{ $invoice->delivery_location ?? '-' }}</dd>
    </div>
</dl>

<div class="mt-6 border-t border-gray-100 pt-5">
    <p class="text-sm font-semibold text-gray-500">Notes</p>
    <p class="mt-2 whitespace-pre-line text-sm leading-6 text-gray-700">{{ $invoice->notes ?: 'No extra notes.' }}</p>
</div>
