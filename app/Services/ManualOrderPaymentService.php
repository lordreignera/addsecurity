<?php

namespace App\Services;

use App\Models\ShoppingList;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ManualOrderPaymentService
{
    public function __construct(
        private readonly InventoryService $inventory,
        private readonly SupplierSaleService $supplierSales,
        private readonly OrderNotificationService $notifications,
    ) {}

    public function confirm(ShoppingList $order, string $reference, int $adminId): ShoppingList
    {
        $updated = DB::transaction(function () use ($order, $reference, $adminId): ShoppingList {
            $order = ShoppingList::whereKey($order->id)->lockForUpdate()->firstOrFail();
            if (! in_array($order->checkout_method, ['momo', 'cod'], true)
                || $order->status !== ShoppingList::STATUS_QUOTED
                || $order->payment_status === ShoppingList::PAYMENT_PAID
                || ! $order->estimated_total) {
                throw ValidationException::withMessages(['payment' => 'Only an unpaid, ready Mobile Money or Cash on Delivery order can be confirmed.']);
            }
            if (ShoppingList::where('payment_reference', $reference)->where('id', '!=', $order->id)->exists()) {
                throw ValidationException::withMessages(['payment_reference' => 'This payment reference has already been recorded on another order.']);
            }

            $this->inventory->ensureInvoiceHasDisplayStock($order);
            $this->supplierSales->ensureStock($order);
            $this->inventory->recordPaidCartSale($order, $adminId);
            $this->supplierSales->recordPaidSale($order);

            $order->update([
                'payment_status' => ShoppingList::PAYMENT_PAID,
                'payment_reference' => $reference,
                'paid_at' => now(),
                'reviewed_by' => $adminId,
            ]);

            return $order->fresh();
        });

        $this->notifications->paymentConfirmed($updated);

        return $updated;
    }
}
