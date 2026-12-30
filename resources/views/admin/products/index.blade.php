<x-admin-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Master Product List</h2>
                <p class="mt-1 text-sm text-gray-500">Manage catalogue details, customer prices and stock visible on the website.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.inventory.index', ['open_import' => 1]) }}" class="inline-flex items-center gap-2 rounded border border-red-600 px-4 py-2 text-sm font-semibold text-red-800 hover:bg-red-50">
                    <x-ui.icon name="upload" size="size-4" /> Import CSV
                </a>
                <a href="{{ route('admin.inventory.export') }}" class="inline-flex items-center gap-2 rounded border border-red-600 px-4 py-2 text-sm font-semibold text-red-800 hover:bg-red-50">
                    <x-ui.icon name="download" size="size-4" /> Export CSV
                </a>
                <a href="{{ route('admin.product-categories.create') }}" class="inline-flex items-center gap-2 rounded border border-red-700 px-4 py-2 text-sm font-semibold text-red-800 hover:bg-red-50">
                    <x-ui.icon name="tag" size="size-4" /> Add category
                </a>
                <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-2 rounded bg-red-700 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">
                    <x-ui.icon name="plus" size="size-4" /> Add product
                </a>
            </div>
        </div>
    </x-slot>

    <div class="px-4 py-6 sm:px-6 lg:px-8">
        <div class="mx-auto w-full max-w-[1500px] min-w-0">
            <form method="GET" class="filter-bar mb-5">
                <input name="q" value="{{ $search }}" placeholder="Search name, product code or brand" class="h-10 rounded border-slate-300 text-sm focus:border-red-600 focus:ring-red-600">
                <select name="category" class="h-10 rounded border-slate-300 text-sm focus:border-red-600 focus:ring-red-600"><option value="">All categories</option>@foreach ($categories as $category)<option value="{{ $category->id }}" @selected($categoryId === (string) $category->id)>{{ $category->name }}</option>@endforeach</select>
                <select name="status" class="h-10 rounded border-slate-300 text-sm focus:border-red-600 focus:ring-red-600"><option value="">Any status</option><option value="active" @selected($status === 'active')>Active</option><option value="hidden" @selected($status === 'hidden')>Hidden</option></select>
                <select name="featured" class="h-10 rounded border-slate-300 text-sm focus:border-red-600 focus:ring-red-600"><option value="">Featured or not</option><option value="yes" @selected($featured === 'yes')>Featured</option><option value="no" @selected($featured === 'no')>Not featured</option></select>
                <button class="h-10 rounded bg-[#111111] px-4 text-sm font-bold text-white hover:bg-[#a30013]">Filter</button>
                <a href="{{ route('admin.products.index') }}" class="grid h-10 place-items-center rounded border border-slate-300 px-4 text-sm font-bold text-slate-600 hover:bg-slate-50">Clear</a>
            </form>
            <section class="rounded border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-100 px-5 py-4">
                    @if (session('status'))
                        <p class="text-sm font-medium text-red-700">{{ session('status') }}</p>
                    @else
                        <p class="text-sm text-gray-500">Display stock is available to customers. Move warehouse stock through Inventory. Select an image to enlarge it.</p>
                    @endif
                </div>
                <div class="overflow-x-auto" role="region" aria-label="Product catalogue" tabindex="0">
                    <table class="w-full min-w-[1100px] divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            <tr>
                                <th scope="col" class="px-4 py-3">Product / code</th>
                                <th scope="col" class="px-4 py-3">Quick price edit <span class="block normal-case tracking-normal text-slate-500">Default markup {{ rtrim(rtrim(number_format($markupPercentage, 2, '.', ''), '0'), '.') }}%</span></th>
                                <th scope="col" class="px-4 py-3 text-right">Display</th>
                                <th scope="col" class="px-4 py-3 text-right">Warehouse</th>
                                <th scope="col" class="px-4 py-3 text-right">Profit/unit</th>
                                <th scope="col" class="px-4 py-3">Status</th>
                                <th scope="col" class="px-4 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($products as $product)
                                <tr class="align-middle hover:bg-slate-50">
                                    <td class="px-4 py-4">
                                        <div class="flex min-w-[240px] items-center gap-3">
                                            @if ($product->image_url)
                                                <button type="button" data-product-image="{{ $product->image_url }}" data-product-name="{{ $product->name }}" aria-label="Enlarge image of {{ $product->name }}" aria-haspopup="dialog" title="Enlarge product image" class="shrink-0 overflow-hidden rounded border border-slate-200 bg-slate-50 hover:border-red-500 focus:ring-2 focus:ring-red-600" style="display:block;width:56px;height:56px;flex:0 0 56px;">
                                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" width="56" height="56" loading="lazy" style="display:block;width:56px;height:56px;object-fit:contain;padding:4px;box-sizing:border-box;">
                                                </button>
                                            @else
                                                <span class="grid shrink-0 place-items-center rounded border border-slate-200 bg-slate-50 text-[10px] font-bold text-slate-400" style="width:56px;height:56px;flex:0 0 56px;">No image</span>
                                            @endif
                                            <div class="min-w-0 max-w-[260px]">
                                                <a href="{{ route('admin.products.show', $product) }}" class="block break-words font-semibold text-gray-950 hover:text-red-700">{{ $product->name }}</a>
                                                <p class="text-xs text-gray-500">{{ $product->category?->name ?? 'Uncategorised' }}</p>
                                                <p class="mt-1 font-mono text-xs text-slate-500">{{ $product->sku }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        @can('products.update')
                                        <form method="POST" action="{{ route('admin.products.pricing.update', $product) }}" data-quick-pricing data-markup="{{ $markupPercentage }}" class="flex w-[320px] items-end gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <label class="min-w-0 flex-1 text-[10px] font-bold uppercase tracking-wide text-slate-500">Wholesale UGX
                                                <input name="cost_price" type="text" inputmode="numeric" data-money-input value="{{ (int) $product->cost_price }}" data-wholesale-price required class="mt-1 h-9 w-full rounded border-slate-300 px-2 text-xs font-semibold text-slate-900 focus:border-red-600 focus:ring-red-600" aria-label="{{ $product->name }} wholesale cost">
                                            </label>
                                            <label class="min-w-0 flex-1 text-[10px] font-bold uppercase tracking-wide text-slate-500">Customer UGX
                                                <input name="price" type="text" inputmode="numeric" data-money-input value="{{ (int) $product->price }}" data-customer-price required class="mt-1 h-9 w-full rounded border-slate-300 px-2 text-xs font-semibold text-slate-900 focus:border-red-600 focus:ring-red-600" aria-label="{{ $product->name }} customer price">
                                            </label>
                                            <button class="h-9 shrink-0 rounded bg-red-700 px-2.5 text-xs font-bold text-white hover:bg-red-800">Save</button>
                                        </form>
                                        @else
                                            <p class="text-xs font-semibold text-slate-700">Cost UGX {{ number_format($product->cost_price) }}</p>
                                            <p class="text-xs font-semibold text-slate-950">Customer UGX {{ number_format($product->price) }}</p>
                                        @endcan
                                    </td>
                                    <td class="px-4 py-4 text-right">
                                        <p class="font-semibold text-gray-950">{{ number_format($product->stock_quantity) }}</p>
                                        @if ($product->stock_quantity <= $product->reorder_level)
                                            <p class="mt-1 text-[11px] font-bold text-amber-700">Low display stock</p>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 text-right text-gray-600">{{ number_format($product->warehouse_stock_quantity) }}</td>
                                    <td class="whitespace-nowrap px-4 py-4 text-right font-semibold text-red-700">UGX {{ number_format($product->profit_per_unit) }}</td>
                                    <td class="px-4 py-4">
                                        <span class="rounded px-2 py-1 text-xs font-semibold {{ $product->is_active ? 'bg-red-50 text-red-700' : 'bg-gray-100 text-gray-600' }}">
                                            {{ $product->is_active ? 'Active' : 'Hidden' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('admin.products.show', $product) }}" class="grid size-9 place-items-center rounded border border-slate-200 text-slate-600 hover:border-red-200 hover:bg-red-50 hover:text-red-700" title="View product" aria-label="View {{ $product->name }}">
                                                <x-ui.icon name="eye" size="size-4" />
                                            </a>
                                            <a href="{{ route('admin.products.edit', $product) }}" class="grid size-9 place-items-center rounded border border-slate-200 text-slate-600 hover:border-red-200 hover:bg-red-50 hover:text-red-700" title="Edit product" aria-label="Edit {{ $product->name }}">
                                                <x-ui.icon name="edit" size="size-4" />
                                            </a>
                                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Archive this product from the public catalogue?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="grid size-9 place-items-center rounded border border-slate-200 text-slate-600 hover:border-red-200 hover:bg-red-50 hover:text-red-700" title="Archive product" aria-label="Archive {{ $product->name }}">
                                                    <x-ui.icon name="trash" size="size-4" />
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-5 py-8 text-center text-gray-500">No products match these filters.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-gray-100 px-5 py-4">
                    {{ $products->links() }}
                </div>
            </section>
        </div>
    </div>
    @push('modals')
        <x-product-image-viewer />
    @endpush
</x-admin-layout>

<script>
    document.querySelectorAll('[data-quick-pricing]').forEach((form) => {
        const wholesale = form.querySelector('[data-wholesale-price]');
        const customer = form.querySelector('[data-customer-price]');
        let customerEdited = false;
        customer.addEventListener('input', () => { customerEdited = true; });
        wholesale.addEventListener('input', () => {
            if (customerEdited) return;
            customer.value = Math.round((Number(wholesale.value.replaceAll(',', '')) || 0) * (1 + Number(form.dataset.markup) / 100)).toLocaleString('en-US');
        });
    });
</script>
