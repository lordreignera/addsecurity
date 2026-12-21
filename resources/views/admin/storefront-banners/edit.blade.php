<x-admin-layout>
    <x-slot name="header"><div><p class="text-sm font-bold text-red-700">Storefront</p><h1 class="mt-1 text-2xl font-extrabold text-slate-950">Edit banner</h1></div></x-slot>
    <div class="mx-auto max-w-4xl px-4 py-7 sm:px-6 lg:px-8"><form method="POST" action="{{ route('admin.storefront-banners.update', $banner) }}" enctype="multipart/form-data" class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">@csrf @method('PUT') @include('admin.storefront-banners._form')</form></div>
</x-admin-layout>
