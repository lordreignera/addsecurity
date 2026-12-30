<section class="overflow-hidden rounded-md border border-slate-200 bg-white shadow-sm">
    <div class="border-b border-slate-100 px-5 py-4">
        <h2 class="text-sm font-extrabold text-slate-950">Products on Display and in Warehouse</h2>
        <p class="mt-1 text-xs text-slate-500">When display stock is low, move quantity from warehouse. If warehouse is empty too, prepare to buy.</p>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-[11px] font-bold uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3">Product</th>
                    <th class="px-5 py-3">Pricing</th>
                    <th class="px-5 py-3">Stock</th>
                    <th class="px-5 py-3">Order flow</th>
                    <th class="px-5 py-3">Profit</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($products as $product)
                    <tr class="align-top">
                        <td class="px-5 py-4">
                            <div class="flex min-w-[280px] gap-3">
                                <x-product-thumbnail :product="$product" :size="64" />
                                <div>
                                    <p class="font-black text-slate-950">{{ $product->name }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $product->category?->name ?? 'Uncategorised' }} | {{ $product->sku }}</p>
                                    @if ($product->stock_quantity <= $product->reorder_level)
                                        <span class="mt-2 inline-flex rounded border border-red-200 bg-red-50 px-2 py-1 text-[11px] font-bold text-red-700">Low stock</span>
                                    @else
                                        <span class="mt-2 inline-flex rounded border border-emerald-200 bg-emerald-50 px-2 py-1 text-[11px] font-bold text-emerald-700">In stock</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <p class="whitespace-nowrap text-xs font-bold text-slate-500">Cost: <span class="text-slate-900">UGX {{ number_format($product->cost_price) }}</span></p>
                            <p class="mt-1 whitespace-nowrap text-xs font-bold text-slate-500">Customer: <span class="text-slate-900">UGX {{ number_format($product->price) }}</span></p>
                            <p class="mt-1 whitespace-nowrap text-xs font-bold text-red-700">Catalogue margin: UGX {{ number_format($product->profit_per_unit) }}</p>
                        </td>
                        <td class="px-5 py-4">
                            <p class="text-xs font-bold text-slate-700">{{ number_format($product->received_quantity ?? 0) }} received in total</p>
                            <p class="mt-1 text-xs text-slate-500">{{ number_format($product->total_stock_quantity) }} currently remaining</p>
                            <p class="mt-1 font-extrabold {{ $product->stock_quantity <= $product->reorder_level ? 'text-red-700' : 'text-emerald-700' }}">{{ number_format($product->stock_quantity) }} display</p>
                            <p class="mt-1 text-xs font-semibold text-slate-500">{{ number_format($product->warehouse_stock_quantity) }} warehouse</p>
                            <p class="mt-1 text-xs font-semibold text-slate-500">{{ number_format($product->costed_stock_remaining ?? 0) }} costed remaining</p>
                            @if ($product->warehouse_batch_quantity !== (int) $product->warehouse_stock_quantity)
                                <p class="mt-1 text-xs font-bold text-amber-800">Warehouse count differs from costed batch ledger</p>
                            @endif
                            <p class="mt-1 text-xs font-semibold text-slate-500">{{ number_format($product->reorder_level) }} reorder level</p>
                        </td>
                        <td class="px-5 py-4">
                            <p class="text-xs font-semibold text-slate-500">{{ number_format($product->ordered_units) }} awaiting payment</p>
                            <p class="mt-1 text-xs font-semibold text-slate-500">{{ number_format($product->paid_pending_units) }} paid, needs driver</p>
                            <p class="mt-1 text-xs font-semibold text-slate-500">{{ number_format($product->in_transit_units) }} assigned to driver</p>
                            <p class="mt-1 text-xs font-bold text-emerald-700">{{ number_format($product->sold_units ?? 0) }} sold</p>
                        </td>
                        <td class="px-5 py-4">
                            <p class="whitespace-nowrap font-black text-red-700">UGX {{ number_format($product->gross_profit ?? 0) }}</p>
                            <p class="mt-1 text-xs text-slate-500">{{ $product->gross_margin_percentage }}% current margin</p>
                        </td>
                        <td class="px-5 py-4">
                            <div class="text-right">
                                @canany(['inventory.manage', 'products.view', 'products.update', 'products.delete'])
                                    <x-admin-options :id="'inventory-options-'.$product->id" :label="'Options for '.$product->name">
                                        @can('inventory.manage')
                                            @if ($product->has_opening_stock)
                                                <button type="button" disabled>Opening stock recorded</button>
                                            @else
                                                <button type="button" @click="$dispatch('open-admin-modal', 'opening-product-{{ $product->id }}')">Opening stock</button>
                                            @endif
                                            <button type="button" @click="$dispatch('open-admin-modal', 'intake-product-{{ $product->id }}')">Stock intake</button>
                                            <button type="button" @click="$dispatch('open-admin-modal', 'transfer-product-{{ $product->id }}')" @disabled($product->transferable_warehouse_quantity < 1)>Move to display</button>
                                        @endcan
                                        @can('products.view')
                                            <a href="{{ route('admin.products.show', $product) }}">View product</a>
                                        @endcan
                                        @can('products.update')
                                            <a href="{{ route('admin.products.edit', $product) }}">Edit product</a>
                                        @endcan
                                        @can('products.delete')
                                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Archive this product from the public catalogue?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="admin-options-danger">Archive product</button>
                                            </form>
                                        @endcan
                                    </x-admin-options>
                                @else
                                    <span class="text-xs text-slate-500">No actions available</span>
                                @endcanany
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-slate-500">No inventory products match this search.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-slate-100 px-5 py-4">
        {{ $products->links() }}
    </div>
</section>

@push('modals')
    <x-product-image-viewer />
@endpush
