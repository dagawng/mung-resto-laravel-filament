<?php

declare(strict_types=1);

namespace App\Actions\Orders;

use App\Actions\Inventory\DeductInventoryForOrderAction;
use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class CompleteOrderAction
{
    public function __construct(
        private DeductInventoryForOrderAction $deductInventoryAction
    ) {}

    public function execute(Order $order): void
    {
        DB::transaction(function () use ($order): void {
            // 1. Recalculate Subtotal & Total
            $subtotal = (float) $order->items()->sum('subtotal');
            $tax = (float) $order->tax;
            $tip = (float) $order->tip;
            $discount = (float) $order->discount;
            $total = max(0.0, $subtotal + $tax + $tip - $discount);

            $order->update([
                'subtotal' => $subtotal,
                'total' => $total,
                'status' => OrderStatus::Completed,
            ]);

            // 2. Update Customer Lifetime Spend & Order Count
            if ($order->customer_id && $order->customer) {
                $order->customer->increment('total_orders', 1);
                $order->customer->increment('total_spent', $total);
            }

            // 3. Deduct Inventory Recipe BOM Stock
            $this->deductInventoryAction->execute($order);
        });
    }
}
