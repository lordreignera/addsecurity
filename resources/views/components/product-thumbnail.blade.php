@props(['product', 'size' => 56])
@php($size = max(40, min(96, (int) $size)))

@if ($product->image_url)
    <button type="button" data-product-image="{{ $product->image_url }}" data-product-name="{{ $product->name }}" aria-label="Enlarge image of {{ $product->name }}" aria-haspopup="dialog" title="Click to enlarge and zoom" class="shrink-0 overflow-hidden rounded-md border border-slate-200 bg-white hover:border-red-500 focus:ring-2 focus:ring-red-600" style="display:block;width:{{ $size }}px;flex:0 0 {{ $size }}px;cursor:zoom-in;">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" width="{{ $size }}" height="{{ $size }}" loading="lazy" style="display:block;width:{{ $size }}px;height:{{ $size }}px;object-fit:contain;padding:4px;box-sizing:border-box;">
        <span style="display:block;padding:3px 0;background:#fff1f2;color:#b91c1c;font-size:10px;font-weight:700;line-height:14px;text-align:center;">Zoom +</span>
    </button>
@else
    <span class="grid shrink-0 place-items-center rounded border border-slate-200 bg-slate-50 text-[10px] font-bold text-slate-400" style="width:{{ $size }}px;height:{{ $size }}px;flex:0 0 {{ $size }}px;">No image</span>
@endif
