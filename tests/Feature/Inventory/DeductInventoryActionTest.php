<?php

declare(strict_types=1);

namespace Tests\Feature\Inventory;

use App\Actions\Inventory\DeductInventoryForOrderAction;
use App\Enums\OrderStatus;
use App\Enums\OrderType;
use App\Enums\StockMovementType;
use App\Models\InventoryItem;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Recipe;
use App\Models\RecipeIngredient;
use App\Models\Restaurant;
use App\Models\StockMovement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeductInventoryActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_deducts_inventory_stock_when_order_is_completed(): void
    {
        $restaurant = Restaurant::factory()->create();

        if (function_exists('tenancy')) {
            tenancy()->initialize($restaurant);
        }

        $category = MenuCategory::factory()->create(['restaurant_id' => $restaurant->id]);
        $menuItem = MenuItem::create([
            'restaurant_id' => $restaurant->id,
            'menu_category_id' => $category->id,
            'name' => 'Test Burger',
            'slug' => 'test-burger',
            'base_price' => 10.00,
        ]);

        $cheese = InventoryItem::create([
            'restaurant_id' => $restaurant->id,
            'name' => 'Cheese Slice',
            'unit' => 'pcs',
            'current_stock' => 100.000,
            'reorder_level' => 10.000,
            'cost_per_unit' => 0.50,
        ]);

        $recipe = Recipe::create([
            'restaurant_id' => $restaurant->id,
            'menu_item_id' => $menuItem->id,
            'instructions' => 'Melt cheese on patty',
        ]);

        RecipeIngredient::create([
            'recipe_id' => $recipe->id,
            'inventory_item_id' => $cheese->id,
            'quantity_needed' => 2.000, // 2 slices per burger
            'unit' => 'pcs',
        ]);

        $order = Order::create([
            'restaurant_id' => $restaurant->id,
            'order_number' => 'ORD-TEST-99',
            'type' => OrderType::DineIn,
            'status' => OrderStatus::Preparing,
            'total' => 20.00,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'menu_item_id' => $menuItem->id,
            'quantity' => 3, // 3 burgers = 6 cheese slices
            'unit_price' => 10.00,
            'subtotal' => 30.00,
        ]);

        // Execute stock deduction action
        $action = new DeductInventoryForOrderAction();
        $action->execute($order);

        // Verify inventory stock decreased from 100 to 94 (100 - (2 * 3))
        $this->assertEquals(94.000, $cheese->fresh()->current_stock);

        // Verify stock movement log entry
        $this->assertDatabaseHas('stock_movements', [
            'restaurant_id' => $restaurant->id,
            'inventory_item_id' => $cheese->id,
            'type' => StockMovementType::Sale->value,
            'quantity' => -6.000,
            'reference' => 'ORD-TEST-99',
        ]);
    }
}
