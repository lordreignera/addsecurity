<x-admin-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <p class="text-sm font-bold uppercase tracking-wide text-red-700">Inventory / Local testing</p>
                <h1 class="mt-1 text-2xl font-extrabold text-[#111111]">Reset demo inventory</h1>
                <p class="mt-1 text-sm text-slate-600">Restore seeded catalogue prices and opening stock for another checkout dry run.</p>
            </div>
            <a href="{{ route('admin.inventory.index') }}" class="inline-flex min-h-10 items-center justify-center rounded-md border border-slate-300 px-4 py-2 text-sm font-bold text-slate-700 hover:bg-slate-50">Back to inventory</a>
        </div>
    </x-slot>

    <div class="px-4 py-6 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-3xl space-y-5">
            @if (! $enabled)
                <div class="rounded-md border border-amber-300 bg-amber-50 p-5 text-sm font-semibold text-amber-950">
                    Enable local demo payments or set <code>ADDSECURITY_ALLOW_DEMO_INVENTORY_RESET_ONLINE=true</code> on a controlled deployment. The online switch is off by default and does not enable demo payments.
                </div>
            @else
                <section class="rounded-md border border-red-200 bg-white shadow-sm">
                    <div class="border-b border-red-100 bg-red-50 px-5 py-4">
                        <h2 class="font-extrabold text-red-950">What will be reset</h2>
                        <p class="mt-1 text-sm leading-6 text-red-900">Products in the seeded catalogue will return to supplier costs, customer prices calculated using the current pricing markup, and 10 units in both warehouse and display. Their inventory batches and movement history will be replaced.</p>
                    </div>
                    <div class="p-5">
                        <h3 class="text-sm font-bold text-slate-900">What stays</h3>
                        <p class="mt-1 text-sm leading-6 text-slate-600">Orders and payment records are retained. Product descriptions, images, names, SKUs, categories, and staff accounts are retained. Products outside the seeded catalogue are untouched.</p>
                        <p class="mt-3 text-sm font-semibold text-amber-900">Use this only for local demo testing. It discards the inventory audit history for seeded products and can make previously paid demo orders appear unrelated to the current stock balance.</p>

                        <form method="POST" action="{{ route('admin.inventory.demo-reset.store') }}" class="mt-5 space-y-4">
                            @csrf
                            @if ($errors->any())
                                <p class="rounded border border-red-200 bg-red-50 p-3 text-sm font-bold text-red-800" role="alert">{{ $errors->first() }}</p>
                            @endif
                            <label class="flex items-start gap-3 rounded-md border border-red-200 bg-red-50 p-4 text-sm font-semibold text-red-950">
                                <input type="checkbox" name="confirm_demo_reset" value="1" required class="mt-0.5 rounded border-red-400 text-red-700 focus:ring-red-600">
                                <span>I understand this replaces inventory history for the seeded demo products.</span>
                            </label>
                            <div class="grid gap-4 sm:grid-cols-2">
                                <label class="block text-sm font-semibold text-slate-800">Type <code>RESET DEMO INVENTORY</code>
                                    <input name="confirmation_phrase" required autocomplete="off" class="mt-1 h-11 w-full rounded-md border-slate-300 text-sm focus:border-red-600 focus:ring-red-600" placeholder="Exact confirmation phrase">
                                </label>
                                <label class="block text-sm font-semibold text-slate-800">Your current password
                                    <input name="current_password" type="password" required autocomplete="current-password" class="mt-1 h-11 w-full rounded-md border-slate-300 text-sm focus:border-red-600 focus:ring-red-600">
                                </label>
                            </div>
                            <button type="submit" onclick="return confirm('Restore seeded demo prices and 10 warehouse plus 10 display units for each priced catalogue product?');" class="inline-flex min-h-11 items-center justify-center rounded-md bg-red-700 px-5 py-2.5 text-sm font-extrabold text-white hover:bg-red-800">Reset demo inventory</button>
                        </form>
                    </div>
                </section>
            @endif
        </div>
    </div>
</x-admin-layout>
