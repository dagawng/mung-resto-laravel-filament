<?php

declare(strict_types=1);

namespace Tests\Feature\TenantAdmin;

use App\Enums\OrderStatus;
use App\Enums\OrderType;
use App\Filament\Pages\KitchenDisplaySystem;
use App\Models\InventoryItem;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Recipe;
use App\Models\RecipeIngredient;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class KitchenDisplaySystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_visit_kds_page_and_bump_orders(): void
    {
        $restaurant = Restaurant::factory()->create([
            'name' => 'Kachin Native Kitchen',
            'slug' => 'kachin-kitchen',
        ]);

        $user = User::factory()->create([
            'restaurant_id' => $restaurant->id,
            'email' => 'manager@kachinkitchen.com',
        ]);

        if (function_exists('tenancy')) {
            tenancy()->initialize($restaurant);
        }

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
            'base_price' => 12.99,
        ]);

        $ingredient = InventoryItem::create([
            'restaurant_id' => $restaurant->id,
            'name' => 'Kachin Herbs',
            'unit' => 'kg',
            'current_stock' => 10.000,
        ]);

        $recipe = Recipe::create([
            'restaurant_id' => $restaurant->id,
            'menu_item_id' => $item->id,
            'instructions' => 'Pound herbs and mix with rice',
        ]);

        RecipeIngredient::create([
            'recipe_id' => $recipe->id,
            'inventory_item_id' => $ingredient->id,
            'quantity_needed' => 1.000,
        ]);

        $order = Order::create([
            'restaurant_id' => $restaurant->id,
            'order_number' => 'ORD-KDS-99',
            'type' => OrderType::DineIn,
            'status' => OrderStatus::Confirmed,
            'total' => 12.99,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'menu_item_id' => $item->id,
            'quantity' => 2,
            'unit_price' => 12.99,
            'subtotal' => 25.98,
        ]);

        $response = $this->actingAs($user)->get("/admin/{$restaurant->slug}/kitchen-display-system");
        $response->assertStatus(200);

        // Test Livewire Start Cooking action
        Livewire::actingAs($user)
            ->test(KitchenDisplaySystem::class)
            ->call('markPreparing', $order->id);

        $this->assertEquals(OrderStatus::Preparing, $order->fresh()->status);

        // Test Livewire Bump / Mark Ready action & auto-inventory deduction
        Livewire::actingAs($user)
            ->test(KitchenDisplaySystem::class)
            ->call('markReady', $order->id);

        $this->assertEquals(OrderStatus::Ready, $order->fresh()->status);
        // Initial stock 10.0 - (1.0 * 2) = 8.0
        $this->assertEquals(8.000, $ingredient->fresh()->current_stock);
    }
}
