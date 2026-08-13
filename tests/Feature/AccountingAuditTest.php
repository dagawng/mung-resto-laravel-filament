<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Actions\Orders\CompleteOrderAction;
use App\Enums\OrderStatus;
use App\Enums\OrderType;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Customer;
use App\Models\InventoryItem;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Recipe;
use App\Models\RecipeIngredient;
use App\Models\Restaurant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountingAuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_financial_accounting_math_cogs_and_customer_spend(): void
    {
        $restaurant = Restaurant::factory()->create([
            'name' => 'Kachin Native Kitchen',
            'slug' => 'kachin-kitchen',
        ]);

        if (function_exists('tenancy')) {
            tenancy()->initialize($restaurant);
        }

        $customer = Customer::create([
            'restaurant_id' => $restaurant->id,
            'name' => 'Test Customer',
            'total_orders' => 0,
            'total_spent' => 0.00,
        ]);

        $category = MenuCategory::create([
            'restaurant_id' => $restaurant->id,
            'name' => 'Main',
            'slug' => 'main',
        ]);

        $item = MenuItem::create([
            'restaurant_id' => $restaurant->id,
            'menu_category_id' => $category->id,
            'name' => 'Kachin Shat Jam',
            'slug' => 'kachin-shat-jam',
            'base_price' => 12000.00,
        ]);

        $ingredient = InventoryItem::create([
            'restaurant_id' => $restaurant->id,
            'name' => 'Kachin Mountain Herbs',
            'unit' => 'kg',
            'current_stock' => 10.000,
            'cost_per_unit' => 2000.00, // 2000 MMK per kg
        ]);

        $recipe = Recipe::create([
            'restaurant_id' => $restaurant->id,
            'menu_item_id' => $item->id,
            'instructions' => 'Mix herbs with rice',
        ]);

        RecipeIngredient::create([
            'recipe_id' => $recipe->id,
            'inventory_item_id' => $ingredient->id,
            'quantity_needed' => 0.500, // 0.5 kg per order item
        ]);

        $order = Order::create([
            'restaurant_id' => $restaurant->id,
            'order_number' => 'ORD-ACCT-01',
            'type' => OrderType::DineIn,
            'status' => OrderStatus::Confirmed,
            'customer_id' => $customer->id,
            'tax' => 1000.00,
            'tip' => 500.00,
            'discount' => 500.00,
            'subtotal' => 0.00,
            'total' => 0.00,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'menu_item_id' => $item->id,
            'quantity' => 2,
            'unit_price' => 12000.00,
            'subtotal' => 24000.00, // 2 x 12,000 = 24,000
        ]);

        // 1. Recalculate totals
        $order->recalculateTotals();

        // Subtotal = 24,000 | Total = 24,000 + 1,000 (tax) + 500 (tip) - 500 (discount) = 25,000
        $this->assertEquals(24000.00, (float) $order->fresh()->subtotal);
        $this->assertEquals(25000.00, (float) $order->fresh()->total);

        // 2. Test COGS & Gross Profit
        // COGS = (0.5 kg * 2 qty) * 2000 MMK = 2,000 MMK
        $this->assertEquals(2000.00, $order->calculateCogs());
        // Gross Profit = 25,000 - 2,000 = 23,000 MMK
        $this->assertEquals(23000.00, $order->gross_profit);

        // 3. Test Payment tracking
        Payment::create([
            'order_id' => $order->id,
            'method' => PaymentMethod::Cash,
            'status' => PaymentStatus::Completed,
            'amount' => 25000.00,
        ]);

        $this->assertTrue($order->fresh()->isFullyPaid());

        // 4. Test CompleteOrderAction execution
        $completeAction = app(CompleteOrderAction::class);
        $completeAction->execute($order);

        $this->assertEquals(OrderStatus::Completed, $order->fresh()->status);
        $this->assertEquals(1, $customer->fresh()->total_orders);
        $this->assertEquals(25000.00, (float) $customer->fresh()->total_spent);
        // Initial stock 10.0 - (0.5 * 2) = 9.0 kg
        $this->assertEquals(9.000, (float) $ingredient->fresh()->current_stock);
    }
}
