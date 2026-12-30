<?php

namespace Tests\Feature;

use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\ShoppingList;
use App\Models\Supplier;
use App\Models\SupplierOffer;
use App\Models\User;
use App\Services\InventoryAuditService;
use App\Services\InventoryService;
use App\Services\SupplierSaleService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class InventoryIntegrityTest extends TestCase
{
    use RefreshDatabase;

    public function test_created_stock_survives_two_transfers_and_a_retried_sale_without_changing_received_quantity(): void
    {
        Storage::fake('public');
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Stock conservation tablet', 'cost_price' => 280000, 'price' => 322000,
            'reorder_level' => 0, 'opening_warehouse_quantity' => 10, 'opening_display_quantity' => 0,
            'opening_stock_date' => today()->toDateString(), 'is_active' => 1,
            'image' => UploadedFile::fake()->image('tablet.jpg'),
        ])->assertRedirect(route('admin.products.index'))->assertSessionHasNoErrors();
        $product = Product::where('name', 'Stock conservation tablet')->firstOrFail();
        $opening = $product->inventoryMovements()->firstOrFail();
        $this->assertSame(10, $product->warehouse_stock_quantity);
        $this->assertSame(0, $product->stock_quantity); // Activating a listing does not transfer stock.
        $this->get(route('website.products.show', $product))->assertOk()->assertSee('Out of stock');

        foreach ([5, 5] as $quantity) {
            $this->from(route('admin.inventory.warehouse'))->post(route('admin.inventory.transfer', $product), [
                'quantity' => $quantity, 'occurred_at' => today()->toDateString(),
            ])->assertRedirect(route('admin.inventory.warehouse'))->assertSessionHasNoErrors();
        }
        $product->refresh();
        $this->assertSame(0, $product->warehouse_stock_quantity);
        $this->assertSame(10, $product->stock_quantity);
        $this->post(route('admin.inventory.transfer', $product), [
            'quantity' => 1, 'occurred_at' => today()->toDateString(),
        ])->assertSessionHasErrors('quantity');
        $this->assertSame(2, $product->inventoryMovements()->where('type', InventoryMovement::TYPE_TRANSFER_TO_DISPLAY)->count());

        $invoice = $this->invoice($product, [['quantity' => 3, 'unit_price' => 322000]]);
        $inventory = app(InventoryService::class);
        $inventory->recordPaidCartSale($invoice);
        $inventory->recordPaidCartSale($invoice); // Gateway retry must not consume another three.
        $product = Product::withInventoryBalances()->findOrFail($product->id);
        $this->assertSame(10, $product->received_quantity);
        $this->assertSame(7, $product->stock_quantity);
        $this->assertSame(7, $product->costed_stock_remaining);
        $this->assertSame(7, $product->display_batch_quantity);
        $this->assertSame(10, $opening->fresh()->quantity);
        $this->assertSame(10, $opening->inventoryBatch->quantity_received);
        $this->assertDatabaseHas('shopping_list_items', [
            'shopping_list_id' => $invoice->id, 'quantity' => 3,
            'line_total' => 966000, 'cost_total' => 840000, 'profit_total' => 126000,
        ]);
        $this->assertSame(1, InventoryMovement::where('shopping_list_id', $invoice->id)->where('type', InventoryMovement::TYPE_SALE_PAID)->count());
        $this->assertSame([], app(InventoryAuditService::class)->issues());
        $this->get(route('admin.inventory.index'))->assertOk()
            ->assertViewHas('stats', fn ($stats) => (float) $stats['gross_profit'] === 126000.0
                && (float) $stats['stock_value'] === 1960000.0);
    }

    public function test_transfers_are_only_offered_in_the_warehouse_and_stale_forms_cannot_reuse_display_stock(): void
    {
        $this->actingAs($this->admin());
        $product = $this->product();
        $inventory = app(InventoryService::class);
        $inventory->recordOpeningStock($product, [
            'warehouse_quantity' => 5, 'display_quantity' => 10, 'unit_cost' => 1000, 'unit_price' => 1500,
        ]);
        $warehouseUrl = route('admin.inventory.warehouse', ['q' => $product->sku]);
        $transferUrl = route('admin.inventory.transfer', $product);

        $this->get($warehouseUrl)->assertOk()->assertSee($transferUrl, false);
        foreach (['admin.inventory.index', 'admin.inventory.display'] as $page) {
            $this->get(route($page))->assertOk()
                ->assertSee($warehouseUrl, false)
                ->assertDontSee($transferUrl, false)
                ->assertDontSee('transfer-product-'.$product->id, false);
        }

        $this->from($warehouseUrl)->post($transferUrl, [
            'quantity' => 6, 'occurred_at' => today()->toDateString(),
        ])->assertRedirect($warehouseUrl)->assertSessionHasErrors('quantity');
        $this->assertSame(5, $product->fresh()->warehouse_stock_quantity);
        $this->assertSame(10, $product->fresh()->stock_quantity);

        $product->refresh();
        $inventory->transferToDisplay($product, 5); // Another session consumes the warehouse stock.
        $this->assertSame(5, $product->warehouse_stock_quantity); // Caller still holds a stale object.
        try {
            $inventory->transferToDisplay($product, 1);
            $this->fail('Display stock must never satisfy a warehouse transfer.');
        } catch (ValidationException $exception) {
            $this->assertSame('The warehouse is empty. Receive stock into the warehouse before moving any units to display.', $exception->errors()['quantity'][0]);
        }
        $this->from($warehouseUrl)->post($transferUrl, [
            'quantity' => 1, 'occurred_at' => today()->toDateString(),
        ])->assertRedirect($warehouseUrl)->assertSessionHasErrors('quantity');

        $response = $this->get($warehouseUrl)->assertOk()->assertDontSee($transferUrl, false);
        $this->assertMatchesRegularExpression('/<button[^>]*transfer-product-'.$product->id.'[^>]*\sdisabled(?:\s|>)/', $response->getContent());
        $product = Product::withInventoryBalances()->findOrFail($product->id);
        $this->assertSame(0, $product->warehouse_stock_quantity);
        $this->assertSame(15, $product->stock_quantity);
        $this->assertSame(15, $product->received_quantity);
        $this->assertSame(1, $product->inventoryMovements()->where('type', InventoryMovement::TYPE_TRANSFER_TO_DISPLAY)->count());
        $this->assertSame([], app(InventoryAuditService::class)->issues());
    }

    public function test_initial_warehouse_and_display_are_added_and_used_receipts_cannot_be_rewritten(): void
    {
        $this->actingAs($this->admin());
        $product = $this->product();
        $inventory = app(InventoryService::class);
        $opening = $inventory->recordOpeningStock($product, [
            'warehouse_quantity' => 10, 'display_quantity' => 5, 'unit_cost' => 1000, 'unit_price' => 1500,
        ]);
        $inventory->transferToDisplay($product, 5);
        $this->assertSame(15, $opening->inventoryBatch->quantity_received);
        $this->assertSame(5, $product->fresh()->warehouse_stock_quantity);
        $this->assertSame(10, $product->fresh()->stock_quantity);

        $this->patch(route('admin.inventory.movements.update', $opening), [
            'warehouse_quantity' => 20, 'display_quantity' => 5, 'unit_cost' => 500, 'unit_price' => 1500,
            'occurred_at' => today()->toDateString(),
        ])->assertSessionHasErrors('movement');
        $this->assertSame(15, $opening->fresh()->quantity);
        $this->assertSame(15, $opening->inventoryBatch()->first()->quantity_received);
        $this->assertSame(5, $product->fresh()->warehouse_stock_quantity);
        $this->assertSame([], app(InventoryAuditService::class)->issues());
    }

    public function test_sale_loss_uses_fifo_cost_and_stays_fixed_when_catalogue_prices_change(): void
    {
        $this->actingAs($this->admin());
        $product = $this->product();
        $inventory = app(InventoryService::class);
        $opening = $inventory->recordOpeningStock($product, [
            'warehouse_quantity' => 0, 'display_quantity' => 3, 'unit_cost' => 1000.25, 'unit_price' => 800,
        ]);
        $invoice = $this->invoice($product, [['quantity' => 2, 'unit_price' => 800]]);
        $inventory->recordPaidCartSale($invoice);
        $this->assertDatabaseHas('shopping_list_items', [
            'shopping_list_id' => $invoice->id, 'line_total' => 1600, 'cost_total' => 2000.50, 'profit_total' => -400.50,
        ]);
        $this->assertSame(-200.25, $product->fresh()->profit_per_unit);
        $this->patch(route('admin.inventory.movements.update', $opening), [
            'warehouse_quantity' => 0, 'display_quantity' => 3, 'unit_cost' => 2000, 'unit_price' => 800,
            'occurred_at' => today()->toDateString(),
        ])->assertSessionHasErrors('movement');
        $this->assertSame(1000.25, (float) $opening->inventoryBatch()->first()->unit_cost);
        $product->update(['cost_price' => 900, 'price' => 2000]);
        $this->assertSame(-400.50, (float) $invoice->lineItems()->first()->profit_total);
        $this->assertSame([], app(InventoryAuditService::class)->issues());
    }

    public function test_failed_transfer_rolls_back_partial_batch_allocation_and_audit_reports_the_existing_mismatch(): void
    {
        $product = $this->product();
        $inventory = app(InventoryService::class);
        $opening = $inventory->recordOpeningStock($product, [
            'warehouse_quantity' => 10, 'display_quantity' => 0, 'unit_cost' => 1000, 'unit_price' => 1500,
        ]);
        $product->update(['warehouse_stock_quantity' => 20]); // Simulate legacy uncosted stock.
        try {
            $inventory->transferToDisplay($product, 12);
            $this->fail('A transfer must not invent costed stock.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('quantity', $exception->errors());
        }
        $this->assertSame(20, $product->fresh()->warehouse_stock_quantity);
        $this->assertSame(0, $product->fresh()->stock_quantity);
        $this->assertSame(10, $opening->inventoryBatch()->first()->warehouse_remaining_quantity);
        $this->assertSame(1, $product->inventoryMovements()->count());
        $this->artisan('addsecurity:audit-inventory')->assertExitCode(1);
        $this->assertSame(20, $product->fresh()->warehouse_stock_quantity);
    }

    public function test_owned_sale_does_not_overwrite_a_supplier_line_for_the_same_product(): void
    {
        $product = $this->product();
        $inventory = app(InventoryService::class);
        $inventory->recordOpeningStock($product, [
            'warehouse_quantity' => 0, 'display_quantity' => 3, 'unit_cost' => 1000, 'unit_price' => 2000,
        ]);
        $supplier = Supplier::create(['business_name' => 'Mixed source supplier', 'is_approved' => true, 'is_active' => true]);
        $offer = SupplierOffer::create([
            'product_id' => $product->id, 'supplier_id' => $supplier->id, 'submitted_name' => $product->name,
            'supplier_price' => 1300, 'customer_price' => 2200, 'quantity_submitted' => 5,
            'quantity_available' => 5, 'status' => 'approved', 'direct_fulfilment' => true,
        ]);
        $invoice = $this->invoice($product, []);
        $invoice->lineItems()->create([
            'product_id' => $product->id, 'product_name' => $product->name,
            'supplier_offer_id' => $offer->id, 'supplier_id' => $supplier->id,
            'fulfilment_source' => 'supplier', 'quantity' => 2, 'unit_price' => 2200, 'line_total' => 4400,
        ]);
        $invoice->lineItems()->create([
            'product_id' => $product->id, 'product_name' => $product->name,
            'fulfilment_source' => 'addsecurity', 'quantity' => 1, 'unit_price' => 2000, 'line_total' => 2000,
        ]);
        $inventory->recordPaidCartSale($invoice);
        app(SupplierSaleService::class)->recordPaidSale($invoice);
        app(SupplierSaleService::class)->recordPaidSale($invoice);
        $this->assertSame(2, $invoice->lineItems()->count());
        $this->assertSame(2, $product->fresh()->stock_quantity);
        $this->assertSame(3, $offer->fresh()->quantity_available);
        $this->assertSame(6400.0, (float) $invoice->lineItems()->sum('line_total'));
        $this->assertSame(3600.0, (float) $invoice->lineItems()->sum('cost_total'));
        $this->assertSame(2800.0, (float) $invoice->lineItems()->sum('profit_total'));
    }

    public function test_duplicate_owned_lines_are_checked_and_costed_as_one_product(): void
    {
        $product = $this->product();
        $inventory = app(InventoryService::class);
        $inventory->recordOpeningStock($product, [
            'warehouse_quantity' => 0, 'display_quantity' => 5, 'unit_cost' => 1000, 'unit_price' => 1500,
        ]);
        $invoice = $this->invoice($product, [['quantity' => 2], ['quantity' => 3]]);
        $inventory->ensureInvoiceHasDisplayStock($invoice);
        $inventory->recordPaidCartSale($invoice);
        $this->assertSame(0, $product->fresh()->stock_quantity);
        $this->assertSame(1, $invoice->lineItems()->count());
        $this->assertSame(5, $invoice->lineItems()->first()->quantity);
        $this->assertSame(2500.0, (float) $invoice->lineItems()->first()->profit_total);
        $this->assertSame([], app(InventoryAuditService::class)->issues());
    }

    public function test_refunding_all_unavailable_units_does_not_hide_their_recorded_loss_from_reports(): void
    {
        $this->actingAs($this->admin());
        $product = $this->product();
        $inventory = app(InventoryService::class);
        $inventory->recordOpeningStock($product, [
            'warehouse_quantity' => 0, 'display_quantity' => 2, 'unit_cost' => 1000, 'unit_price' => 1500,
        ]);
        $invoice = $this->invoice($product, [['quantity' => 2]]);
        $invoice->update(['items_subtotal' => 3000, 'estimated_total' => 3000, 'delivery_fee' => 0]);
        $inventory->recordPaidCartSale($invoice);
        $line = $invoice->lineItems()->firstOrFail();
        $this->patch(route('admin.invoices.fulfilment', $invoice), [
            'items' => [$line->id => ['unavailable_quantity' => 2, 'unavailable_reason' => 'damaged']],
            'packed_items_confirmed' => true,
        ])->assertRedirect()->assertSessionHasNoErrors();
        $this->patch(route('admin.invoices.manual-refund', $invoice), [
            'manual_refund_reference' => 'REFUND-INTEGRITY',
        ])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame(ShoppingList::PAYMENT_REFUNDED, $invoice->fresh()->payment_status);
        $this->get(route('admin.reports.profit'))->assertOk()
            ->assertViewHas('summary', fn ($summary) => (float) $summary->get('addsecurity')->profit === -2000.0);
        $this->get(route('admin.dashboard'))->assertOk()
            ->assertViewHas('performance', fn ($performance) => (float) $performance['gross_profit'] === -2000.0);
        $this->get(route('admin.inventory.index'))->assertOk()
            ->assertViewHas('stats', fn ($stats) => (float) $stats['gross_profit'] === -2000.0);
        $this->assertSame([], app(InventoryAuditService::class)->issues());
    }

    private function admin(): User
    {
        Role::findOrCreate('super-admin', 'web');
        $admin = User::factory()->create();
        $admin->assignRole('super-admin');

        return $admin;
    }

    private function product(): Product
    {
        return Product::create(['name' => 'Integrity tablet', 'slug' => 'integrity-tablet', 'sku' => 'ADS-INTEGRITY', 'price' => 1500, 'is_active' => true]);
    }

    private function invoice(Product $product, array $rows): ShoppingList
    {
        return ShoppingList::create([
            'parent_name' => 'Stock test customer', 'phone' => '+256700000001', 'source' => ShoppingList::SOURCE_CART,
            'status' => ShoppingList::STATUS_QUOTED, 'payment_status' => ShoppingList::PAYMENT_PAID,
            'payment_provider' => 'manual', 'paid_at' => now(),
            'cart_items' => array_map(fn ($row) => array_merge([
                'product_id' => $product->id, 'name' => $product->name, 'sku' => $product->sku,
                'quantity' => 1, 'unit_price' => 1500,
            ], $row), $rows),
        ]);
    }
}
