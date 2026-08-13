<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Enums\OrderType;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\TableStatus;
use App\Models\Customer;
use App\Models\InventoryItem;
use App\Models\KitchenStation;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\MenuItemVariant;
use App\Models\Modifier;
use App\Models\ModifierGroup;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Recipe;
use App\Models\RecipeIngredient;
use App\Models\Restaurant;
use App\Models\Table;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Plans
        $this->call(PlanSeeder::class);

        $proPlan = Plan::where('slug', 'pro')->first();

        // 2. Super Admin User & RBAC Roles
        $superAdmin = User::updateOrCreate(
            ['email' => 'admin@platform.com'],
            [
                'name' => 'Platform Super Admin',
                'password' => Hash::make('password'),
                'is_super_admin' => true,
            ]
        );

        // Seed Roles & Permissions
        $roleSuperAdmin = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'Super Admin']);
        $roleManager = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'Restaurant Manager']);
        $roleChef = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'Kitchen Chef']);
        $roleWaitstaff = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'Waitstaff']);
        $roleDriver = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'Delivery Driver']);

        $permMenu = \Spatie\Permission\Models\Permission::firstOrCreate(['name' => 'manage_menu']);
        $permOrders = \Spatie\Permission\Models\Permission::firstOrCreate(['name' => 'manage_orders']);
        $permKds = \Spatie\Permission\Models\Permission::firstOrCreate(['name' => 'view_kds']);
        $permInventory = \Spatie\Permission\Models\Permission::firstOrCreate(['name' => 'manage_inventory']);
        $permDeliveries = \Spatie\Permission\Models\Permission::firstOrCreate(['name' => 'manage_deliveries']);

        $roleManager->givePermissionTo([$permMenu, $permOrders, $permKds, $permInventory, $permDeliveries]);
        $roleChef->givePermissionTo([$permKds, $permInventory]);
        $roleDriver->givePermissionTo([$permDeliveries]);

        $superAdmin->assignRole($roleSuperAdmin);

        // 3. Kachin Demo Restaurant (Tenant)
        $restaurant = Restaurant::updateOrCreate(
            ['slug' => 'kachin-kitchen'],
            [
                'name' => 'Kachin Native Kitchen',
                'email' => 'contact@kachinkitchen.com',
                'phone' => '+95 9 789 123456',
                'address' => '45 Main Street, Myitkyina',
                'city' => 'Myitkyina',
                'state' => 'Kachin State',
                'zip' => '01011',
                'country' => 'MM',
                'timezone' => 'Asia/Yangon',
                'currency' => 'MMK',
                'plan_id' => $proPlan?->id,
                'is_active' => true,
            ]
        );

        // Set tenancy context for seeding tenant models
        if (function_exists('tenancy')) {
            tenancy()->initialize($restaurant);
        }

        // 4. Tenant Admin User
        $tenantManager = User::updateOrCreate(
            ['email' => 'manager@kachinkitchen.com'],
            [
                'name' => 'Ja Seng Hkawn',
                'password' => Hash::make('password'),
                'restaurant_id' => $restaurant->id,
                'is_super_admin' => false,
            ]
        );

        $tenantManager->assignRole($roleManager);

        // 5. Kachin Menu Categories
        $riceCategory = MenuCategory::create([
            'restaurant_id' => $restaurant->id,
            'name' => 'Kachin Signature Rice & Dishes',
            'slug' => 'kachin-signature-rice',
            'description' => 'Traditional Kachin Shat Jam mixed rice and signature main courses cooked with mountain herbs',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $grillCategory = MenuCategory::create([
            'restaurant_id' => $restaurant->id,
            'name' => 'Kachin Steamed & Grilled Specialties',
            'slug' => 'kachin-steamed-grilled',
            'description' => 'Banana leaf steamed fish, bamboo shoots curry, and herbal roasted meats',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $saladSoupCategory = MenuCategory::create([
            'restaurant_id' => $restaurant->id,
            'name' => 'Kachin Salads & Herbal Soups',
            'slug' => 'kachin-salads-soups',
            'description' => 'Fresh herbs beef salad, mashed potato with green chili, and hot herbal broths',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        $drinksCategory = MenuCategory::create([
            'restaurant_id' => $restaurant->id,
            'name' => 'Traditional Drinks & Herbal Teas',
            'slug' => 'traditional-drinks-teas',
            'description' => 'Freshly brewed Kachin herbs tea and organic fruit juices',
            'sort_order' => 4,
            'is_active' => true,
        ]);

        // 6. Kachin Menu Items
        $shatJam = MenuItem::create([
            'restaurant_id' => $restaurant->id,
            'menu_category_id' => $riceCategory->id,
            'name' => 'Kachin Shat Jam (Traditional Herbal Mixed Rice)',
            'slug' => 'kachin-shat-jam',
            'description' => 'Authentic Kachin sticky rice tossed with fragrant ginger, local mountain herbs, garlic, and sesame oil',
            'base_price' => 12000,
            'tax_rate' => 5.00,
            'is_available' => true,
            'sort_order' => 1,
        ]);

        $bambooBeef = MenuItem::create([
            'restaurant_id' => $restaurant->id,
            'menu_category_id' => $grillCategory->id,
            'name' => 'Kachin Beef Curry with Sour Bamboo Shoots',
            'slug' => 'kachin-beef-bamboo-curry',
            'description' => 'Tender tenderloin beef stewed with mountain sour bamboo shoots, wild coriander, and Sichuan pepper',
            'base_price' => 15000,
            'tax_rate' => 5.00,
            'is_available' => true,
            'sort_order' => 1,
        ]);

        $steamedFish = MenuItem::create([
            'restaurant_id' => $restaurant->id,
            'menu_category_id' => $grillCategory->id,
            'name' => 'Kachin Pala (Steamed Fish in Banana Leaf)',
            'slug' => 'kachin-steamed-fish-banana-leaf',
            'description' => 'Whole fresh fish marinated in pounded ginger, lemongrass, garlic, and basil wrapped in banana leaves',
            'base_price' => 18000,
            'tax_rate' => 5.00,
            'is_available' => true,
            'sort_order' => 2,
        ]);

        $beefSalad = MenuItem::create([
            'restaurant_id' => $restaurant->id,
            'menu_category_id' => $saladSoupCategory->id,
            'name' => 'Si Hkak (Kachin Beef Herb Salad)',
            'slug' => 'si-hkak-kachin-beef-salad',
            'description' => 'Thinly sliced seared beef strips tossed with fresh mint, wild cilantro, shallots, and spicy chili lime dressing',
            'base_price' => 10000,
            'tax_rate' => 5.00,
            'is_available' => true,
            'sort_order' => 1,
        ]);

        $herbalTea = MenuItem::create([
            'restaurant_id' => $restaurant->id,
            'menu_category_id' => $drinksCategory->id,
            'name' => 'Kachin Wild Herbal Tea',
            'slug' => 'kachin-wild-herbal-tea',
            'description' => 'Brewed from wild dried mountain herbs, ginger root, and organic honey',
            'base_price' => 4500,
            'tax_rate' => 5.00,
            'is_available' => true,
            'sort_order' => 1,
        ]);

        // Variants for Shat Jam
        MenuItemVariant::create([
            'restaurant_id' => $restaurant->id,
            'menu_item_id' => $shatJam->id,
            'label' => 'Chicken Shat Jam',
            'price_override' => 12000,
            'sku' => 'KCH-SHAT-CHK',
            'sort_order' => 1,
        ]);

        MenuItemVariant::create([
            'restaurant_id' => $restaurant->id,
            'menu_item_id' => $shatJam->id,
            'label' => 'Beef Shat Jam',
            'price_override' => 14000,
            'sku' => 'KCH-SHAT-BEEF',
            'sort_order' => 2,
        ]);

        MenuItemVariant::create([
            'restaurant_id' => $restaurant->id,
            'menu_item_id' => $shatJam->id,
            'label' => 'Wild Mushroom Shat Jam (Veg)',
            'price_override' => 11000,
            'sku' => 'KCH-SHAT-VEG',
            'sort_order' => 3,
        ]);

        // Modifiers for Spice Level
        $spiceGroup = ModifierGroup::create([
            'restaurant_id' => $restaurant->id,
            'name' => 'Kachin Chili & Spice Level',
            'min_select' => 1,
            'max_select' => 1,
            'is_required' => true,
        ]);

        $shatJam->modifierGroups()->attach($spiceGroup->id);
        $bambooBeef->modifierGroups()->attach($spiceGroup->id);

        Modifier::create([
            'restaurant_id' => $restaurant->id,
            'modifier_group_id' => $spiceGroup->id,
            'name' => 'Mild Spice',
            'price_adjustment' => 0.00,
            'sort_order' => 1,
        ]);

        Modifier::create([
            'restaurant_id' => $restaurant->id,
            'modifier_group_id' => $spiceGroup->id,
            'name' => 'Medium Spice (Authentic)',
            'price_adjustment' => 0.00,
            'sort_order' => 2,
        ]);

        Modifier::create([
            'restaurant_id' => $restaurant->id,
            'modifier_group_id' => $spiceGroup->id,
            'name' => 'Extra Spicy (Kachin Chili Dip)',
            'price_adjustment' => 1.50,
            'sort_order' => 3,
        ]);

        // 7. Dining Tables
        for ($i = 1; $i <= 6; $i++) {
            Table::create([
                'restaurant_id' => $restaurant->id,
                'label' => "Table {$i}",
                'capacity' => $i <= 2 ? 2 : 4,
                'section' => 'Main Kachin Dining Room',
                'status' => $i === 1 ? TableStatus::Occupied : TableStatus::Available,
                'position_x' => ($i - 1) * 100,
                'position_y' => 50,
                'sort_order' => $i,
            ]);
        }

        // 8. Customer
        $customer = Customer::create([
            'restaurant_id' => $restaurant->id,
            'name' => 'Daw Nang Raw',
            'email' => 'nangraw@example.com',
            'phone' => '+95 9 250 889900',
            'total_orders' => 1,
            'total_spent' => 29.98,
        ]);

        // 9. Sample Active Kachin Order
        $table1 = Table::where('restaurant_id', $restaurant->id)->where('label', 'Table 1')->first();

        $order = Order::create([
            'restaurant_id' => $restaurant->id,
            'order_number' => 'ORD-KCH-101',
            'type' => OrderType::DineIn,
            'status' => OrderStatus::Preparing,
            'table_id' => $table1?->id,
            'customer_id' => $customer->id,
            'subtotal' => 27.98,
            'tax' => 1.40,
            'discount' => 0.00,
            'tip' => 2.00,
            'total' => 31.38,
            'notes' => 'Authentic Kachin extra spicy with fresh herbs',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'menu_item_id' => $shatJam->id,
            'quantity' => 1,
            'unit_price' => 12.99,
            'subtotal' => 12.99,
            'special_instructions' => 'Extra coriander & ginger',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'menu_item_id' => $bambooBeef->id,
            'quantity' => 1,
            'unit_price' => 14.99,
            'subtotal' => 14.99,
            'special_instructions' => 'Authentic Kachin chili level',
        ]);

        Payment::create([
            'order_id' => $order->id,
            'method' => PaymentMethod::Card,
            'status' => PaymentStatus::Completed,
            'amount' => 31.38,
            'reference' => 'TXN-KCH-8822',
        ]);

        // 10. Kitchen Station
        KitchenStation::create([
            'restaurant_id' => $restaurant->id,
            'name' => 'Kachin Steamer & Grill Station',
            'display_order' => 1,
            'assigned_categories' => [$riceCategory->id, $grillCategory->id],
            'is_active' => true,
        ]);

        // 11. Kachin Ingredient Inventory
        $bambooItem = InventoryItem::create([
            'restaurant_id' => $restaurant->id,
            'name' => 'Mountain Sour Bamboo Shoots',
            'sku' => 'ING-BAMBOO-01',
            'unit' => 'kg',
            'current_stock' => 15.500,
            'reorder_level' => 5.000,
            'cost_per_unit' => 3.50,
            'category' => 'Produce',
        ]);

        $kachinHerbs = InventoryItem::create([
            'restaurant_id' => $restaurant->id,
            'name' => 'Fresh Kachin Mountain Herbs (Shat Jam Mix)',
            'sku' => 'ING-HERBS-01',
            'unit' => 'kg',
            'current_stock' => 8.000,
            'reorder_level' => 3.000,
            'cost_per_unit' => 4.00,
            'category' => 'Produce',
        ]);

        $beefFillet = InventoryItem::create([
            'restaurant_id' => $restaurant->id,
            'name' => 'Local Beef Tenderloin',
            'sku' => 'ING-BEEF-01',
            'unit' => 'kg',
            'current_stock' => 4.200, // Low stock trigger
            'reorder_level' => 10.000,
            'cost_per_unit' => 12.00,
            'category' => 'Meats',
        ]);

        // 12. Recipe & Ingredients for Kachin Shat Jam
        $recipe = Recipe::create([
            'restaurant_id' => $restaurant->id,
            'menu_item_id' => $shatJam->id,
            'instructions' => 'Pound fresh mountain herbs, garlic, and ginger. Toss with warm sticky rice and drizzled sesame oil.',
            'prep_time_minutes' => 8,
        ]);

        RecipeIngredient::create([
            'recipe_id' => $recipe->id,
            'inventory_item_id' => $kachinHerbs->id,
            'quantity_needed' => 0.080,
            'unit' => 'kg',
        ]);
    }
}
