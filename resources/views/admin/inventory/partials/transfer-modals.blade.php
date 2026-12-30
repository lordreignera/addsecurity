@foreach ($products as $product)
    @if ($product->transferable_warehouse_quantity > 0)
        <x-admin-modal name="transfer-product-{{ $product->id }}" title="Move stock to website/display" description="Each transfer subtracts from warehouse and adds the same quantity to display. Total received stays unchanged. Hidden listings remain hidden until activated under Products.">
            <form method="POST" action="{{ route('admin.inventory.transfer', $product) }}" class="grid gap-4 sm:grid-cols-2">
                @csrf
                <input type="hidden" name="_modal" value="transfer-product-{{ $product->id }}">
                <div>
                    <label class="text-sm font-bold text-slate-700" for="transfer-date-{{ $product->id }}">Transfer date</label>
                    <input id="transfer-date-{{ $product->id }}" name="occurred_at" type="date" value="{{ old('_modal') === 'transfer-product-'.$product->id ? old('occurred_at') : now()->toDateString() }}" required class="mt-1 w-full rounded border-slate-300 text-sm focus:border-red-600 focus:ring-red-600">
                </div>
                <div>
                    <label class="text-sm font-bold text-slate-700" for="transfer-quantity-{{ $product->id }}">Quantity to move</label>
                    <input id="transfer-quantity-{{ $product->id }}" name="quantity" type="number" min="1" max="{{ $product->transferable_warehouse_quantity }}" value="{{ old('_modal') === 'transfer-product-'.$product->id ? old('quantity') : min(1, $product->transferable_warehouse_quantity) }}" required class="mt-1 w-full rounded border-slate-300 text-sm focus:border-red-600 focus:ring-red-600">
                </div>
                <div class="grid gap-2 text-sm">
                    <p class="rounded border border-slate-200 bg-slate-50 px-3 py-2 font-bold text-slate-700">Warehouse: <span class="text-slate-950">{{ number_format($product->warehouse_stock_quantity) }}</span></p>
                    <p class="rounded border border-slate-200 bg-slate-50 px-3 py-2 font-bold text-slate-700">Costed and transferable: <span class="text-slate-950">{{ number_format($product->transferable_warehouse_quantity) }}</span></p>
                    <p class="rounded border border-slate-200 bg-slate-50 px-3 py-2 font-bold text-slate-700">Display: <span class="text-slate-950">{{ number_format($product->stock_quantity) }}</span></p>
                </div>
                <div class="sm:col-span-2">
                    <label class="text-sm font-bold text-slate-700" for="transfer-notes-{{ $product->id }}">Notes</label>
                    <textarea id="transfer-notes-{{ $product->id }}" name="notes" rows="3" class="mt-1 w-full rounded border-slate-300 text-sm focus:border-red-600 focus:ring-red-600">{{ old('_modal') === 'transfer-product-'.$product->id ? old('notes') : '' }}</textarea>
                </div>
                <div class="flex flex-wrap gap-3 sm:col-span-2">
                    <button class="rounded bg-[#111111] px-5 py-2.5 text-sm font-bold text-white hover:bg-red-700">Move stock</button>
                    <button type="button" class="rounded border border-slate-300 px-5 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50" @click="$dispatch('close-admin-modal')">Cancel</button>
                </div>
            </form>
        </x-admin-modal>
    @endif
@endforeach
