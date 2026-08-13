<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Delivery;
use App\Models\InventoryItem;
use App\Models\KitchenStation;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Plan;
use App\Models\PurchaseOrder;
use App\Models\Recipe;
use App\Models\Reservation;
use App\Models\Restaurant;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\Table;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductionGradeCrudAuditTest extends TestCase
{
    use RefreshDatabase;

    private Restaurant $restaurant;
    private User $tenantManager;
    private User $superAdmin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdmin = User::factory()->create([
            'email' => 'admin@platform.com',
            'is_super_admin' => true,
        ]);

        $this->restaurant = Restaurant::factory()->create([
            'name' => 'Kachin Native Kitchen',
            'slug' => 'kachin-kitchen',
        ]);

        if (function_exists('tenancy')) {
            tenancy()->initialize($this->restaurant);
        }

        $this->tenantManager = User::factory()->create([
            'restaurant_id' => $this->restaurant->id,
            'email' => 'manager@pizzapalace.com',
        ]);
    }

    public function test_super_admin_panel_crud_pages(): void
    {
        $plan = Plan::create([
            'name' => 'Starter',
            'slug' => 'starter',
            'price_monthly' => 49.00,
        ]);

        if (function_exists('tenancy') && tenancy()->initialized) {
            tenancy()->end();
        }

        \Filament\Facades\Filament::setCurrentPanel(\Filament\Facades\Filament::getPanel('super-admin'));

        $this->actingAs($this->superAdmin);

        // Restaurants
        $this->get('/super-admin/restaurants')->assertStatus(200);
        $this->get('/super-admin/restaurants/create')->assertStatus(200);
        $this->get("/super-admin/restaurants/{$this->restaurant->getRouteKey()}/edit")->assertStatus(200);

        // Plans
        $this->get('/super-admin/plans')->assertStatus(200);
        $this->get('/super-admin/plans/create')->assertStatus(200);
        $this->get("/super-admin/plans/{$plan->id}/edit")->assertStatus(200);
    }

    public function test_tenant_admin_panel_all_13_resources_crud_pages(): void
    {
        \Filament\Facades\Filament::setCurrentPanel(\Filament\Facades\Filament::getPanel('admin'));

        $this->actingAs($this->tenantManager);

        $slug = $this->restaurant->slug;

        // 1. Menu Categories
        $category = MenuCategory::create([
            'restaurant_id' => $this->restaurant->id,
            'name' => 'Starters',
            'slug' => 'starters',
        ]);
        $this->get("/admin/{$slug}/menu-categories")->assertStatus(200);
        $this->get("/admin/{$slug}/menu-categories/create")->assertStatus(200);
        $this->get("/admin/{$slug}/menu-categories/{$category->id}/edit")->assertStatus(200);

        // 2. Menu Items
        $item = MenuItem::create([
            'restaurant_id' => $this->restaurant->id,
            'menu_category_id' => $category->id,
            'name' => 'Garlic Bread',
            'slug' => 'garlic-bread',
            'base_price' => 5.00,
        ]);
        $this->get("/admin/{$slug}/menu-items")->assertStatus(200);
        $this->get("/admin/{$slug}/menu-items/create")->assertStatus(200);
        $this->get("/admin/{$slug}/menu-items/{$item->id}/edit")->assertStatus(200);

        // 3. Tables
        $table = Table::create([
            'restaurant_id' => $this->restaurant->id,
            'label' => 'Table 1',
            'capacity' => 4,
        ]);
        $this->get("/admin/{$slug}/tables")->assertStatus(200);
        $this->get("/admin/{$slug}/tables/create")->assertStatus(200);
        $this->get("/admin/{$slug}/tables/{$table->id}/edit")->assertStatus(200);

        // 4. Orders
        $order = Order::create([
            'restaurant_id' => $this->restaurant->id,
            'order_number' => 'ORD-99',
            'type' => \App\Enums\OrderType::DineIn,
            'status' => \App\Enums\OrderStatus::Pending,
            'total' => 15.00,
        ]);
        $this->get("/admin/{$slug}/orders")->assertStatus(200);
        $this->get("/admin/{$slug}/orders/create")->assertStatus(200);
        $this->get("/admin/{$slug}/orders/{$order->id}/edit")->assertStatus(200);

        // 5. Inventory Items
        $ingredient = InventoryItem::create([
            'restaurant_id' => $this->restaurant->id,
            'name' => 'Flour',
            'unit' => 'kg',
            'current_stock' => 50,
            'cost_per_unit' => 2.00,
        ]);
        $this->get("/admin/{$slug}/inventory-items")->assertStatus(200);
        $this->get("/admin/{$slug}/inventory-items/create")->assertStatus(200);
        $this->get("/admin/{$slug}/inventory-items/{$ingredient->id}/edit")->assertStatus(200);

        // 6. Recipes
        $recipe = Recipe::create([
            'restaurant_id' => $this->restaurant->id,
            'menu_item_id' => $item->id,
            'instructions' => 'Bake bread',
        ]);
        $this->get("/admin/{$slug}/recipes")->assertStatus(200);
        $this->get("/admin/{$slug}/recipes/create")->assertStatus(200);
        $this->get("/admin/{$slug}/recipes/{$recipe->id}/edit")->assertStatus(200);

        // 7. Stock Movements
        $movement = StockMovement::create([
            'restaurant_id' => $this->restaurant->id,
            'inventory_item_id' => $ingredient->id,
            'type' => \App\Enums\StockMovementType::Purchase,
            'quantity' => 20,
        ]);
        $this->get("/admin/{$slug}/stock-movements")->assertStatus(200);
        $this->get("/admin/{$slug}/stock-movements/create")->assertStatus(200);
        $this->get("/admin/{$slug}/stock-movements/{$movement->id}/edit")->assertStatus(200);

        // 8. Kitchen Stations
        $station = KitchenStation::create([
            'restaurant_id' => $this->restaurant->id,
            'name' => 'Grill',
        ]);
        $this->get("/admin/{$slug}/kitchen-stations")->assertStatus(200);
        $this->get("/admin/{$slug}/kitchen-stations/create")->assertStatus(200);
        $this->get("/admin/{$slug}/kitchen-stations/{$station->id}/edit")->assertStatus(200);

        // 9. Customers
        $customer = Customer::create([
            'restaurant_id' => $this->restaurant->id,
            'name' => 'Alice Smith',
        ]);
        $this->get("/admin/{$slug}/customers")->assertStatus(200);
        $this->get("/admin/{$slug}/customers/create")->assertStatus(200);
        $this->get("/admin/{$slug}/customers/{$customer->id}/edit")->assertStatus(200);

        // 10. Reservations
        $reservation = Reservation::create([
            'restaurant_id' => $this->restaurant->id,
            'date' => now()->toDateString(),
            'time_start' => '18:00:00',
            'party_size' => 2,
        ]);
        $this->get("/admin/{$slug}/reservations")->assertStatus(200);
        $this->get("/admin/{$slug}/reservations/create")->assertStatus(200);
        $this->get("/admin/{$slug}/reservations/{$reservation->id}/edit")->assertStatus(200);

        // 11. Deliveries
        $delivery = Delivery::create([
            'restaurant_id' => $this->restaurant->id,
            'order_id' => $order->id,
            'status' => \App\Enums\DeliveryStatus::Pending,
        ]);
        $this->get("/admin/{$slug}/deliveries")->assertStatus(200);
        $this->get("/admin/{$slug}/deliveries/create")->assertStatus(200);
        $this->get("/admin/{$slug}/deliveries/{$delivery->id}/edit")->assertStatus(200);

        // 12. Suppliers
        $supplier = Supplier::create([
            'restaurant_id' => $this->restaurant->id,
            'name' => 'Fresh Produce Inc',
        ]);
        $this->get("/admin/{$slug}/suppliers")->assertStatus(200);
        $this->get("/admin/{$slug}/suppliers/create")->assertStatus(200);
        $this->get("/admin/{$slug}/suppliers/{$supplier->id}/edit")->assertStatus(200);

        // 13. Purchase Orders
        $po = PurchaseOrder::create([
            'restaurant_id' => $this->restaurant->id,
            'supplier_id' => $supplier->id,
            'po_number' => 'PO-AUDIT-01',
        ]);
        $this->get("/admin/{$slug}/purchase-orders")->assertStatus(200);
        $this->get("/admin/{$slug}/purchase-orders/create")->assertStatus(200);
        $this->get("/admin/{$slug}/purchase-orders/{$po->id}/edit")->assertStatus(200);
    }
}
