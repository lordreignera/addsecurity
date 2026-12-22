<?php

namespace Tests\Feature;

use App\Models\District;
use App\Models\Product;
use App\Models\ShoppingList;
use App\Models\User;
use App\Mail\OrderPaidThankYouMail;
use App\Mail\OrderReceivedMail;
use App\Services\InventoryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DemoPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_payment_requires_item_confirmation_and_records_stock_once_without_provider_call(): void
    {
        Mail::fake();
        config(['addsecurity.payment_mode' => 'demo', 'app.env' => 'testing']);
        Http::fake();

        $product = Product::create([
            'name' => 'School Shoes', 'slug' => 'school-shoes', 'sku' => 'SHOE-1',
            'price' => 45000, 'is_active' => true,
        ]);
        app(InventoryService::class)->recordOpeningStock($product, [
            'warehouse_quantity' => 0, 'display_quantity' => 2,
            'unit_cost' => 30000, 'unit_price' => 45000,
            'occurred_at' => now()->toDateString(),
        ]);
        $invoice = ShoppingList::create([
            'parent_name' => 'Demo Buyer', 'phone' => '+256700123456', 'email' => 'demo-buyer@example.test',
            'source' => ShoppingList::SOURCE_CART,
            'delivery_preference' => 'school',
            'cart_items' => [[
                'product_id' => $product->id, 'name' => $product->name,
                'sku' => $product->sku, 'fulfilment_source' => 'addsecurity',
                'quantity' => 1, 'unit_price' => 45000, 'line_total' => 45000,
            ]],
            'items_subtotal' => 45000, 'delivery_fee' => 5000,
            'estimated_total' => 50000,
            'status' => ShoppingList::STATUS_QUOTED,
            'payment_status' => ShoppingList::PAYMENT_UNPAID,
        ]);
        $session = ['invoice_access' => [$invoice->id => true]];

        $this->withSession($session)->post(route('website.quote.pay', $invoice->reference))
            ->assertSessionHasErrors('confirm_items');
        $this->assertSame(ShoppingList::PAYMENT_UNPAID, $invoice->fresh()->payment_status);

        $this->withSession($session)->post(route('website.quote.pay', $invoice->reference), ['confirm_items' => '1'])
            ->assertRedirect(route('website.quote.show', $invoice->reference));

        $this->assertSame(ShoppingList::PAYMENT_PAID, $invoice->fresh()->payment_status);
        $this->assertSame('demo', $invoice->fresh()->payment_provider);
        $this->assertSame(1, $product->fresh()->stock_quantity);
        $this->assertSame(1, $invoice->paymentAttempts()->count());
        Http::assertNothingSent();
        Mail::assertSent(OrderPaidThankYouMail::class, fn (OrderPaidThankYouMail $mail): bool => $mail->order->is($invoice)
            && $mail->hasTo('demo-buyer@example.test'));

        $this->withSession($session)->post(route('website.quote.pay', $invoice->reference), ['confirm_items' => '1'])
            ->assertNotFound();
        $this->assertSame(1, $product->fresh()->stock_quantity);
        $this->assertSame(1, $invoice->paymentAttempts()->count());
    }

    public function test_demo_mode_is_disabled_in_production(): void
    {
        config(['addsecurity.payment_mode' => 'demo', 'app.env' => 'production']);

        $this->assertFalse(\App\Support\PaymentMode::demoEnabled());
    }

    public function test_demo_mode_can_be_explicitly_enabled_for_an_online_dry_run(): void
    {
        config([
            'addsecurity.payment_mode' => 'demo',
            'addsecurity.allow_demo_payments_online' => true,
            'app.env' => 'production',
        ]);

        $this->assertTrue(\App\Support\PaymentMode::demoEnabled());
    }

    public function test_admin_can_confirm_verified_manual_mobile_money_and_notify_customer(): void
    {
        Mail::fake();
        $product = Product::create([
            'name' => 'Manual Payment Router', 'slug' => 'manual-payment-router', 'sku' => 'ROUTER-MANUAL',
            'price' => 60000, 'is_active' => true,
        ]);
        app(InventoryService::class)->recordOpeningStock($product, [
            'warehouse_quantity' => 0, 'display_quantity' => 2,
            'unit_cost' => 40000, 'unit_price' => 60000, 'occurred_at' => now()->toDateString(),
        ]);
        $order = ShoppingList::create([
            'parent_name' => 'Manual Payment Customer', 'phone' => '+256700000009',
            'email' => 'manual-payment@example.test', 'source' => ShoppingList::SOURCE_CART,
            'reference' => 'ADS-MANUAL-PAYMENT-1', 'delivery_preference' => 'home',
            'cart_items' => [[
                'product_id' => $product->id, 'name' => $product->name, 'sku' => $product->sku,
                'fulfilment_source' => 'addsecurity', 'quantity' => 1,
                'unit_price' => 60000, 'line_total' => 60000,
            ]],
            'items_subtotal' => 60000, 'delivery_fee' => 5000, 'estimated_total' => 65000,
            'status' => ShoppingList::STATUS_QUOTED, 'payment_status' => ShoppingList::PAYMENT_UNPAID,
            'checkout_method' => 'momo', 'payment_provider' => 'mobile_money', 'reviewed_at' => now(),
        ]);
        $role = Role::findOrCreate('admin', 'web');
        $role->givePermissionTo(Permission::findOrCreate('invoices.view', 'web'));
        $role->givePermissionTo(Permission::findOrCreate('invoices.update', 'web'));
        $admin = User::factory()->create(['is_active' => true]);
        $admin->assignRole($role);

        $this->actingAs($admin)->get(route('admin.invoices.show', $order))
            ->assertOk()->assertSee('Confirm payment received');
        $this->patch(route('admin.invoices.confirm-manual-payment', $order), [
            'payment_reference' => 'MOMO-VERIFY-123', 'payment_received' => '1',
        ])->assertRedirect();

        $this->assertSame(ShoppingList::PAYMENT_PAID, $order->fresh()->payment_status);
        $this->assertSame('MOMO-VERIFY-123', $order->fresh()->payment_reference);
        $this->assertSame(1, $product->fresh()->stock_quantity);
        Mail::assertSent(OrderPaidThankYouMail::class, fn (OrderPaidThankYouMail $mail): bool => $mail->hasTo('manual-payment@example.test')
            && $mail->order->is($order));

        $this->patch(route('admin.invoices.confirm-manual-payment', $order), [
            'payment_reference' => 'MOMO-VERIFY-123', 'payment_received' => '1',
        ])->assertSessionHasErrors('payment');
        $this->assertSame(1, $product->fresh()->stock_quantity);
        Mail::assertSent(OrderPaidThankYouMail::class, 1);
    }

    public function test_guest_direct_checkout_creates_a_payable_invoice_and_completes_demo_payment(): void
    {
        Mail::fake();
        config(['addsecurity.payment_mode' => 'demo', 'app.env' => 'testing']);

        $product = Product::create([
            'name' => 'Direct Checkout Shoes', 'slug' => 'direct-checkout-shoes', 'sku' => 'SHOE-DIRECT',
            'price' => 45000, 'cost_price' => 30000, 'stock_quantity' => 0, 'is_active' => true,
        ]);
        app(InventoryService::class)->recordOpeningStock($product, [
            'warehouse_quantity' => 0, 'display_quantity' => 2,
            'unit_cost' => 30000, 'unit_price' => 45000,
            'occurred_at' => now()->toDateString(),
        ]);
        $district = District::create(['name' => 'Kampala', 'slug' => 'kampala', 'is_active' => true]);

        $this->post(route('website.cart.store', $product), ['quantity' => 1, 'checkout' => '1'])
            ->assertRedirect(route('website.cart.index').'#order-details')
            ->assertSessionHas('checkout_now', true);

        $this->post(route('website.cart.submit'), [
            'parent_name' => 'Direct Buyer', 'phone' => '+256700000001',
            'email' => 'direct.buyer@example.test',
            'delivery_preference' => 'home',
            'district_id' => $district->id,
            'delivery_location' => 'Kampala, Nakasero, Plot 1',
        ])->assertRedirect();

        $invoice = ShoppingList::firstOrFail();
        $this->assertSame(ShoppingList::PAYMENT_UNPAID, $invoice->fresh()->payment_status);
        $this->assertSame(ShoppingList::STATUS_QUOTED, $invoice->fresh()->status);
        $this->assertNotNull($invoice->fresh()->reviewed_at);
        $this->assertNull($invoice->fresh()->customer_user_id);
        $this->assertSame('direct.buyer@example.test', $invoice->fresh()->email);
        $this->assertSame('mobile_money', $invoice->fresh()->payment_provider);
        $this->assertSame(2, $product->fresh()->stock_quantity);
        $this->assertSame(1, $invoice->lineItems()->first()->fresh()->quantity);
        $this->assertSame(0, $invoice->paymentAttempts()->count());
        Mail::assertNotSent(OrderPaidThankYouMail::class);
        Mail::assertSent(OrderReceivedMail::class, fn (OrderReceivedMail $mail): bool => $mail->order->is($invoice)
            && $mail->hasTo('direct.buyer@example.test'));
        $this->withSession(['invoice_access' => [$invoice->id => true]])
            ->get(route('website.quote.show', $invoice->reference))
            ->assertOk()
            ->assertSee('Complete demo payment');

        $this->withSession(['invoice_access' => [$invoice->id => true]])
            ->post(route('website.quote.pay', $invoice->reference), ['confirm_items' => '1'])
            ->assertRedirect(route('website.quote.show', $invoice->reference));

        $this->assertSame(ShoppingList::PAYMENT_PAID, $invoice->fresh()->payment_status);
        $this->assertSame('demo', $invoice->fresh()->payment_provider);
        $this->assertSame(1, $invoice->paymentAttempts()->count());
        Http::assertNothingSent();
        $this->assertFalse(session()->has('cart'));
        $this->assertFalse(session()->has('checkout_now'));
    }
}
