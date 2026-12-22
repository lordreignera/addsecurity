<?php

namespace Tests\Feature;

use App\Models\District;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ShoppingList;
use App\Models\Supplier;
use App\Models\SupplierOffer;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Mail\Events\MessageSent;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class WebsiteProductFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_price_sort_uses_the_price_shown_for_supplier_stock(): void
    {
        $owned = Product::create(['name' => 'Own stock', 'slug' => 'own-stock', 'sku' => 'OWN-1', 'price' => 3000, 'stock_quantity' => 2, 'is_active' => true]);
        $supplied = Product::create(['name' => 'Supplier stock', 'slug' => 'supplier-stock', 'sku' => 'SUP-1', 'price' => 1000, 'is_active' => true]);
        $supplier = Supplier::create(['business_name' => 'Book supplier', 'is_approved' => true, 'is_active' => true]);
        SupplierOffer::create([
            'supplier_id' => $supplier->id, 'product_id' => $supplied->id,
            'submitted_name' => $supplied->name, 'supplier_price' => 4000,
            'customer_price' => 5000, 'quantity_submitted' => 2,
            'quantity_available' => 2, 'status' => SupplierOffer::STATUS_APPROVED,
            'direct_fulfilment' => true,
        ]);

        $this->get(route('website.products.index', ['sort' => 'price_low']))
            ->assertOk()->assertSeeInOrder([$owned->name, $supplied->name]);
    }

    public function test_product_catalogue_uses_mobile_sized_filters_and_purchase_controls(): void
    {
        Product::create([
            'name' => 'Mobile test exercise book',
            'slug' => 'mobile-test-exercise-book',
            'sku' => 'MOBILE-BOOK-1',
            'price' => 2500,
            'stock_quantity' => 10,
            'is_active' => true,
        ]);

        $this->get(route('website.products.index'))
            ->assertOk()
            ->assertSee('min-h-11 min-w-0', false)
            ->assertSee('grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4 2xl:grid-cols-6', false)
            ->assertSee('aria-label="Add ', false)
            ->assertSee('View product details')
            ->assertSee('Checkout');
    }

    public function test_homepage_displays_featured_admin_products(): void
    {
        $category = ProductCategory::create([
            'name' => 'Stationery',
            'slug' => 'stationery',
            'is_active' => true,
        ]);

        Product::create([
            'product_category_id' => $category->id,
            'name' => 'Ugandan Exercise Book 96 Pages',
            'slug' => 'ugandan-exercise-book-96-pages',
            'sku' => 'TEST-EX96',
            'price' => 2500,
            'stock_quantity' => 40,
            'image_path' => 'products/test/exercise-book-96.svg',
            'is_active' => true,
            'is_featured' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('name="session-heartbeat-url" content="/session/heartbeat"', false)
            ->assertSee('Explore AddTech and security products')
            ->assertSee('Ugandan Exercise Book 96 Pages')
            ->assertSee('UGX 2,500')
            ->assertDontSee('40 available')
            ->assertSee('View all products')
            ->assertSee('Shop by Category')
            ->assertSee(route('website.products.index'), false)
            ->assertSee('Account')
            ->assertSee(route('login'))
            ->assertSee('Send assessment request');
    }

    public function test_product_search_displays_matching_products(): void
    {
        $category = ProductCategory::create([
            'name' => 'Shoes',
            'slug' => 'shoes',
            'is_active' => true,
        ]);

        Product::create([
            'product_category_id' => $category->id,
            'name' => 'Black Leather School Shoes',
            'slug' => 'black-leather-school-shoes',
            'sku' => 'TEST-SHOES',
            'price' => 45000,
            'stock_quantity' => 12,
            'image_path' => 'products/test/black-school-shoes.svg',
            'is_active' => true,
            'is_featured' => true,
        ]);

        $this->get('/products?search=shoes')
            ->assertOk()
            ->assertSee('Black Leather School Shoes')
            ->assertSee('UGX 45,000');
    }

    public function test_live_suggestions_include_only_active_matching_products(): void
    {
        Product::create(['name' => 'Black School Shoes', 'slug' => 'black-school-shoes', 'sku' => 'SHOES-1', 'price' => 45000, 'stock_quantity' => 2, 'is_active' => true]);
        Product::create(['name' => 'Old School Shoes', 'slug' => 'old-school-shoes', 'sku' => 'SHOES-2', 'price' => 30000, 'stock_quantity' => 0, 'is_active' => false]);

        $this->getJson(route('website.products.suggest', ['search' => 'shoes']))
            ->assertOk()
            ->assertJsonCount(1, 'products')
            ->assertJsonPath('products.0.name', 'Black School Shoes')
            ->assertJsonPath('products.0.in_stock', true)
            ->assertJsonPath('products.0.cart_url', route('website.cart.store', ['product' => 'black-school-shoes']));
    }

    public function test_live_suggestions_work_from_a_single_typed_character_and_clear_returns_no_suggestions(): void
    {
        Product::create(['name' => 'Biometric Access Reader', 'slug' => 'biometric-access-reader', 'sku' => 'AS-BIOMETRIC', 'price' => 0, 'is_active' => true]);

        $this->getJson(route('website.products.suggest', ['search' => 'b']))
            ->assertOk()
            ->assertJsonPath('products.0.name', 'Biometric Access Reader');

        $this->getJson(route('website.products.suggest', ['search' => '']))
            ->assertOk()
            ->assertExactJson(['products' => []]);
    }

    public function test_product_catalogue_can_sort_by_lowest_price(): void
    {
        Product::create([
            'name' => 'Premium School Bag',
            'slug' => 'premium-school-bag',
            'sku' => 'TEST-PREMIUM-BAG',
            'price' => 90000,
            'stock_quantity' => 10,
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Budget Exercise Book',
            'slug' => 'budget-exercise-book',
            'sku' => 'TEST-BUDGET-BOOK',
            'price' => 2500,
            'stock_quantity' => 10,
            'is_active' => true,
        ]);

        $response = $this->get('/products?sort=price_low')
            ->assertOk()
            ->assertSee('Shop AddTech technology and AddSecurity Systems products')
            ->assertSee('Departments');

        $this->assertStringContainsString('Budget Exercise Book', $response->getContent());
        $this->assertLessThan(
            strpos($response->getContent(), 'Premium School Bag'),
            strpos($response->getContent(), 'Budget Exercise Book')
        );
    }

    public function test_search_combines_with_selected_category_filter(): void
    {
        $bags = ProductCategory::create([
            'name' => 'Bags',
            'slug' => 'bags',
            'is_active' => true,
        ]);
        ProductCategory::create([
            'name' => 'Bedding and Linen',
            'slug' => 'bedding-and-linen',
            'is_active' => true,
        ]);

        Product::create([
            'product_category_id' => $bags->id,
            'name' => 'Blue School Backpack',
            'slug' => 'blue-school-backpack',
            'sku' => 'EDK260900100',
            'price' => 60000,
            'stock_quantity' => 10,
            'image_path' => 'products/test/blue-school-bag.svg',
            'is_active' => true,
            'is_featured' => true,
        ]);

        $this->get('/products?search=bags&category=bedding-and-linen')
            ->assertOk()
            ->assertDontSee('Blue School Backpack')
            ->assertSee('No products match this search.');

        $this->get('/products?search=bags')
            ->assertOk()
            ->assertSee('Blue School Backpack');
    }

    public function test_customer_can_add_product_to_session_cart(): void
    {
        $product = Product::create([
            'name' => 'Blue School Bag',
            'slug' => 'blue-school-bag',
            'sku' => 'TEST-BAG',
            'price' => 60000,
            'stock_quantity' => 10,
            'image_path' => 'products/test/blue-school-bag.svg',
            'is_active' => true,
            'is_featured' => true,
        ]);

        $this->post(route('website.cart.store', $product))
            ->assertSessionHas('cart.'.$product->id, 1)
            ->assertSessionHas('cart_added');

        $this->get(route('website.products.index'))
            ->assertOk()
            ->assertSee('Checkout')
            ->assertSee(route('website.cart.index'), false);

        $this->get(route('website.cart.index'))
            ->assertOk()
            ->assertSee('Blue School Bag')
            ->assertSee('UGX 60,000')
            ->assertSee('Checkout as a guest')
            ->assertSee('name="email"', false);
    }

    public function test_checkout_button_adds_product_and_opens_cart_details(): void
    {
        $product = Product::create([
            'name' => 'Canvas School Shoes', 'slug' => 'canvas-school-shoes',
            'sku' => 'SHOES-CANVAS', 'price' => 35000,
            'stock_quantity' => 5, 'is_active' => true,
        ]);

        $this->get(route('website.products.show', $product))
            ->assertOk()
            ->assertSee('name="checkout" value="1"', false);

        $this->post(route('website.cart.store', $product), ['quantity' => 2, 'checkout' => '1'])
            ->assertRedirect(route('website.cart.index').'#order-details')
            ->assertSessionHas('cart.'.$product->id, 2);

        $this->get(route('website.cart.index'))
            ->assertOk()
            ->assertSee('Canvas School Shoes')
            ->assertSee('Delivery fee')
            ->assertSee('Checkout as a guest');
    }

    public function test_switching_fulfilment_source_replaces_the_old_cart_quantity(): void
    {
        $product = Product::create([
            'name' => 'School Bag', 'slug' => 'school-bag-sources',
            'sku' => 'BAG-SOURCES', 'price' => 60000,
            'stock_quantity' => 5, 'is_active' => true,
        ]);
        $supplier = Supplier::create([
            'business_name' => 'Bag Supplier', 'is_approved' => true, 'is_active' => true,
        ]);
        $offer = SupplierOffer::create([
            'supplier_id' => $supplier->id, 'product_id' => $product->id,
            'submitted_name' => $product->name, 'supplier_price' => 40000,
            'customer_price' => 55000, 'quantity_submitted' => 4,
            'quantity_available' => 4, 'status' => SupplierOffer::STATUS_APPROVED,
            'direct_fulfilment' => true,
        ]);

        $this->post(route('website.cart.store', $product), ['quantity' => 3])
            ->assertSessionHas('cart.'.$product->id, 3);
        $this->post(route('website.cart.store', $product), [
            'quantity' => 1, 'supplier_offer_id' => $offer->id,
        ])->assertSessionHas('cart.'.$product->id, 1)
            ->assertSessionHas('cart_sources.'.$product->id, $offer->id);
        $this->post(route('website.cart.store', $product), [
            'quantity' => 1, 'supplier_offer_id' => $offer->id,
        ])->assertSessionHas('cart.'.$product->id, 2);
        $this->post(route('website.cart.store', $product), ['quantity' => 1])
            ->assertSessionHas('cart.'.$product->id, 1);
    }

    public function test_cart_removes_unavailable_items_and_reduces_quantity_to_live_stock(): void
    {
        $available = Product::create([
            'name' => 'Available Book', 'slug' => 'available-book-cart',
            'sku' => 'BOOK-CART', 'price' => 5000, 'stock_quantity' => 2,
            'is_active' => true,
        ]);
        $archived = Product::create([
            'name' => 'Archived Bag', 'slug' => 'archived-bag-cart',
            'sku' => 'BAG-ARCHIVED', 'price' => 10000,
            'stock_quantity' => 3, 'is_active' => false,
        ]);

        $this->withSession(['cart' => [$available->id => 4, $archived->id => 1]])
            ->get(route('website.cart.index'))
            ->assertOk()
            ->assertSee('Available Book')
            ->assertDontSee('Archived Bag')
            ->assertSee('Some cart items or quantities changed')
            ->assertSessionHas('cart.'.$available->id, 2)
            ->assertSessionMissing('cart.'.$archived->id);
    }

    public function test_checkout_requires_a_home_delivery_location(): void
    {
        $district = District::create(['name' => 'Kampala', 'slug' => 'kampala', 'is_active' => true]);
        $product = Product::create([
            'name' => 'Home Alarm', 'slug' => 'home-alarm',
            'sku' => 'ALARM-HOME', 'price' => 5000,
            'stock_quantity' => 2, 'is_active' => true,
        ]);
        $this->post(route('website.cart.store', $product), ['quantity' => 1]);
        $this->post(route('website.cart.submit'), [
            'parent_name' => 'Home Customer', 'phone' => '0700000001',
            'email' => 'home.customer@example.test',
            'district_id' => $district->id,
            'delivery_preference' => 'home',
        ])->assertSessionHasErrors('delivery_location');

        $this->post(route('website.cart.submit'), [
            'parent_name' => 'Home Customer', 'phone' => '0700000001',
            'email' => 'home.customer@example.test',
            'district_id' => $district->id,
            'delivery_location' => 'Kampala, Ntinda, Plot 12',
            'delivery_preference' => 'home',
        ])->assertRedirect();

        $invoice = ShoppingList::firstOrFail();
        $this->assertNull($invoice->customer_user_id);
        $this->assertSame('Kampala, Ntinda, Plot 12', $invoice->delivery_location);
        $this->assertSame(0, $invoice->delivery_fee);
    }

    public function test_guest_checkout_requires_a_uganda_mobile_money_number(): void
    {
        $product = Product::create([
            'name' => 'Mobile Money Book', 'slug' => 'mobile-money-book',
            'sku' => 'BOOK-MOMO', 'price' => 5000,
            'stock_quantity' => 2, 'is_active' => true,
        ]);
        $this->post(route('website.cart.store', $product), ['quantity' => 1]);
        $this->post(route('website.cart.submit'), [
            'parent_name' => 'Guest Buyer',
            'phone' => '+256700000001',
            'delivery_preference' => 'pickup',
        ])->assertSessionHasErrors('email');

        $this->post(route('website.cart.submit'), [
            'parent_name' => 'Guest Buyer',
            'phone' => '1234567',
            'email' => 'guest.buyer@example.test',
            'delivery_preference' => 'pickup',
        ])->assertSessionHasErrors('phone');

        $this->assertDatabaseCount('shopping_lists', 0);
    }

    public function test_cart_checkout_creates_a_payable_invoice_without_staff_quotation(): void
    {
        $district = District::create([
            'name' => 'Wakiso',
            'slug' => 'wakiso',
            'is_active' => true,
        ]);

        $product = Product::create([
            'name' => 'Security Camera',
            'slug' => 'security-camera',
            'sku' => 'TEST-CAMERA',
            'price' => 60000,
            'stock_quantity' => 10,
            'is_active' => true,
        ]);

        $this->post(route('website.cart.store', $product), ['quantity' => 1]);
        $customer = $this->customer();
        $this->actingAs($customer);

        $this->post(route('website.cart.submit'), [
            'parent_name' => 'Norah A.',
            'phone' => '+256700123456',
            'email' => 'norah@example.test',
            'delivery_preference' => 'home',
            'district_id' => $district->id,
            'delivery_location' => 'Wakiso, Gayaza, House 8',
        ])->assertRedirect();

        $invoice = ShoppingList::firstOrFail();

        $this->assertSame(ShoppingList::STATUS_QUOTED, $invoice->status);
        $this->assertSame('momo', $invoice->checkout_method);
        $this->assertSame('+256700123456', $invoice->phone);
        $this->assertSame(ShoppingList::PAYMENT_UNPAID, $invoice->payment_status);
        $this->assertNull($invoice->school_id);
        $this->assertSame($district->id, $invoice->district_id);
        $this->assertSame(60000, $invoice->items_subtotal);
        $this->assertSame(0, $invoice->delivery_fee);
        $this->assertSame(60000, $invoice->estimated_total);
        $this->assertNotNull($invoice->reviewed_at);
        $this->assertSame($customer->id, $invoice->customer_user_id);

        $this->get(route('website.quote.show', $invoice->reference))
            ->assertOk()
            ->assertSee('Wakiso, Gayaza, House 8')
            ->assertSee('Home delivery fee')
            ->assertSee('UGX 60,000')
            ->assertSee('Review your payment');
    }

    public function test_cash_on_delivery_creates_an_unpaid_order_with_collection_instructions(): void
    {
        $district = District::create(['name' => 'Kampala', 'slug' => 'kampala', 'is_active' => true]);
        $product = Product::create([
            'name' => 'Door Access Reader', 'slug' => 'door-access-reader', 'sku' => 'ACCESS-1',
            'price' => 75000, 'stock_quantity' => 2, 'is_active' => true,
        ]);
        $this->post(route('website.cart.store', $product), ['quantity' => 1]);
        $this->post(route('website.cart.submit'), [
            'parent_name' => 'COD Customer', 'phone' => '0700000001',
            'email' => 'cod@example.test', 'delivery_preference' => 'home',
            'district_id' => $district->id, 'delivery_location' => 'Kampala, Ntinda',
            'checkout_method' => 'cod',
        ])->assertRedirect();

        $order = ShoppingList::firstOrFail();
        $this->assertSame('cod', $order->checkout_method);
        $this->assertSame(ShoppingList::PAYMENT_UNPAID, $order->payment_status);
        $this->get(route('website.quote.show', $order->reference))
            ->assertOk()
            ->assertSee('Cash on Delivery')
            ->assertSee('Pay the delivery team');
    }

    public function test_quotation_request_waits_in_staff_queue_without_claiming_payment_is_due(): void
    {
        $district = District::create(['name' => 'Kampala', 'slug' => 'kampala', 'is_active' => true]);
        $product = Product::create([
            'name' => 'Perimeter Alarm', 'slug' => 'perimeter-alarm', 'sku' => 'ALARM-2',
            'price' => 99000, 'stock_quantity' => 2, 'is_active' => true,
        ]);
        $this->post(route('website.cart.store', $product), ['quantity' => 1]);
        $this->post(route('website.cart.submit'), [
            'parent_name' => 'Quote Customer', 'phone' => '0700000002',
            'email' => 'quote@example.test', 'delivery_preference' => 'home',
            'district_id' => $district->id, 'delivery_location' => 'Kampala, Ntinda',
            'checkout_method' => 'quotation',
        ])->assertRedirect();

        $order = ShoppingList::firstOrFail();
        $this->assertSame(ShoppingList::STATUS_PENDING, $order->status);
        $this->assertSame('quotation', $order->checkout_method);
        $this->assertNull($order->reviewed_at);
        $this->get(route('website.quote.show', $order->reference))
            ->assertOk()
            ->assertSee('Quotation requested')
            ->assertSee('No payment is due yet');
    }

    public function test_cart_supports_legacy_public_product_image_paths(): void
    {
        $product = Product::create([
            'name' => 'Files and Folders Assortment',
            'slug' => 'files-and-folders-assortment',
            'sku' => 'TEST-FILES',
            'price' => 10000,
            'stock_quantity' => 10,
            'image_path' => '/images/products/files-and-folders.jpg',
            'is_active' => true,
        ]);

        $this->post(route('website.cart.store', $product));

        $this->get(route('website.cart.index'))
            ->assertOk()
            ->assertSee('/images/products/files-and-folders.jpg', false);
    }

    public function test_product_image_url_falls_back_to_seed_disk_for_missing_public_image(): void
    {
        Storage::fake('s3');
        config([
            'filesystems.product_images_disk' => 's3',
            'filesystems.disks.s3.url' => 'https://cdn.addsecurity.test',
        ]);

        Storage::disk('s3')->put('products/seed/cloud-only-product.png', 'image');

        $product = Product::create([
            'name' => 'Cloud Only Product',
            'slug' => 'cloud-only-product',
            'sku' => 'TEST-CLOUD',
            'price' => 10000,
            'stock_quantity' => 10,
            'image_path' => '/images/products/cloud-only-product.png',
            'is_active' => true,
        ]);

        $this->assertStringContainsString('/products/seed/cloud-only-product.png', $product->image_url);
    }

    public function test_legacy_application_pages_direct_visitors_to_contact(): void
    {
        $this->get(route('website.upload-list'))
            ->assertRedirect('/#contact');

        $this->actingAs($this->customer())->get(route('website.upload-list'))
            ->assertRedirect('/#contact');

        $this->get(route('website.suppliers'))
            ->assertRedirect('/#contact');

        $this->get(route('website.track-order'))
            ->assertOk()
            ->assertSee('All your orders, in one place.')
            ->assertSee('Open my orders');
    }

    public function test_phone_number_alone_cannot_open_an_order_before_otp_is_available(): void
    {
        $invoice = ShoppingList::create([
            'parent_name' => 'Norah A.',
            'phone' => '+256700123456',
            'email' => 'norah@example.test',
            'delivery_preference' => 'school',
            'status' => ShoppingList::STATUS_QUOTED,
        ]);

        $this->get(route('website.quote.show', $invoice->reference))->assertNotFound();

        $this->post('/track-order', [
            'reference' => strtolower($invoice->reference),
            'contact' => '0700123456',
        ])->assertMethodNotAllowed();

        $this->withSession(['invoice_access.'.$invoice->id => true])
            ->get(route('website.quote.show', $invoice->reference))
            ->assertOk();
    }

    public function test_customer_registration_creates_a_customer_workspace_account(): void
    {
        Notification::fake();

        $this->get(route('customer.register'))
            ->assertOk()
            ->assertSee('data-password-target="password"', false)
            ->assertSee('data-password-target="password_confirmation"', false)
            ->assertSee('At least 8 characters');

        $this->post(route('customer.register.store'), [
            'name' => 'Amina Buyer',
            'email' => 'AMINA@example.test',
            'password' => 'Abc123!',
            'password_confirmation' => 'Abc123!',
        ])->assertSessionHasErrors('password');

        $this->post(route('customer.register.store'), [
            'name' => 'Amina Buyer',
            'email' => 'AMINA@example.test',
            'password' => 'Abcd123!',
            'password_confirmation' => 'Abcd123!',
        ])->assertRedirect(route('verification.notice'));

        $customer = User::where('email', 'amina@example.test')->firstOrFail();
        $this->assertTrue($customer->hasRole('customer'));
        $this->assertFalse($customer->hasVerifiedEmail());
        $this->assertSame([], $customer->getAllPermissions()->pluck('name')->all());

        Notification::assertSentTo($customer, VerifyEmail::class);
        $this->get(route('customer.dashboard'))->assertRedirect(route('verification.notice'));

        $customer->markEmailAsVerified();
        $this->actingAs($customer->fresh())
            ->get(route('customer.dashboard'))
            ->assertOk()
            ->assertSee('My orders');
    }

    public function test_customer_registration_sends_a_signed_verification_email_to_the_registered_address(): void
    {
        $sentMessages = [];
        Event::listen(MessageSent::class, function (MessageSent $event) use (&$sentMessages): void {
            $sentMessages[] = $event->message;
        });

        $this->post(route('customer.register.store'), [
            'name' => 'Amina Buyer',
            'email' => 'AMINA@example.test',
            'password' => 'Abcd123!',
            'password_confirmation' => 'Abcd123!',
        ])->assertRedirect(route('verification.notice'))
            ->assertSessionHas('status', fn (string $status): bool => str_contains($status, 'We sent a verification link'));

        $customer = User::where('email', 'amina@example.test')->firstOrFail();

        $this->assertCount(1, $sentMessages, 'Expected registration to send a verification email.');
        $sentMessage = $sentMessages[0];
        $this->assertSame('Verify your AddSecurity Limited email address', $sentMessage->getSubject());
        $this->assertSame([$customer->email], array_map(
            fn ($address): string => $address->getAddress(),
            $sentMessage->getTo(),
        ));

        $this->assertSame(1, preg_match(
            '#href="([^"]*/email/verify/'.$customer->id.'/[a-f0-9]{40}\\?expires=\\d+&(?:amp;)?signature=[a-f0-9]+)"#',
            $sentMessage->getHtmlBody(),
            $matches,
        ));

        $verificationUrl = html_entity_decode($matches[1], ENT_QUOTES | ENT_HTML5);
        $this->assertTrue(URL::hasValidSignature(HttpRequest::create($verificationUrl)));

        $this->get(route('verification.notice'))->assertOk();
        $this->post(route('verification.send'))
            ->assertRedirect(route('verification.notice'))
            ->assertSessionHas('status', 'verification-link-sent');
        $this->assertCount(2, $sentMessages, 'Expected the resend action to send a new verification email.');
    }

    public function test_customer_dashboard_and_order_access_are_scoped_to_the_signed_in_account(): void
    {
        $customer = $this->customer();
        $otherCustomer = $this->customer();
        $ownOrder = ShoppingList::create([
            'customer_user_id' => $customer->id,
            'parent_name' => 'Buyer One', 'phone' => '+256700123456',
            'delivery_preference' => 'pickup', 'status' => ShoppingList::STATUS_QUOTED,
        ]);
        $otherOrder = ShoppingList::create([
            'customer_user_id' => $otherCustomer->id,
            'parent_name' => 'Buyer Two', 'phone' => '+256700654321',
            'delivery_preference' => 'pickup', 'status' => ShoppingList::STATUS_QUOTED,
        ]);

        $this->actingAs($customer)
            ->get(route('customer.dashboard'))
            ->assertOk()
            ->assertSee('data-push-notifications', false)
            ->assertSee($ownOrder->reference)
            ->assertDontSee($otherOrder->reference);

        $this->get(route('website.quote.show', $ownOrder->reference))->assertOk();
        $this->get(route('website.quote.show', $otherOrder->reference))->assertNotFound();
    }

    public function test_guest_can_place_order_and_claim_it_after_verifying_the_order_email(): void
    {
        Mail::fake();
        Notification::fake();
        $district = District::create(['name' => 'Kampala', 'slug' => 'kampala', 'is_active' => true]);

        $product = Product::create([
            'name' => 'Account Checkout Book', 'slug' => 'account-checkout-book',
            'sku' => 'ACCOUNT-BOOK', 'price' => 5000, 'stock_quantity' => 2,
            'is_active' => true,
        ]);

        $this->post(route('website.cart.store', $product), ['quantity' => 1]);
        $this->withSession(['checkout_now' => true])
            ->get(route('website.cart.index'))
            ->assertOk()
            ->assertSee('Checkout as a guest')
            ->assertSee('Mobile Money')
            ->assertSee('Cash on Delivery')
            ->assertSee('Request a Quotation')
            ->assertSee('Place order')
            ->assertSee('name="email"', false);

        $this->post(route('website.cart.submit'), [
            'parent_name' => 'Guest Buyer',
            'phone' => '+256700000001',
            'email' => 'CLAIM.BUYER@example.test',
            'delivery_preference' => 'home',
            'district_id' => $district->id,
            'delivery_location' => 'Kampala, Bukoto, House 4',
        ])->assertRedirect();

        $order = ShoppingList::firstOrFail();
        $this->assertSame(ShoppingList::STATUS_QUOTED, $order->status);
        $this->assertNull($order->customer_user_id);
        $this->assertSame('claim.buyer@example.test', $order->email);
        $this->get(route('website.quote.show', $order->reference))
            ->assertOk()
            ->assertSee('Review your payment')
            ->assertSee('Want to track this order later?')
            ->assertSee('c***@example.test')
            ->assertDontSee('claim.buyer@example.test')
            ->assertSee('Want to track this order later?');

        $this->post(route('customer.register.store'), [
            'name' => 'Guest Buyer',
            'email' => 'claim.buyer@example.test',
            'password' => 'CustomerPass123!',
            'password_confirmation' => 'CustomerPass123!',
        ])->assertRedirect(route('verification.notice'));

        $customer = User::where('email', 'claim.buyer@example.test')->firstOrFail();
        Notification::assertSentTo($customer, VerifyEmail::class);
        $this->assertNull($order->fresh()->customer_user_id);

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $customer->id, 'hash' => sha1($customer->email)]
        );

        $this->get($verificationUrl)->assertRedirect(route('dashboard', absolute: false).'?verified=1');
        $this->get(route('customer.dashboard'))->assertOk()->assertSee($order->reference);
        $this->assertSame($customer->id, $order->fresh()->customer_user_id);
        $this->get(route('website.quote.show', $order->reference))->assertOk();
    }

    public function test_existing_verified_customer_can_sign_in_and_claim_matching_guest_orders(): void
    {
        Role::findOrCreate('customer', 'web');
        $customer = User::factory()->create([
            'name' => 'Returning Buyer',
            'email' => 'returning.buyer@example.test',
            'password' => Hash::make('CustomerPass123!'),
        ]);
        $customer->assignRole('customer');

        $guestOrder = ShoppingList::create([
            'parent_name' => 'Returning Buyer',
            'phone' => '+256700123456',
            'email' => ' RETURNING.BUYER@EXAMPLE.TEST ',
            'delivery_preference' => 'pickup',
            'status' => ShoppingList::STATUS_QUOTED,
        ]);

        $this->post('/login', [
            'email' => $customer->email,
            'password' => 'CustomerPass123!',
        ])->assertRedirect();

        $this->get(route('customer.dashboard'))
            ->assertOk()
            ->assertSee($guestOrder->reference);

        $this->assertSame($customer->id, $guestOrder->fresh()->customer_user_id);
    }

    private function customer(): User
    {
        Role::findOrCreate('customer', 'web');

        $customer = User::factory()->create();
        $customer->assignRole('customer');

        return $customer;
    }
}
