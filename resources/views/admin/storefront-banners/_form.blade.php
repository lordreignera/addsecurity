@if ($errors->any())
    <div role="alert" class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">Please check the banner details below.</div>
@endif

<div class="grid gap-5 sm:grid-cols-2">
    <label class="grid gap-1 text-sm font-semibold text-slate-700">Placement
        <select name="placement" required class="rounded-lg border-slate-300 text-sm">
            <option value="hero" @selected(old('placement', $banner->placement) === 'hero')>Homepage carousel</option>
            <option value="promotion" @selected(old('placement', $banner->placement) === 'promotion')>Special offers section</option>
        </select>
        @error('placement') <span class="text-xs text-red-700">{{ $message }}</span> @enderror
    </label>
    <label class="grid gap-1 text-sm font-semibold text-slate-700">Display order
        <input type="number" name="sort_order" min="0" max="9999" required value="{{ old('sort_order', $banner->sort_order ?? 0) }}" class="rounded-lg border-slate-300 text-sm">
        @error('sort_order') <span class="text-xs text-red-700">{{ $message }}</span> @enderror
    </label>
    <label class="grid gap-1 text-sm font-semibold text-slate-700">Small label <span class="font-normal text-slate-500">(optional)</span>
        <input name="eyebrow" maxlength="80" value="{{ old('eyebrow', $banner->eyebrow) }}" placeholder="New arrival" class="rounded-lg border-slate-300 text-sm">
        @error('eyebrow') <span class="text-xs text-red-700">{{ $message }}</span> @enderror
    </label>
    <label class="grid gap-1 text-sm font-semibold text-slate-700">Button label
        <input name="button_label" maxlength="60" required value="{{ old('button_label', $banner->button_label ?? 'Shop now') }}" class="rounded-lg border-slate-300 text-sm">
        @error('button_label') <span class="text-xs text-red-700">{{ $message }}</span> @enderror
    </label>
    <label class="grid gap-1 text-sm font-semibold text-slate-700 sm:col-span-2">Headline
        <input name="title" maxlength="180" required value="{{ old('title', $banner->title) }}" class="rounded-lg border-slate-300 text-sm">
        @error('title') <span class="text-xs text-red-700">{{ $message }}</span> @enderror
    </label>
    <label class="grid gap-1 text-sm font-semibold text-slate-700 sm:col-span-2">Supporting text <span class="font-normal text-slate-500">(optional)</span>
        <textarea name="subtitle" rows="3" maxlength="1000" class="rounded-lg border-slate-300 text-sm">{{ old('subtitle', $banner->subtitle) }}</textarea>
        @error('subtitle') <span class="text-xs text-red-700">{{ $message }}</span> @enderror
    </label>

    <div class="sm:col-span-2 rounded-lg border border-slate-200 bg-slate-50 p-4">
        <h2 class="font-bold text-slate-950">Banner images</h2>
        <p class="mt-1 text-xs text-slate-600">JPEG, PNG or WebP, up to 5 MB each. Desktop image needs at least 600 px width; mobile image needs at least 320 px. A mobile image is optional.</p>
        <div class="mt-4 grid gap-4 sm:grid-cols-2">
            <label class="grid gap-2 text-sm font-semibold text-slate-700">Desktop image
                @if ($banner->desktop_image_path)<img src="{{ $banner->imageUrl() }}" alt="Current desktop banner" class="aspect-[16/7] w-full rounded-md bg-white object-cover">@endif
                <input type="file" name="desktop_image" accept="image/jpeg,image/png,image/webp" @required(! $banner->exists) class="w-full text-xs">
                @error('desktop_image') <span class="text-xs text-red-700">{{ $message }}</span> @enderror
            </label>
            <label class="grid gap-2 text-sm font-semibold text-slate-700">Mobile image <span class="font-normal text-slate-500">(optional)</span>
                @if ($banner->mobile_image_path)<img src="{{ $banner->imageUrl(true) }}" alt="Current mobile banner" class="aspect-[4/3] w-full rounded-md bg-white object-cover">@endif
                <input type="file" name="mobile_image" accept="image/jpeg,image/png,image/webp" class="w-full text-xs">
                @error('mobile_image') <span class="text-xs text-red-700">{{ $message }}</span> @enderror
            </label>
        </div>
    </div>

    <label class="grid gap-1 text-sm font-semibold text-slate-700">Link to
        <select name="target_type" required data-banner-target-type class="rounded-lg border-slate-300 text-sm">
            <option value="collection" @selected(old('target_type', $banner->target_type) === 'collection')>Collection</option>
            <option value="category" @selected(old('target_type', $banner->target_type) === 'category')>Category</option>
            <option value="product" @selected(old('target_type', $banner->target_type) === 'product')>Product</option>
        </select>
        @error('target_type') <span class="text-xs text-red-700">{{ $message }}</span> @enderror
    </label>
    <div class="grid gap-3">
        <label data-banner-target="collection" class="grid gap-1 text-sm font-semibold text-slate-700">Collection
            <select name="collection" class="rounded-lg border-slate-300 text-sm">
                <option value="new_arrivals" @selected(old('collection', $banner->collection) === 'new_arrivals')>New arrivals</option>
                <option value="featured" @selected(old('collection', $banner->collection) === 'featured')>Featured products</option>
                <option value="special_offers" @selected(old('collection', $banner->collection) === 'special_offers')>Special offers</option>
            </select>
            @error('collection') <span class="text-xs text-red-700">{{ $message }}</span> @enderror
        </label>
        <label data-banner-target="category" class="grid gap-1 text-sm font-semibold text-slate-700">Category
            <select name="product_category_id" class="rounded-lg border-slate-300 text-sm">
                <option value="">Choose category</option>
                @foreach ($categories as $category)<option value="{{ $category->id }}" @selected((string) old('product_category_id', $banner->product_category_id) === (string) $category->id)>{{ $category->name }}</option>@endforeach
            </select>
            @error('product_category_id') <span class="text-xs text-red-700">{{ $message }}</span> @enderror
        </label>
        <label data-banner-target="product" class="grid gap-1 text-sm font-semibold text-slate-700">Product
            <select name="product_id" class="rounded-lg border-slate-300 text-sm">
                <option value="">Choose product</option>
                @foreach ($products as $product)<option value="{{ $product->id }}" @selected((string) old('product_id', $banner->product_id) === (string) $product->id)>{{ $product->name }} ({{ $product->sku }})</option>@endforeach
            </select>
            @error('product_id') <span class="text-xs text-red-700">{{ $message }}</span> @enderror
        </label>
    </div>

    <label class="grid gap-1 text-sm font-semibold text-slate-700">Start time (Uganda/EAT) <span class="font-normal text-slate-500">(optional)</span>
        <input type="datetime-local" name="starts_at" value="{{ old('starts_at', $banner->starts_at?->timezone('Africa/Kampala')->format('Y-m-d\TH:i')) }}" class="rounded-lg border-slate-300 text-sm">
        @error('starts_at') <span class="text-xs text-red-700">{{ $message }}</span> @enderror
    </label>
    <label class="grid gap-1 text-sm font-semibold text-slate-700">End time (Uganda/EAT) <span class="font-normal text-slate-500">(optional)</span>
        <input type="datetime-local" name="ends_at" value="{{ old('ends_at', $banner->ends_at?->timezone('Africa/Kampala')->format('Y-m-d\TH:i')) }}" class="rounded-lg border-slate-300 text-sm">
        @error('ends_at') <span class="text-xs text-red-700">{{ $message }}</span> @enderror
    </label>
    <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 sm:col-span-2">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $banner->is_active)) class="rounded border-slate-300 text-red-700"> Enabled
    </label>
</div>

<div class="mt-7 flex flex-wrap gap-3">
    <button class="min-h-11 rounded-lg bg-red-700 px-5 text-sm font-bold text-white hover:bg-red-800">Save banner</button>
    <a href="{{ route('admin.storefront-banners.index') }}" class="inline-flex min-h-11 items-center rounded-lg border border-slate-300 px-5 text-sm font-bold text-slate-700">Cancel</a>
</div>

@push('scripts')
<script>
(() => {
    const select = document.querySelector('[data-banner-target-type]');
    if (!select) return;
    const update = () => document.querySelectorAll('[data-banner-target]').forEach((group) => {
        group.hidden = group.dataset.bannerTarget !== select.value;
    });
    select.addEventListener('change', update);
    update();
})();
</script>
@endpush
