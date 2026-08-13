<?php

declare(strict_types=1);

namespace App\Actions\Inventory;

use App\Enums\StockMovementType;
use App\Models\Order;
use App\Models\Recipe;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class DeductInventoryForOrderAction
{
    public function execute(Order $order): void
    {
        DB::transaction(function () use ($order): void {
            foreach ($order->items as $orderItem) {
                $recipe = Recipe::where('menu_item_id', $orderItem->menu_item_id)->first();

                if (! $recipe) {
                    continue;
                }

                foreach ($recipe->ingredients as $ingredient) {
                    $deductQuantity = $ingredient->quantity_needed * $orderItem->quantity;

                    $inventoryItem = $ingredient->inventoryItem;

                    if (! $inventoryItem) {
                        continue;
                    }

                    // Decrement stock
                    $inventoryItem->decrement('current_stock', $deductQuantity);

                    // Create stock movement record
                    StockMovement::create([
                        'restaurant_id' => $order->restaurant_id,
                        'inventory_item_id' => $inventoryItem->id,
                        'type' => StockMovementType::Sale,
                        'quantity' => -$deductQuantity,
                        'unit_cost' => $inventoryItem->cost_per_unit,
                        'reference' => $order->order_number,
                        'notes' => "Auto-deducted for order {$order->order_number} ({$orderItem->menuItem?->name} x {$orderItem->quantity})",
                    ]);
                }
            }
        });
    }
}
