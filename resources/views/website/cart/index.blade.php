@extends('website.layout')

@section('title', 'Your Security Products Cart - AddSecurity Systems')

@section('content')
    <section class="bg-white">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <p class="text-sm font-semibold uppercase tracking-wide text-orange-700">Cart</p>
            <h1 class="mt-2 text-3xl font-black text-[#111111]">Your security products cart</h1>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 pb-14 sm:px-6 lg:px-8">
        <div class="space-y-4">
            @if (session('status'))
                <div class="rounded border border-orange-200 bg-orange-50 px-4 py-3 text-sm font-semibold text-orange-800">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700">Please check the highlighted cart details.</div>
            @endif
            @if ($cartNotice)
                <div role="status" class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-semibold text-amber-900">{{ $cartNotice }}</div>
            @endif

            @forelse ($products as $product)
                <article class="grid gap-4 rounded-md border border-[#e5e5e5] bg-white p-4 shadow-sm sm:grid-cols-[120px_1fr_220px]">
                    <div class="relative aspect-square overflow-hidden rounded-md bg-slate-50">
                        <x-ui.responsive-image
                            :src="$product->image_url"
                            :alt="$product->name"
                            :label="$product->category?->name ?? 'Security product'"
                            image-class="h-full w-full object-contain p-2"
                        />
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-slate-500">{{ $product->category?->name ?? 'Security product' }}</p>
                        <h2 class="mt-1 text-lg font-black text-[#111111]">{{ $product->name }}</h2>
                        <p class="mt-2 text-sm text-slate-600">UGX {{ number_format($product->cart_unit_price) }} each</p>
                        <p class="mt-1 text-xs font-bold {{ $product->cart_source['type'] === 'supplier' ? 'text-orange-700' : 'text-orange-700' }}">{{ $product->cart_source['label'] }}</p>
                    </div>
                    <div class="space-y-3 sm:text-right">
                        <p class="font-black text-slate-950">UGX {{ number_format($product->cart_line_total) }}</p>
                        <form method="POST" action="{{ route('website.cart.update', $product) }}" class="flex items-center gap-2 sm:justify-end">
                            @csrf
                            @method('PATCH')
                            <label class="sr-only" for="cart-quantity-{{ $product->id }}">Quantity</label>
                            <input id="cart-quantity-{{ $product->id }}" name="quantity" type="number" min="1" max="{{ $product->cart_source['quantity'] }}" value="{{ $product->cart_quantity }}" class="h-10 w-20 rounded-md border-[#e5e5e5] text-center text-sm font-bold text-[#111111] focus:border-orange-600 focus:ring-orange-600">
                            <button class="rounded-md border border-[#e5e5e5] px-3 py-2 text-xs font-bold text-[#111111] hover:border-orange-500">Update</button>
                        </form>
                        <form method="POST" action="{{ route('website.cart.destroy', $product) }}">
                            @csrf
                            @method('DELETE')
                            <button class="text-sm font-bold text-red-700 hover:text-red-900">Remove</button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="rounded-md border border-dashed border-slate-300 bg-white p-8">
                    <p class="font-black text-[#111111]">Your cart is empty.</p>
                    <p class="mt-2 text-sm text-slate-600">Browse cameras, access systems, alarms and smart security products.</p>
                    <a href="{{ route('website.products.index') }}" class="mt-5 inline-flex rounded-md bg-orange-600 px-5 py-3 text-sm font-bold text-white hover:bg-orange-700">Shop products</a>
                </div>
            @endforelse
        </div>

        @if ($products->isNotEmpty())
            <div class="mt-5 flex flex-col gap-3 rounded-md border border-[#e5e5e5] bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Cart subtotal</p>
                    <p class="mt-1 text-xl font-black text-[#111111]">UGX {{ number_format($subtotal) }}</p>
                </div>
                <p class="text-sm font-bold text-slate-600">{{ $checkoutNow ? 'Enter your details below to place the order. Your invoice opens next.' : 'Enter delivery details below to create your invoice.' }}</p>
            </div>
        @endif
    </section>

    @if ($products->isNotEmpty())
        <section id="order-details" class="mx-auto mb-14 max-w-5xl rounded-xl border border-[#e5e5e5] bg-white text-slate-950 shadow-sm" data-home-delivery data-subtotal="{{ $subtotal }}" data-supplier-fees='@json($supplierFeeProfiles)'>
                <div class="flex items-start justify-between gap-4 border-b border-slate-100 px-5 py-4 sm:px-6">
                    <div>
                        <p class="text-xs font-black uppercase tracking-wide text-orange-700">{{ $checkoutNow ? 'Place your order' : 'One step to your invoice' }}</p>
                        <h2 class="mt-1 text-2xl font-black text-[#111111]">{{ $checkoutNow ? 'Checkout details and total' : 'Delivery details and total' }}</h2>
                    </div>
                </div>

                <div class="px-5 py-5 sm:px-6">
                    <div class="rounded-md bg-[#ffffff] p-4">
                        <h3 class="mb-2 text-sm font-black text-[#111111]">Items on your invoice</h3>
                        <div class="mb-3 divide-y divide-slate-200 border-y border-slate-200">
                            @foreach ($products as $product)
                                <div class="flex justify-between gap-3 py-2 text-sm">
                                    <span>{{ $product->name }} × {{ $product->cart_quantity }}</span>
                                    <span class="shrink-0 font-bold">UGX {{ number_format($product->cart_line_total) }}</span>
                                </div>
                            @endforeach
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="font-semibold text-slate-600">Items subtotal</span>
                            <span class="font-black text-slate-950">UGX {{ number_format($subtotal) }}</span>
                        </div>
                        <div class="mt-3 flex justify-between text-sm">
                            <span class="font-semibold text-slate-600">Delivery fee</span>
                            <span class="font-black text-slate-950" data-delivery-fee>UGX 0</span>
                        </div>
                        <div class="mt-3 flex justify-between border-t border-slate-200 pt-3 text-base">
                            <span class="font-black text-[#111111]">Estimated total</span>
                            <span class="font-black text-[#111111]" data-grand-total>UGX {{ number_format($subtotal) }}</span>
                        </div>
                        <p class="mt-3 text-xs leading-5 text-slate-500">Home delivery is available. Any delivery charge for your address will be confirmed by our team before payment.</p>
                    </div>

                    <form method="POST" action="{{ route('website.cart.submit') }}" class="mt-5 grid gap-4 sm:grid-cols-2">
                        @csrf
                        @if (! \App\Support\PaymentMode::demoEnabled() && config('services.online_payment_provider', 'pesapal') === 'pesapal')
                            <div role="status" class="sm:col-span-2 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">
                                <p class="font-black">Pesapal payment setup is still pending</p>
                                <p class="mt-1 text-xs leading-5">Online payment setup is pending. Submitting this form records your order without charging you. Our team will confirm the delivery charge and payment steps.</p>
                            </div>
                        @elseif (\App\Support\PaymentMode::demoEnabled())
                            <div role="status" class="sm:col-span-2 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                                <p class="font-black">Demo payment mode</p>
                                <p class="mt-1 text-xs leading-5">Test orders may be marked paid automatically, but no real money is collected.</p>
                            </div>
                        @endif
                        <p class="sm:col-span-2 rounded-md border border-orange-200 bg-orange-50 px-4 py-3 text-xs leading-5 text-orange-950">
                            @if (auth()->user()?->hasRole('customer'))
                                Your order will be saved to your AddSecurity Systems account. You can continue without creating another account.
                            @else
                                Checkout as a guest - no account is required to place an order. Use an email you can access; verify it after creating an account or signing in to track your order.
                                <a href="{{ route('customer.register') }}" class="ml-1 font-black underline">Create account</a>
                                <span>or</span>
                                <a href="{{ route('login') }}" class="font-black underline">Sign in</a>.
                            @endif
                        </p>
                        <div>
                            <label for="parent_name" class="text-sm font-bold text-slate-700">Your name</label>
                            <input id="parent_name" name="parent_name" value="{{ old('parent_name', auth()->user()?->name) }}" required class="mt-1 w-full rounded-md border-[#e5e5e5] text-sm focus:border-orange-600 focus:ring-orange-600">
                            @error('parent_name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="phone" class="text-sm font-bold text-slate-700">Mobile Money phone number</label>
                            <input id="phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" value="{{ old('phone') }}" placeholder="07xx xxx xxx or +256..." required class="mt-1 w-full rounded-md border-[#e5e5e5] text-sm focus:border-orange-600 focus:ring-orange-600">
                            <p class="mt-1 text-xs leading-5 text-slate-500">Enter the active MTN MoMo or Airtel Money number you intend to pay with. It is saved on this order; the system does not verify wallet ownership until payment.</p>
                            @error('phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="email" class="text-sm font-bold text-slate-700">Email address</label>
                            <input id="email" name="email" type="email" value="{{ old('email', auth()->user()?->email) }}" autocomplete="email" required class="mt-1 w-full rounded-md border-[#e5e5e5] text-sm focus:border-orange-600 focus:ring-orange-600">
                            <p class="mt-1 text-xs leading-5 text-slate-500">We send order confirmation and payment updates here. You can use this email to access the order later.</p>
                            @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <x-website.home-delivery-fields :districts="$districts" />
                        <div class="sm:col-span-2">
                            <label for="notes" class="text-sm font-bold text-slate-700">Notes</label>
                            <textarea id="notes" name="notes" rows="3" class="mt-1 w-full rounded-md border-[#e5e5e5] text-sm focus:border-orange-600 focus:ring-orange-600">{{ old('notes') }}</textarea>
                        </div>
                        <div class="flex flex-col gap-2 sm:col-span-2 sm:flex-row sm:items-center sm:justify-between">
                            <p class="text-xs leading-5 text-slate-500">Your order is saved first. Our team confirms the home delivery fee and prepares the invoice before payment.</p>
                            <button class="inline-flex min-h-12 justify-center rounded-lg bg-[#111111] px-5 py-3 text-sm font-bold text-white hover:bg-orange-700">{{ $checkoutNow ? 'Place order for review' : 'Submit order for review' }}</button>
                        </div>
                    </form>
                </div>
        </section>
    @endif
@endsection

@push('scripts')
    @if ($products->isNotEmpty())
        @include('website.partials.forms.home-delivery-script')
    @endif
@endpush
