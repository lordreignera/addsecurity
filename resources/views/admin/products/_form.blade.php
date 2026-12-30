@csrf
@php($prefix = $idPrefix ?? 'product')

<div class="grid gap-5 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <label class="text-sm font-medium text-gray-700" for="{{ $prefix }}-name">Product name</label>
        <input id="{{ $prefix }}-name" name="name" value="{{ old('name', $product->name) }}" required class="mt-1 w-full rounded border-gray-300 text-sm focus:border-red-600 focus:ring-red-600">
        @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="text-sm font-medium text-gray-700" for="{{ $prefix }}-sku">Product code</label>
        <input id="{{ $prefix }}-sku" value="{{ $product->exists ? $product->sku : 'Generated after save' }}" disabled class="mt-1 w-full rounded border-gray-300 bg-gray-50 text-sm font-semibold text-gray-600">
        <p class="mt-1 text-xs text-gray-500">Auto-generated as AddSecurity Limited code, year/month and sequence.</p>
    </div>

    <div>
        <label class="text-sm font-medium text-gray-700" for="{{ $prefix }}-category">Category</label>
        <select id="{{ $prefix }}-category" name="product_category_id" class="mt-1 w-full rounded border-gray-300 text-sm focus:border-red-600 focus:ring-red-600">
            <option value="">Uncategorised</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('product_category_id', $product->product_category_id) === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @error('product_category_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="text-sm font-medium text-gray-700" for="{{ $prefix }}-cost-price">Wholesale / supplier cost (UGX)</label>
        <input id="{{ $prefix }}-cost-price" name="cost_price" type="text" inputmode="decimal" data-money-input value="{{ old('cost_price', $product->cost_price ?? 0) }}" required class="mt-1 w-full rounded border-gray-300 text-sm focus:border-red-600 focus:ring-red-600">
        @error('cost_price') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="text-sm font-medium text-gray-700" for="{{ $prefix }}-price">Customer selling price (UGX)</label>
        <p class="mt-1 text-xs text-gray-500">Suggested from wholesale cost using the current {{ rtrim(rtrim(number_format($markupPercentage ?? 12, 2, '.', ''), '0'), '.') }}% markup. You can edit this customer-facing price.</p>
        <input id="{{ $prefix }}-price" name="price" type="text" inputmode="decimal" data-money-input value="{{ old('price', $product->price > 0 ? $product->price : (int) round((float) $product->cost_price * (1 + (($markupPercentage ?? 12) / 100)))) }}" required class="mt-1 w-full rounded border-gray-300 text-sm focus:border-red-600 focus:ring-red-600">
        @error('price') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="text-sm font-medium text-gray-700" for="{{ $prefix }}-reorder-level">Reorder level</label>
        <input id="{{ $prefix }}-reorder-level" name="reorder_level" type="number" min="0" step="1" value="{{ old('reorder_level', $product->reorder_level ?? 0) }}" required class="mt-1 w-full rounded border-gray-300 text-sm focus:border-red-600 focus:ring-red-600">
        @error('reorder_level') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="text-sm font-medium text-gray-700" for="{{ $prefix }}-brand">Brand</label>
        <input id="{{ $prefix }}-brand" name="brand" value="{{ old('brand', $product->brand) }}" placeholder="e.g. Bic, Oxford, Bata" class="mt-1 w-full rounded border-gray-300 text-sm focus:border-red-600 focus:ring-red-600">
        @error('brand') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="text-sm font-medium text-gray-700" for="{{ $prefix }}-color">Colour</label>
        <input id="{{ $prefix }}-color" name="color" value="{{ old('color', $product->color) }}" placeholder="e.g. Blue, black, assorted" class="mt-1 w-full rounded border-gray-300 text-sm focus:border-red-600 focus:ring-red-600">
        @error('color') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="text-sm font-medium text-gray-700" for="{{ $prefix }}-unit">Unit</label>
        <input id="{{ $prefix }}-unit" name="unit" value="{{ old('unit', $product->unit) }}" placeholder="Piece, pack, pair" class="mt-1 w-full rounded border-gray-300 text-sm focus:border-red-600 focus:ring-red-600">
        @error('unit') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    @if (! $product->exists)
        <div class="sm:col-span-2 rounded-md border border-red-100 bg-red-50 p-4">
            <h3 class="text-sm font-extrabold text-[#111111]">Opening stock allocation</h3>
            <p class="mt-1 text-xs font-semibold text-slate-600">These are two separate starting quantities, added together. For 10 units in total with 5 ready to sell, enter 5 in warehouse and 5 on display. Entering 10 and 5 records 15 units received.</p>
            <div class="mt-4 grid gap-4 sm:grid-cols-3">
                <div>
                    <label class="text-sm font-medium text-gray-700" for="{{ $prefix }}-opening-date">Opening stock date</label>
                    <input id="{{ $prefix }}-opening-date" name="opening_stock_date" type="date" value="{{ old('opening_stock_date', now()->toDateString()) }}" class="mt-1 w-full rounded border-gray-300 text-sm focus:border-red-600 focus:ring-red-600">
                    @error('opening_stock_date') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700" for="{{ $prefix }}-opening-warehouse">Units starting in warehouse</label>
                    <input id="{{ $prefix }}-opening-warehouse" name="opening_warehouse_quantity" type="number" min="0" step="1" value="{{ old('opening_warehouse_quantity', 0) }}" class="mt-1 w-full rounded border-gray-300 text-sm focus:border-red-600 focus:ring-red-600">
                    @error('opening_warehouse_quantity') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700" for="{{ $prefix }}-opening-display">Units starting on display</label>
                    <input id="{{ $prefix }}-opening-display" name="opening_display_quantity" type="number" min="0" step="1" value="{{ old('opening_display_quantity', 0) }}" class="mt-1 w-full rounded border-gray-300 text-sm focus:border-red-600 focus:ring-red-600">
                    @error('opening_display_quantity') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>
            <p class="mt-3 text-sm font-bold text-slate-800" aria-live="polite">Total units received: <output id="{{ $prefix }}-opening-total">{{ (int) old('opening_warehouse_quantity', 0) + (int) old('opening_display_quantity', 0) }}</output></p>
        </div>
    @else
        <div class="sm:col-span-2 rounded-md border border-blue-100 bg-blue-50 p-4">
            <h3 class="text-sm font-extrabold text-[#111111]">Current stock balance</h3>
            <div class="mt-3 grid gap-3 text-sm sm:grid-cols-3">
                <p class="rounded border border-blue-100 bg-white px-3 py-2 font-bold text-slate-700">Display: <span class="text-slate-950">{{ number_format($product->stock_quantity) }}</span></p>
                <p class="rounded border border-blue-100 bg-white px-3 py-2 font-bold text-slate-700">Warehouse: <span class="text-slate-950">{{ number_format($product->warehouse_stock_quantity) }}</span></p>
                <a href="{{ route('admin.inventory.index', ['q' => $product->sku]) }}" class="grid rounded bg-[#111111] px-3 py-2 text-center text-sm font-bold text-white hover:bg-[#a30013]">Manage in Inventory</a>
            </div>
        </div>
    @endif

    <div class="sm:col-span-2">
        <label class="text-sm font-medium text-gray-700" for="{{ $prefix }}-image">Product image</label>
        @if ($product->image_url)
            <div class="mt-2 flex items-center gap-4 rounded border border-gray-200 bg-gray-50 p-3">
                <div class="size-20 shrink-0 overflow-hidden rounded bg-white">
                    <x-ui.responsive-image
                        :src="$product->image_url"
                        :alt="$product->name"
                        :label="$product->category?->name ?? 'Image'"
                        image-class="h-full w-full object-contain p-1"
                        fallback-class="grid h-full w-full place-items-center px-2 text-center text-[10px] font-black uppercase leading-4 text-slate-400"
                    />
                </div>
                <p class="text-xs leading-5 text-gray-500">Upload a new image only when you want to replace the current one.</p>
            </div>
        @endif
        <input id="{{ $prefix }}-image" name="image" type="file" accept="image/png,image/jpeg,image/webp" @required(! $product->exists) class="mt-2 block w-full text-sm text-gray-700 file:mr-4 file:rounded file:border-0 file:bg-red-700 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-red-800">
        @error('image') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <label class="text-sm font-medium text-gray-700" for="{{ $prefix }}-description">Description</label>
        <textarea id="{{ $prefix }}-description" name="description" rows="4" class="mt-1 w-full rounded border-gray-300 text-sm focus:border-red-600 focus:ring-red-600">{{ old('description', $product->description) }}</textarea>
        @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
</div>

<script>
    (() => {
        const cost = document.getElementById(@json($prefix.'-cost-price'));
        const price = document.getElementById(@json($prefix.'-price'));
        const markup = Number(@json($markupPercentage ?? 12));
        if (!cost || !price) return;
        let customerPriceEdited = false;
        price.addEventListener('input', () => { customerPriceEdited = true; });
        cost.addEventListener('input', () => {
            if (customerPriceEdited) return;
            price.value = Math.round((Number(cost.value.replaceAll(',', '')) || 0) * (1 + markup / 100)).toLocaleString('en-US');
        });
        const warehouse = document.getElementById(@json($prefix.'-opening-warehouse'));
        const display = document.getElementById(@json($prefix.'-opening-display'));
        const total = document.getElementById(@json($prefix.'-opening-total'));
        if (warehouse && display && total) {
            const updateTotal = () => { total.value = ((Number(warehouse.value) || 0) + (Number(display.value) || 0)).toLocaleString('en-US'); };
            warehouse.addEventListener('input', updateTotal);
            display.addEventListener('input', updateTotal);
            updateTotal();
        }
    })();
</script>

<div class="mt-6 flex flex-wrap gap-4">
    <label class="inline-flex items-center gap-2 text-sm font-medium text-gray-700">
        <input name="is_active" type="checkbox" value="1" @checked(old('is_active', $product->exists ? $product->is_active : true)) class="rounded border-gray-300 text-red-700 focus:ring-red-600">
        Active on website
    </label>
    <label class="inline-flex items-center gap-2 text-sm font-medium text-gray-700">
        <input name="is_featured" type="checkbox" value="1" @checked(old('is_featured', $product->is_featured)) class="rounded border-gray-300 text-red-700 focus:ring-red-600">
        Featured
    </label>
</div>

<p class="mt-2 text-xs text-slate-600">Active on website makes the listing visible. It does not move warehouse stock. Units entered as starting display stock are ready for checkout when the listing is active and has a selling price.</p>

<div class="mt-8 flex items-center gap-3">
    <button class="rounded bg-red-700 px-5 py-2 text-sm font-semibold text-white hover:bg-red-800">Save product</button>
    @if ($modal ?? false)
        <button type="button" class="rounded border border-gray-300 px-5 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50" @click="$dispatch('close-admin-modal')">Cancel</button>
    @else
        <a href="{{ route('admin.products.index') }}" class="rounded border border-gray-300 px-5 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Cancel</a>
    @endif
</div>
