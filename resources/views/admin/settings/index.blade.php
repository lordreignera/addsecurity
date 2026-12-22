<x-admin-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-bold uppercase tracking-wide text-red-700">Administration</p>
            <h1 class="mt-1 text-2xl font-extrabold text-[#111111]">Business settings</h1>
            <p class="mt-1 text-sm text-slate-600">Set how wholesale costs become customer prices across the shared catalogue.</p>
        </div>
    </x-slot>

    <div class="px-4 py-6 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-4xl space-y-5">
            @if (session('status'))
                <div class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-800" role="status">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm font-bold text-red-800" role="alert">{{ $errors->first() }}</div>
            @endif

            <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                <div class="max-w-2xl">
                    <h2 class="text-lg font-extrabold text-slate-950">Customer price markup</h2>
                    <p class="mt-2 text-sm leading-6 text-slate-600">This percentage is added to wholesale/supplier cost to calculate the price customers see. Saving applies the new rule to every product and supplier offer with a wholesale cost. Existing prices will be replaced by the calculated price.</p>
                </div>

                <form method="POST" action="{{ route('admin.settings.pricing.update') }}" class="mt-6 max-w-2xl space-y-5">
                    @csrf
                    @method('PUT')
                    <div>
                        <label for="customer_markup_percentage" class="text-sm font-bold text-slate-800">Markup percentage</label>
                        <div class="mt-1 flex max-w-sm items-center gap-3">
                            <input id="customer_markup_percentage" name="customer_markup_percentage" type="number" min="0.01" max="500" step="0.01" value="{{ old('customer_markup_percentage', number_format($markupPercentage, 2, '.', '')) }}" required class="h-11 w-full rounded-md border-slate-300 text-sm focus:border-red-600 focus:ring-red-600">
                            <span class="text-lg font-extrabold text-slate-500">%</span>
                        </div>
                        @error('customer_markup_percentage') <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p> @enderror
                        <p class="mt-2 text-xs text-slate-500">Example: UGX 120,000 wholesale cost at 12% becomes UGX 134,400 customer price.</p>
                    </div>
                    <button type="submit" onclick="return confirm('Apply this markup to all products and supplier offers with a wholesale cost? This replaces their current customer prices.');" class="inline-flex min-h-11 items-center justify-center rounded-md bg-red-700 px-5 py-2.5 text-sm font-extrabold text-white hover:bg-red-800">Save and update all customer prices</button>
                </form>
            </section>

            <section class="rounded-lg border border-blue-200 bg-blue-50 p-5 text-sm leading-6 text-blue-950">
                <h2 class="font-extrabold">Quick product price edits</h2>
                <p class="mt-1">Use the inline wholesale and customer price fields in Products for a one-off change. Display and warehouse quantities stay managed in Inventory, where every stock change is recorded in movement history.</p>
                <a href="{{ route('admin.products.index') }}" class="mt-3 inline-flex font-bold text-blue-800 underline">Open product list</a>
            </section>
            @if ($demoInventoryResetEnabled && auth()->user()->hasRole('super-admin'))
                <section class="rounded-lg border border-amber-200 bg-amber-50 p-5 text-sm leading-6 text-amber-950">
                    <h2 class="font-extrabold">Reset demo prices and quantities together</h2>
                    <p class="mt-1">The protected demo reset applies the current markup and restores the demo warehouse and display quantities in one action. It also replaces demo inventory movement history for seeded catalogue products.</p>
                    <a href="{{ route('admin.inventory.demo-reset') }}" class="mt-3 inline-flex font-bold text-amber-900 underline">Open demo inventory reset</a>
                </section>
            @endif
        </div>
    </div>
</x-admin-layout>
