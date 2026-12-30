<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\StorefrontBanner;
use App\Support\UploadedFileStorage;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StorefrontBannerController extends Controller
{
    public function index(): View
    {
        return view('admin.storefront-banners.index', [
            'banners' => StorefrontBanner::with('product', 'category')
                ->orderBy('placement')->orderBy('sort_order')->latest()->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.storefront-banners.create', $this->formData(new StorefrontBanner([
            'placement' => 'hero', 'target_type' => 'collection', 'collection' => 'new_arrivals',
            'is_active' => true, 'sort_order' => 0, 'button_label' => 'Shop now',
        ])));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['desktop_image_path'] = UploadedFileStorage::store($request->file('desktop_image'), 'banners', Product::imageDisk(), 'desktop_image');
        $data['mobile_image_path'] = $request->file('mobile_image')
            ? UploadedFileStorage::store($request->file('mobile_image'), 'banners', Product::imageDisk(), 'mobile_image')
            : null;
        $data['is_active'] = $request->boolean('is_active');
        $data = $this->normaliseSchedule($data);

        StorefrontBanner::create($this->normaliseTarget($data));

        return redirect()->route('admin.storefront-banners.index')->with('status', 'Banner created.');
    }

    public function edit(StorefrontBanner $storefrontBanner): View
    {
        return view('admin.storefront-banners.edit', $this->formData($storefrontBanner));
    }

    public function update(Request $request, StorefrontBanner $storefrontBanner): RedirectResponse
    {
        $data = $this->validatedData($request, $storefrontBanner);
        $oldPaths = [];

        foreach (['desktop_image', 'mobile_image'] as $field) {
            if ($request->hasFile($field)) {
                $pathField = $field.'_path';
                $oldPaths[] = $storefrontBanner->{$pathField};
                $data[$pathField] = UploadedFileStorage::store($request->file($field), 'banners', Product::imageDisk(), $field);
            }
        }

        $data['is_active'] = $request->boolean('is_active');
        $data = $this->normaliseSchedule($data);
        $storefrontBanner->update($this->normaliseTarget($data));
        $this->deleteImages($oldPaths);

        return redirect()->route('admin.storefront-banners.index')->with('status', 'Banner updated.');
    }

    public function destroy(StorefrontBanner $storefrontBanner): RedirectResponse
    {
        $paths = [$storefrontBanner->desktop_image_path, $storefrontBanner->mobile_image_path];
        $storefrontBanner->delete();
        $this->deleteImages($paths);

        return redirect()->route('admin.storefront-banners.index')->with('status', 'Banner deleted.');
    }

    private function validatedData(Request $request, ?StorefrontBanner $banner = null): array
    {
        return $request->validate([
            'placement' => ['required', Rule::in(['hero', 'promotion'])],
            'eyebrow' => ['nullable', 'string', 'max:80'],
            'title' => ['required', 'string', 'max:180'],
            'subtitle' => ['nullable', 'string', 'max:1000'],
            'button_label' => ['required', 'string', 'max:60'],
            'desktop_image' => [$banner ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:min_width=600,max_width=4000,max_height=2400'],
            'mobile_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:min_width=320,max_width=2400,max_height=3000'],
            'target_type' => ['required', Rule::in(['product', 'category', 'collection'])],
            'product_id' => ['nullable', 'required_if:target_type,product', 'exists:products,id'],
            'product_category_id' => ['nullable', 'required_if:target_type,category', 'exists:product_categories,id'],
            'collection' => ['nullable', 'required_if:target_type,collection', Rule::in(['new_arrivals', 'featured', 'special_offers'])],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => array_filter(['nullable', 'date', $request->filled('starts_at') ? 'after:starts_at' : null]),
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    private function normaliseTarget(array $data): array
    {
        unset($data['desktop_image'], $data['mobile_image']);
        $data['product_id'] = $data['target_type'] === 'product' ? ($data['product_id'] ?? null) : null;
        $data['product_category_id'] = $data['target_type'] === 'category' ? ($data['product_category_id'] ?? null) : null;
        $data['collection'] = $data['target_type'] === 'collection' ? ($data['collection'] ?? null) : null;

        return $data;
    }

    private function normaliseSchedule(array $data): array
    {
        foreach (['starts_at', 'ends_at'] as $field) {
            $data[$field] = filled($data[$field] ?? null)
                ? Carbon::parse($data[$field], 'Africa/Kampala')->utc()
                : null;
        }

        return $data;
    }

    private function formData(StorefrontBanner $banner): array
    {
        return [
            'banner' => $banner,
            'products' => Product::active()->orderBy('name')->get(['id', 'name', 'sku']),
            'categories' => ProductCategory::where('is_active', true)->orderBy('name')->get(['id', 'name']),
        ];
    }

    private function deleteImages(array $paths): void
    {
        foreach (array_filter($paths) as $path) {
            Storage::disk(Product::imageDisk())->delete($path);
        }
    }
}
