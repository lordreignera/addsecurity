<?php

namespace Tests\Feature;

use App\Models\District;
use App\Models\Driver;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\School;
use App\Models\ShoppingList;
use App\Models\Supplier;
use App\Models\User;
use App\Mail\PartnerApplicationReceivedMail;
use App\Mail\PartnerApprovedMail;
use App\Mail\OrderReceivedMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class OnboardingAndShoppingListFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_delivery_partner_application_is_redirected_to_contact(): void
    {
        Mail::fake();
        Storage::fake('local');
        $this->post(route('website.drivers.store'), [
            'name' => 'Moses Kato',
            'phone' => '+256700000001',
            'email' => 'moses.driver@example.com',
            'password' => 'DriverPass123!',
            'password_confirmation' => 'DriverPass123!',
            'district' => 'Wakiso',
            'vehicle_type' => 'Motorcycle',
            'vehicle_registration' => 'UEX 123A',
            'verification_document' => UploadedFile::fake()->create('permit.pdf', 120, 'application/pdf'),
        ])->assertRedirect('/#contact');

        $this->assertDatabaseCount('drivers', 0);
        $this->assertDatabaseMissing('users', ['email' => 'moses.driver@example.com']);
        Mail::assertNothingSent();
    }

    public function test_guest_is_directed_to_security_assessment_instead_of_school_list_upload(): void
    {
        Mail::fake();
        Storage::fake('local');
        $this->post(route('website.upload-list.store'), [
            'parent_name' => 'Sarah N.',
            'phone' => '+256700123456',
            'email' => 'sarah@example.test',
            'delivery_preference' => 'home',
            'notes' => 'Please assess our site.',
            'shopping_list' => UploadedFile::fake()->create('school-list.pdf', 120, 'application/pdf'),
        ])->assertRedirect('/#contact')
            ->assertSessionHas('status');
        $this->assertDatabaseCount('shopping_lists', 0);
        Mail::assertNothingSent();
    }

    public function test_invoice_references_use_daily_number_sequence(): void
    {
        $first = ShoppingList::create([
            'parent_name' => 'Sarah N.',
            'phone' => '+256700123456',
            'delivery_preference' => 'school',
        ]);

        $second = ShoppingList::create([
            'parent_name' => 'Daniel K.',
            'phone' => '+256700999888',
            'delivery_preference' => 'pickup',
        ]);

        $prefix = 'EDK-'.now()->format('ymd');

        $this->assertSame("{$prefix}-1000", $first->reference);
        $this->assertSame("{$prefix}-1001", $second->reference);
    }

    public function test_public_supplier_application_is_redirected_to_contact(): void
    {
        Mail::fake();

        $this->post(route('website.suppliers.store'), [
            'business_name' => 'Security Supplier',
            'email' => 'supply@example.test',
            'verification_document' => UploadedFile::fake()->create('business-license.pdf', 90, 'application/pdf'),
        ])->assertRedirect('/#contact');

        $this->assertDatabaseCount('suppliers', 0);
        $this->assertDatabaseMissing('users', ['email' => 'supply@example.test']);
        Mail::assertNothingSent();
    }

    public function test_public_supplier_document_is_not_stored(): void
    {
        Storage::fake('s3');
        config(['filesystems.documents_disk' => 's3']);

        $this->post(route('website.suppliers.store'), [
            'email' => 'supplier@example.test',
            'verification_document' => UploadedFile::fake()->create('license.pdf', 90, 'application/pdf'),
        ])->assertRedirect('/#contact');

        $this->assertDatabaseCount('suppliers', 0);
        $this->assertCount(0, Storage::disk('s3')->allFiles());
    }

    public function test_admin_can_review_uploaded_shopping_list(): void
    {
        Role::findOrCreate('super-admin');

        $admin = User::factory()->create();
        $admin->assignRole('super-admin');
        $driver = Driver::create([
            'name' => 'John Driver',
            'phone' => '+256701111222',
            'email' => 'john.driver@example.test',
            'is_approved' => true,
            'is_available' => true,
        ]);

        $shoppingList = ShoppingList::create([
            'parent_name' => 'Sarah N.',
            'phone' => '+256700123456',
            'school_name' => 'Kampala Primary School',
            'delivery_preference' => 'school',
            'file_path' => 'shopping-lists/school-list.pdf',
            'original_filename' => 'school-list.pdf',
        ]);

        $product = Product::create([
            'name' => 'Quoted school supplies',
            'slug' => 'quoted-school-supplies',
            'sku' => 'EDK-QUOTE-001',
            'price' => 145000,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.invoices.update', $shoppingList), [
                'status' => ShoppingList::STATUS_QUOTED,
                'estimated_total' => 145000,
                'assigned_driver_id' => $driver->id,
                'items_present' => 1,
                'items' => [['product_id' => $product->id, 'quantity' => 1, 'unit_price' => 145000]],
            ])
            ->assertSessionHasErrors('assigned_driver_id');

        $this->assertDatabaseHas('shopping_lists', [
            'id' => $shoppingList->id,
            'status' => ShoppingList::STATUS_PENDING,
            'assigned_driver_id' => null,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.invoices.update', $shoppingList), [
                'status' => ShoppingList::STATUS_QUOTED,
                'estimated_total' => 145000,
                'items_present' => 1,
                'items' => [['product_id' => $product->id, 'quantity' => 1, 'unit_price' => 145000]],
            ])
            ->assertRedirect();

        $shoppingList->update(['payment_status' => ShoppingList::PAYMENT_PAID]);
        $this->actingAs($admin)
            ->patch(route('admin.invoices.update', $shoppingList), [
                'status' => ShoppingList::STATUS_QUOTED,
                'assigned_driver_id' => $driver->id,
            ])
            ->assertSessionHasErrors('assigned_driver_id');

        $this->assertDatabaseHas('shopping_lists', [
            'id' => $shoppingList->id,
            'status' => ShoppingList::STATUS_QUOTED,
            'estimated_total' => 145000,
            'assigned_driver_id' => null,
            'reviewed_by' => $admin->id,
        ]);
    }

    public function test_customer_submits_home_delivery_cart_and_receives_reviewed_invoice(): void
    {
        Role::findOrCreate('super-admin');
        $admin = User::factory()->create();
        $admin->assignRole('super-admin');
        $driver = Driver::create([
            'name' => 'John Driver',
            'phone' => '+256701111222',
            'email' => 'john.driver@example.test',
            'vehicle_type' => 'Motorcycle',
            'vehicle_registration' => 'UED 230A',
            'is_approved' => true,
            'is_available' => true,
        ]);
        $district = District::create(['name' => 'Wakiso', 'slug' => 'wakiso', 'is_active' => true]);

        $category = ProductCategory::create([
            'name' => 'Bags',
            'slug' => 'bags',
            'is_active' => true,
        ]);
        $product = Product::create([
            'product_category_id' => $category->id,
            'name' => 'Security Camera',
            'slug' => 'security-camera',
            'sku' => 'CAM260900001',
            'price' => 60000,
            'stock_quantity' => 10,
            'is_active' => true,
        ]);
        $customer = $this->createCustomer('norah.account@example.test');

        $this->post(route('website.cart.store', $product), ['quantity' => 2])
            ->assertSessionHas('cart.'.$product->id, 2);

        $response = $this->actingAs($customer)->post(route('website.cart.submit'), [
            'parent_name' => 'Norah A.',
            'phone' => '+256700123456',
            'email' => 'norah@example.test',
            'district_id' => $district->id,
            'delivery_location' => 'Wakiso, Gayaza, House 12 near the trading centre',
            'delivery_preference' => 'home',
            'notes' => 'Please call before delivery.',
        ]);

        $shoppingList = ShoppingList::firstOrFail();

        $response->assertRedirect(route('website.quote.show', $shoppingList->reference));
        $this->assertSame(ShoppingList::SOURCE_CART, $shoppingList->source);
        $this->assertSame($customer->id, $shoppingList->customer_user_id);
        $this->assertSame('norah@example.test', $shoppingList->email);
        $this->assertSame(120000, $shoppingList->items_subtotal);
        $this->assertNull($shoppingList->school_id);
        $this->assertSame($district->id, $shoppingList->district_id);
        $this->assertSame(0, $shoppingList->delivery_fee);
        $this->assertSame(120000, $shoppingList->estimated_total);
        $this->assertSame(ShoppingList::STATUS_REVIEWING, $shoppingList->status);
        $this->assertSame(2, $shoppingList->cart_items[0]['quantity']);
        $this->assertSame(ShoppingList::PAYMENT_UNPAID, $shoppingList->payment_status);
        $this->assertFalse(session()->has('cart'));

        $this->actingAs($admin)
            ->patch(route('admin.invoices.update', $shoppingList), [
                'status' => ShoppingList::STATUS_QUOTED,
                'delivery_fee' => 15000,
                'estimated_total' => 135000,
            ])->assertRedirect();

        $shoppingList->refresh();

        $this->assertSame(15000, $shoppingList->delivery_fee);
        $this->assertSame(135000, $shoppingList->estimated_total);
        $this->assertNull($shoppingList->assigned_driver_id);

        $this->actingAs($customer)->get(route('website.quote.show', $shoppingList->reference))
            ->assertOk()
            ->assertSee('UGX 135,000')
            ->assertDontSee('John Driver')
            ->assertSee('Pesapal payment is not available yet');
    }

    public function test_admin_cannot_complete_delivery_without_driver_confirmation(): void
    {
        Role::findOrCreate('super-admin');
        $admin = User::factory()->create();
        $admin->assignRole('super-admin');
        $driver = Driver::create([
            'name' => 'John Driver',
            'phone' => '+256701111222',
            'email' => 'john.driver@example.test',
            'is_approved' => true,
            'is_available' => true,
        ]);

        $shoppingList = ShoppingList::create([
            'parent_name' => 'Norah A.',
            'phone' => '+256700123456',
            'delivery_preference' => 'school',
            'source' => ShoppingList::SOURCE_CART,
            'items_subtotal' => 120000,
            'delivery_fee' => 15000,
            'estimated_total' => 135000,
            'status' => ShoppingList::STATUS_QUOTED,
            'payment_status' => ShoppingList::PAYMENT_PAID,
            'assigned_driver_id' => $driver->id,
            'packed_at' => now(),
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.invoices.update', $shoppingList), [
                'status' => ShoppingList::STATUS_FULFILLED,
                'delivery_fee' => 15000,
                'assigned_driver_id' => $driver->id,
            ])
            ->assertSessionHasErrors('status');

        $this->assertSame(ShoppingList::STATUS_QUOTED, $shoppingList->fresh()->status);
    }

    public function test_driver_starts_and_reaches_then_customer_confirms_receipt(): void
    {
        Role::findOrCreate('delivery-person');

        $driverUser = User::factory()->create();
        $driverUser->assignRole('delivery-person');
        $driver = Driver::create([
            'user_id' => $driverUser->id,
            'name' => 'John Driver',
            'phone' => '+256701111222',
            'email' => $driverUser->email,
            'is_approved' => true,
            'is_available' => true,
        ]);

        $shoppingList = ShoppingList::create([
            'parent_name' => 'Norah A.',
            'phone' => '+256700123456',
            'delivery_preference' => 'school',
            'delivery_location' => 'Gayaza High School reception',
            'source' => ShoppingList::SOURCE_CART,
            'items_subtotal' => 120000,
            'delivery_fee' => 15000,
            'estimated_total' => 135000,
            'status' => ShoppingList::STATUS_QUOTED,
            'payment_status' => ShoppingList::PAYMENT_PAID,
            'assigned_driver_id' => $driver->id,
            'packed_at' => now(),
        ]);

        $this->actingAs($driverUser)
            ->patch(route('driver.deliveries.start', $shoppingList))
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertNotNull($shoppingList->fresh()->driver_started_at);
        $this->assertSame(ShoppingList::STATUS_QUOTED, $shoppingList->fresh()->status);

        $this->actingAs($driverUser)
            ->patch(route('driver.deliveries.reached', $shoppingList), [
                'delivery_notes' => 'Received by school bursar.',
            ])
            ->assertRedirect()
            ->assertSessionHas('status');

        $shoppingList->refresh();

        $this->assertSame(ShoppingList::STATUS_QUOTED, $shoppingList->status);
        $this->assertSame($driverUser->id, $shoppingList->driver_reached_by);
        $this->assertNotNull($shoppingList->driver_reached_at);
        $this->assertNull($shoppingList->delivery_confirmed_at);
        $this->assertSame('Received by school bursar.', $shoppingList->delivery_notes);

        $this->withSession(['invoice_access.'.$shoppingList->id => true])
            ->post(route('website.quote.received', $shoppingList->reference), [
                'items_received' => '1',
                'received_name' => 'School bursar',
            ])
            ->assertRedirect(route('website.quote.show', $shoppingList->reference));

        $shoppingList->refresh();
        $this->assertSame(ShoppingList::STATUS_FULFILLED, $shoppingList->status);
        $this->assertSame('School bursar', $shoppingList->customer_received_name);
        $this->assertNotNull($shoppingList->customer_received_at);
        $this->assertNotNull($shoppingList->delivery_confirmed_at);
        $this->assertNull($shoppingList->delivery_confirmed_by);
    }

    public function test_driver_cannot_confirm_delivery_before_payment_is_verified(): void
    {
        Role::findOrCreate('delivery-person');

        $driverUser = User::factory()->create();
        $driverUser->assignRole('delivery-person');
        $driver = Driver::create([
            'user_id' => $driverUser->id,
            'name' => 'John Driver',
            'email' => $driverUser->email,
            'is_approved' => true,
            'is_available' => true,
        ]);

        $shoppingList = ShoppingList::create([
            'parent_name' => 'Norah A.',
            'phone' => '+256700123456',
            'delivery_preference' => 'school',
            'source' => ShoppingList::SOURCE_CART,
            'items_subtotal' => 120000,
            'delivery_fee' => 15000,
            'estimated_total' => 135000,
            'status' => ShoppingList::STATUS_QUOTED,
            'payment_status' => ShoppingList::PAYMENT_PENDING,
            'assigned_driver_id' => $driver->id,
        ]);

        $this->actingAs($driverUser)
            ->patch(route('driver.deliveries.start', $shoppingList))
            ->assertSessionHasErrors('delivery');

        $this->assertSame(ShoppingList::STATUS_QUOTED, $shoppingList->fresh()->status);
    }

    public function test_quoted_invoice_redirects_to_flutterwave_checkout(): void
    {
        config([
            'services.online_payment_provider' => 'flutterwave',
            'services.flutterwave.secret_key' => 'FLWSECK_TEST',
        ]);

        $product = Product::create([
            'name' => 'School Backpack', 'slug' => 'school-backpack-checkout',
            'sku' => 'EDK260900001', 'price' => 60000, 'is_active' => true,
        ]);
        app(\App\Services\InventoryService::class)->recordOpeningStock($product, [
            'warehouse_quantity' => 0, 'display_quantity' => 2,
            'unit_cost' => 40000, 'unit_price' => 60000,
            'occurred_at' => now()->toDateString(),
        ]);

        Http::fake([
            'api.flutterwave.com/v3/payments' => Http::response([
                'status' => 'success',
                'data' => [
                    'link' => 'https://checkout.flutterwave.com/pay/edukit-test',
                ],
            ]),
        ]);

        $shoppingList = ShoppingList::create([
            'parent_name' => 'Norah A.',
            'phone' => '+256700123456',
            'email' => 'norah@example.test',
            'delivery_preference' => 'school',
            'source' => ShoppingList::SOURCE_CART,
            'cart_items' => [
                [
                    'product_id' => $product->id,
                    'name' => 'School Backpack',
                    'sku' => 'EDK260900001',
                    'unit_price' => 60000,
                    'quantity' => 2,
                    'line_total' => 120000,
                ],
            ],
            'items_subtotal' => 120000,
            'delivery_fee' => 15000,
            'estimated_total' => 135000,
            'status' => ShoppingList::STATUS_QUOTED,
            'payment_status' => ShoppingList::PAYMENT_UNPAID,
        ]);

        $this->withSession(['invoice_access' => [$shoppingList->id => true]])
            ->post(route('website.quote.pay', $shoppingList->reference), ['confirm_items' => '1'])
            ->assertRedirect('https://checkout.flutterwave.com/pay/edukit-test');

        $shoppingList->refresh();

        $this->assertSame(ShoppingList::PAYMENT_PENDING, $shoppingList->payment_status);
        $this->assertSame('flutterwave', $shoppingList->payment_provider);
        $this->assertStringStartsWith($shoppingList->reference.'-', $shoppingList->payment_reference);

        Http::assertSent(fn ($request): bool => $request['amount'] === 135000
            && $request['currency'] === 'UGX'
            && $request['customer']['email'] === 'norah@example.test');
    }

    public function test_pesapal_is_the_default_and_does_not_fall_back_to_legacy_flutterwave(): void
    {
        config([
            'services.online_payment_provider' => 'pesapal',
            'services.flutterwave.secret_key' => 'FLWSECK_TEST',
        ]);
        Http::fake();

        $shoppingList = ShoppingList::create([
            'parent_name' => 'Guest Buyer',
            'phone' => '+256700123456',
            'email' => 'guest@example.test',
            'delivery_preference' => 'pickup',
            'source' => ShoppingList::SOURCE_CART,
            'items_subtotal' => 20000,
            'delivery_fee' => 2000,
            'estimated_total' => 22000,
            'status' => ShoppingList::STATUS_QUOTED,
            'payment_status' => ShoppingList::PAYMENT_UNPAID,
        ]);

        $this->withSession(['invoice_access' => [$shoppingList->id => true]])
            ->post(route('website.quote.pay', $shoppingList->reference), ['confirm_items' => '1'])
            ->assertSessionHasErrors('payment');

        $this->assertSame(ShoppingList::PAYMENT_UNPAID, $shoppingList->fresh()->payment_status);
        $this->assertSame(0, $shoppingList->paymentAttempts()->count());
        Http::assertNothingSent();
    }

    public function test_flutterwave_callback_marks_verified_invoice_paid(): void
    {
        config(['services.flutterwave.secret_key' => 'FLWSECK_TEST']);

        $shoppingList = ShoppingList::create([
            'parent_name' => 'Norah A.',
            'phone' => '+256700123456',
            'email' => 'norah@example.test',
            'delivery_preference' => 'school',
            'source' => ShoppingList::SOURCE_CART,
            'items_subtotal' => 120000,
            'delivery_fee' => 15000,
            'estimated_total' => 135000,
            'status' => ShoppingList::STATUS_QUOTED,
            'payment_status' => ShoppingList::PAYMENT_PENDING,
            'payment_provider' => 'flutterwave',
            'payment_reference' => 'EDK-260912-ABCDE',
        ]);

        Http::fake([
            'api.flutterwave.com/v3/transactions/12345/verify' => Http::response([
                'status' => 'success',
                'data' => [
                    'status' => 'successful',
                    'tx_ref' => 'EDK-260912-ABCDE',
                    'amount' => 135000,
                    'currency' => 'UGX',
                ],
            ]),
        ]);

        $this->get(route('website.payments.flutterwave.callback', [
            'status' => 'successful',
            'tx_ref' => 'EDK-260912-ABCDE',
            'transaction_id' => '12345',
        ]))
            ->assertRedirect(route('website.quote.show', $shoppingList->reference))
            ->assertSessionHas('status');

        $shoppingList->refresh();

        $this->assertSame(ShoppingList::PAYMENT_PAID, $shoppingList->payment_status);
        $this->assertSame(ShoppingList::STATUS_QUOTED, $shoppingList->status);
        $this->assertNotNull($shoppingList->paid_at);
    }

    public function test_verified_cart_payment_reduces_display_stock_and_records_profit(): void
    {
        config(['services.flutterwave.secret_key' => 'FLWSECK_TEST']);

        $product = Product::create([
            'name' => 'Exercise Book Dozen',
            'slug' => 'exercise-book-dozen',
            'sku' => 'EDK260900777',
            'cost_price' => 1600,
            'price' => 1800,
            'is_active' => true,
        ]);
        app(\App\Services\InventoryService::class)->recordOpeningStock($product, [
            'warehouse_quantity' => 50,
            'display_quantity' => 20,
            'unit_cost' => 1600,
            'unit_price' => 1800,
            'occurred_at' => now()->toDateString(),
            'notes' => 'Opening test stock.',
        ]);

        $shoppingList = ShoppingList::create([
            'parent_name' => 'Norah A.',
            'phone' => '+256700123456',
            'email' => 'norah@example.test',
            'delivery_preference' => 'school',
            'source' => ShoppingList::SOURCE_CART,
            'cart_items' => [
                [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'unit_cost' => 1600,
                    'unit_price' => 1800,
                    'quantity' => 4,
                    'line_total' => 7200,
                ],
            ],
            'items_subtotal' => 7200,
            'delivery_fee' => 3000,
            'estimated_total' => 10200,
            'status' => ShoppingList::STATUS_QUOTED,
            'payment_status' => ShoppingList::PAYMENT_PENDING,
            'payment_provider' => 'flutterwave',
            'payment_reference' => 'EDK-260912-1000-ABCDEF',
        ]);

        Http::fake([
            'api.flutterwave.com/v3/transactions/12345/verify' => Http::response([
                'status' => 'success',
                'data' => [
                    'status' => 'successful',
                    'tx_ref' => 'EDK-260912-1000-ABCDEF',
                    'amount' => 10200,
                    'currency' => 'UGX',
                ],
            ]),
        ]);

        $this->get(route('website.payments.flutterwave.callback', [
            'status' => 'successful',
            'tx_ref' => 'EDK-260912-1000-ABCDEF',
            'transaction_id' => '12345',
        ]))
            ->assertRedirect(route('website.quote.show', $shoppingList->reference))
            ->assertSessionHas('status');

        $product->refresh();

        $this->assertSame(16, $product->stock_quantity);
        $this->assertDatabaseHas('inventory_movements', [
            'product_id' => $product->id,
            'shopping_list_id' => $shoppingList->id,
            'type' => InventoryMovement::TYPE_SALE_PAID,
            'quantity' => 4,
            'profit' => 800,
        ]);
        $this->assertDatabaseHas('shopping_list_items', [
            'shopping_list_id' => $shoppingList->id,
            'product_id' => $product->id,
            'quantity' => 4,
            'cost_total' => 6400,
            'profit_total' => 800,
        ]);
    }

    private function createSchool(array $attributes = []): School
    {
        $district = District::firstOrCreate(
            ['name' => $attributes['district_name'] ?? 'Wakiso'],
            ['slug' => Str::slug($attributes['district_name'] ?? 'Wakiso'), 'is_active' => true],
        );

        unset($attributes['district_name']);

        return School::create($attributes + [
            'district_id' => $district->id,
            'name' => 'Kampala Primary School',
            'slug' => 'kampala-primary-school-wakiso',
            'location' => 'Kampala Primary main gate',
            'distance_from_warehouse_km' => 12,
            'delivery_fee' => 10000,
            'is_active' => true,
        ]);
    }

    private function createCustomer(string $email): User
    {
        Role::findOrCreate('customer', 'web');

        $customer = User::factory()->create(['email' => $email]);
        $customer->assignRole('customer');

        return $customer;
    }
}
