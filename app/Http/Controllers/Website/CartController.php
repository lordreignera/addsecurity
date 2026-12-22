<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ShoppingList;
use App\Rules\UgandaMobileMoneyNumber;
use App\Services\FlutterwavePaymentService;
use App\Services\DemoPaymentService;
use App\Services\OrderNotificationService;
use App\Services\InventoryService;
use App\Services\MarketplaceSourceService;
use App\Services\HomeDeliveryService;
use App\Services\SupplierSaleService;
use App\Support\InvoiceAccess;
use App\Support\PaymentMode;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    public function index(HomeDeliveryService $delivery, MarketplaceSourceService $sources): View
    {
        $cart = session('cart', []);
        $productIds = array_keys($cart);

        $products = Product::query()
            ->active()
            ->with('category', 'approvedSupplierOffers.supplier')
            ->whereIn('id', $productIds)
            ->get()
            ->map(function (Product $product) use ($cart, $sources): ?Product {
                $offerId = session('cart_sources.'.$product->id);
                try {
                    $source = $sources->source($product, $offerId ? (int) $offerId : null);
                } catch (ValidationException) {
                    return null;
                }
                $product->cart_quantity = min((int) ($cart[$product->id] ?? 0), $source['quantity']);
                $product->cart_source = $source;
                $product->cart_unit_price = $source['price'];
                $product->cart_line_total = $source['price'] * $product->cart_quantity;

                return $product;
            })->filter(fn (?Product $product): bool => $product !== null && $product->cart_quantity > 0)->values();

        $availableCart = $products->mapWithKeys(fn (Product $product) => [$product->id => $product->cart_quantity])->all();
        $cartNotice = null;
        if ($availableCart != $cart) {
            $cartNotice = 'Some cart items or quantities changed because stock is no longer available. Review your cart before checkout.';
            session(['cart' => $availableCart]);
            foreach (array_diff(array_keys($cart), array_keys($availableCart)) as $removedId) {
                session()->forget('cart_sources.'.$removedId);
            }
        }

        $subtotal = $products->sum('cart_line_total');
        $districts = $delivery->activeDistricts();
        $supplierFeeProfiles = $products->filter(fn ($product) => $product->cart_source['type'] === 'supplier')
            ->map(fn ($product) => $product->cart_source['offer']->supplier)
            ->unique('id')->values()->map(fn ($supplier) => [
                'district' => $supplier->district,
                'local_fee' => $supplier->local_delivery_fee,
                'other_fee' => $supplier->other_district_delivery_fee,
            ]);
        $checkoutNow = (bool) session('checkout_now', false);

        return view('website.cart.index', compact('products', 'subtotal', 'districts', 'supplierFeeProfiles', 'cartNotice', 'checkoutNow'));
    }

    public function store(Request $request, Product $product, MarketplaceSourceService $sources): RedirectResponse
    {
        abort_unless($product->is_active, 404);

        $source = $sources->source($product, $request->integer('supplier_offer_id') ?: null);

        $data = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:'.$source['quantity']],
            'supplier_offer_id' => ['nullable', 'integer'],
            'checkout' => ['nullable', 'in:1'],
        ]);
        $quantity = (int) ($data['quantity'] ?? 1);

        $cart = session('cart', []);
        $selectedOfferId = $source['offer']?->id;
        $previousOfferId = session('cart_sources.'.$product->id);
        $sameSource = (string) ($previousOfferId ?? '') === (string) ($selectedOfferId ?? '');
        $cart[$product->id] = min($source['quantity'], ($sameSource ? ($cart[$product->id] ?? 0) : 0) + $quantity);

        session(['cart' => $cart]);
        session(['cart_sources.'.$product->id => $selectedOfferId]);

        if (($data['checkout'] ?? null) === '1') {
            session(['checkout_now' => true]);
            return redirect()->route('website.cart.index')->withFragment('order-details')
                ->with('status', "{$product->name} added. Enter your details to complete checkout.");
        }

        return back()->with('cart_added', "{$product->name} added to cart.");
    }

    public function update(Request $request, Product $product, MarketplaceSourceService $sources): RedirectResponse
    {
        $source = $sources->source($product, session('cart_sources.'.$product->id));
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:'.$source['quantity']],
        ]);

        $cart = session('cart', []);
        $cart[$product->id] = (int) $data['quantity'];

        session(['cart' => $cart]);

        return back()->with('status', "{$product->name} quantity updated.");
    }

    public function submit(Request $request, HomeDeliveryService $delivery, OrderNotificationService $notifications): RedirectResponse
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return back()->withErrors(['cart' => 'Add at least one product before submitting your cart.']);
        }

        $data = $request->validate([
            'parent_name' => ['required', 'string', 'max:160'],
            'phone' => ['required', 'string', 'min:7', 'max:40', 'regex:/^[0-9+\\s().-]+$/', new UgandaMobileMoneyNumber],
            'email' => ['required', 'email', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'checkout_method' => ['nullable', 'in:momo,cod,quotation'],
        ] + $delivery->validationRules());
        $data['email'] = Str::lower(trim($data['email']));

        $data = $delivery->applyTo($data);
        $data['phone'] = UgandaMobileMoneyNumber::normalize($data['phone']);
        $products = Product::query()
            ->active()
            ->with('approvedSupplierOffers.supplier')
            ->whereIn('id', array_keys($cart))
            ->get();

        if ($products->count() !== count($cart)) {
            return redirect()->route('website.cart.index')
                ->withErrors(['cart' => 'Some cart items are no longer available. Review your cart and try again.']);
        }

        $sourceService = app(MarketplaceSourceService::class);
        $items = $products->map(function (Product $product) use ($cart, $sourceService): array {
            $quantity = (int) ($cart[$product->id] ?? 0);
            $source = $sourceService->source($product, session('cart_sources.'.$product->id));
            $unitPrice = (int) $source['price'];

            return [
                'product_id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'unit_cost' => (int) ($source['offer']?->supplier_price ?? $product->cost_price),
                'unit_price' => $unitPrice,
                'fulfilment_source' => $source['type'],
                'supplier_offer_id' => $source['offer']?->id,
                'supplier_id' => $source['offer']?->supplier_id,
                'source_label' => $source['label'],
                'quantity' => $quantity,
                'line_total' => $unitPrice * $quantity,
            ];
        })->filter(fn (array $item): bool => $item['quantity'] > 0)->values();

        if ($items->isEmpty()) {
            return back()->withErrors(['cart' => 'The products in your cart are no longer available.']);
        }

        foreach ($items as $item) {
            $product = $products->firstWhere('id', $item['product_id']);

            $available = $item['fulfilment_source'] === 'supplier'
                ? (int) $product?->approvedSupplierOffers->firstWhere('id', $item['supplier_offer_id'])?->quantity_available
                : (int) $product?->stock_quantity;

            if (! $product || $available < $item['quantity']) {
                return back()->withErrors(['cart' => "{$item['name']} is no longer available in the selected quantity. Please review your cart and try again."]);
            }
        }

        $supplierIds = $items->where('fulfilment_source', 'supplier')->pluck('supplier_id')->unique();
        $destinationDistrict = \App\Models\District::find($data['district_id']);
        $supplierDeliveryFee = \App\Models\Supplier::whereIn('id', $supplierIds)->get()->sum(
            fn ($supplier) => strcasecmp((string) $supplier->district, (string) $destinationDistrict?->name) === 0
                ? $supplier->local_delivery_fee
                : $supplier->other_district_delivery_fee
        );
        $data['delivery_fee'] = (int) $data['delivery_fee'] + $supplierDeliveryFee;

        $itemsSubtotal = $items->sum('line_total');

        $method = $data['checkout_method'] ?? 'momo';
        $shoppingList = DB::transaction(function () use ($data, $items, $itemsSubtotal, $method): ShoppingList {
            $shoppingList = ShoppingList::create($data + [
                // Guest checkout remains open; only link orders directly when a customer account is signed in.
                'customer_user_id' => auth()->user()?->hasRole('customer') ? auth()->id() : null,
                'source' => ShoppingList::SOURCE_CART,
                'reference' => ShoppingList::nextReference(),
                'cart_items' => $items->all(),
                'items_subtotal' => $itemsSubtotal,
                'estimated_total' => $itemsSubtotal + $data['delivery_fee'],
                'checkout_method' => $method,
                'payment_provider' => $method === 'momo' ? 'mobile_money' : ($method === 'cod' ? 'cash_on_delivery' : null),
                'status' => $method === 'quotation' ? ShoppingList::STATUS_PENDING : ShoppingList::STATUS_QUOTED,
                'payment_status' => ShoppingList::PAYMENT_UNPAID,
                'reviewed_at' => $method === 'quotation' ? null : now(),
            ]);

            $shoppingList->lineItems()->createMany($items->map(fn (array $item): array => [
                'product_id' => $item['product_id'],
                'supplier_offer_id' => $item['supplier_offer_id'],
                'supplier_id' => $item['supplier_id'],
                'fulfilment_source' => $item['fulfilment_source'],
                'product_name' => $item['name'],
                'sku' => $item['sku'],
                'quantity' => $item['quantity'],
                'unit_cost' => $item['unit_cost'],
                'unit_price' => $item['unit_price'],
                'line_total' => $item['line_total'],
                'cost_total' => 0,
                'profit_total' => 0,
            ])->all());

            return $shoppingList;
        });

        session()->forget('cart');
        session()->forget('cart_sources');
        session()->forget('checkout_now');
        InvoiceAccess::grant($shoppingList);
        $notifications->orderReceived($shoppingList);

        $message = match ($method) {
            'momo' => 'Order placed. Use the Mobile Money instructions on the order page; payment remains pending until our team verifies it.',
            'cod' => 'Order placed for Cash on Delivery. Pay the delivery team when your order arrives.',
            default => 'Quotation requested. Our team will review your items and contact you with the confirmed quote.',
        };

        return redirect()
            ->route('website.quote.show', $shoppingList->reference)
            ->with('status', $message);
    }

    public function quote(string $reference): View
    {
        $shoppingList = ShoppingList::with('assignedDriver', 'school.district', 'lineItems')->where('reference', $reference)->firstOrFail();
        InvoiceAccess::check($shoppingList);

        return view('website.quote', compact('shoppingList'));
    }

    public function emailAccess(string $reference): RedirectResponse
    {
        $shoppingList = ShoppingList::where('reference', $reference)->firstOrFail();
        abort_if($shoppingList->customer_user_id !== null, 404);

        InvoiceAccess::grant($shoppingList);

        return redirect()->route('website.quote.show', $shoppingList->reference);
    }

    public function pay(Request $request, string $reference, InventoryService $inventory, SupplierSaleService $supplierSales, DemoPaymentService $demoPayments): RedirectResponse
    {
        $shoppingList = ShoppingList::where('reference', $reference)->firstOrFail();
        InvoiceAccess::check($shoppingList);

        abort_unless($shoppingList->status === ShoppingList::STATUS_QUOTED
            && $shoppingList->payment_status !== ShoppingList::PAYMENT_PAID
            && $shoppingList->estimated_total > 0, 404);

        $request->validate(['confirm_items' => ['accepted']]);

        // Demo mode uses the same inventory/profit workflow; live checkout requires an explicitly enabled provider.
        if (PaymentMode::demoEnabled()) {
            $demoPayments->pay($shoppingList);

            return redirect()->route('website.quote.show', $shoppingList->reference)
                ->with('status', 'Demo payment completed. No money was collected.');
        }

        if (config('services.online_payment_provider', 'pesapal') !== 'flutterwave') {
            return back()->withErrors(['payment' => 'Online checkout is not available yet because merchant setup is still pending. Your order is saved and no payment was taken.']);
        }

        $inventory->ensureInvoiceHasDisplayStock($shoppingList);
        $supplierSales->ensureStock($shoppingList);

        $secretKey = config('services.flutterwave.secret_key');

        if (! $secretKey) {
            return back()->withErrors(['payment' => 'Flutterwave checkout is not connected yet. Add the Flutterwave secret key, then this invoice can be paid online.']);
        }

        $txRef = $shoppingList->reference.'-'.Str::upper(Str::random(12));
        $attempt = $shoppingList->paymentAttempts()->create([
            'tx_ref' => $txRef,
            'amount' => $shoppingList->estimated_total,
            'currency' => 'UGX',
            'status' => 'initiated',
        ]);
        try {
            $response = Http::withToken($secretKey)
                ->acceptJson()->timeout(20)
                ->post('https://api.flutterwave.com/v3/payments', [
                'tx_ref' => $txRef,
                'amount' => $shoppingList->estimated_total,
                'currency' => 'UGX',
                'redirect_url' => route('website.payments.flutterwave.callback'),
                'customer' => [
                    'email' => $this->customerEmail($shoppingList),
                    'name' => $shoppingList->parent_name,
                    'phonenumber' => $shoppingList->phone,
                ],
                'customizations' => [
                    'title' => 'AddSecurity Limited order '.$shoppingList->reference,
                    'description' => 'AddTech and AddSecurity Systems products with home delivery.',
                ],
                'meta' => [
                    'shopping_list_id' => $shoppingList->id,
                    'reference' => $shoppingList->reference,
                ],
                ]);
        } catch (ConnectionException $exception) {
            report($exception);
            $attempt->update(['status' => 'failed']);
            return back()->withErrors(['payment' => 'Checkout is temporarily unavailable. Please try again.']);
        }

        $checkoutUrl = $response->json('data.link');

        if (! $response->successful() || ! $checkoutUrl) {
            $attempt->update(['status' => 'failed']);
            return back()->withErrors(['payment' => 'Flutterwave could not start checkout. Please try again or contact AddSecurity Limited.']);
        }

        $attempt->update(['checkout_url' => $checkoutUrl]);

        $shoppingList->update([
            'payment_status' => ShoppingList::PAYMENT_PENDING,
            'payment_provider' => 'flutterwave',
            'payment_reference' => $txRef,
        ]);

        return redirect()->away($checkoutUrl);
    }

    public function flutterwaveCallback(Request $request, FlutterwavePaymentService $payments): RedirectResponse
    {
        $txRef = (string) $request->query('tx_ref');
        $transactionId = (string) $request->query('transaction_id');

        abort_if($txRef === '', 404);

        $attempt = $payments->attempt($txRef);
        $shoppingList = $attempt->shoppingList;

        if ($request->query('status') !== 'successful' || $transactionId === '') {
            $payments->markFailed($attempt);
            return redirect()
                ->route('website.quote.show', $shoppingList->reference)
                ->withErrors(['payment' => 'The payment was not completed. You can try again from this invoice.']);
        }

        if (! $payments->verifyAndRecord($attempt, $transactionId)) {
            return redirect()
                ->route('website.quote.show', $shoppingList->reference)
                ->withErrors(['payment' => 'Flutterwave payment verification failed. Please contact AddSecurity Limited if money was deducted.']);
        }

        return redirect()
            ->route('website.quote.show', $shoppingList->reference)
            ->with('status', $shoppingList->fresh()->payment_exception
                ? 'Your payment update needs review. Please check the order status or contact AddSecurity Limited.'
                : 'Payment received. AddSecurity Limited can now begin fulfilment.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $cart = session('cart', []);
        unset($cart[$product->id]);
        session()->forget('cart_sources.'.$product->id);

        session(['cart' => $cart]);

        return back()->with('status', "{$product->name} removed from cart.");
    }

    private function customerEmail(ShoppingList $shoppingList): string
    {
        if ($shoppingList->email && filter_var($shoppingList->email, FILTER_VALIDATE_EMAIL)) {
            return $shoppingList->email;
        }

        return 'order-'.$shoppingList->id.'@addsecurity.local';
    }
}
