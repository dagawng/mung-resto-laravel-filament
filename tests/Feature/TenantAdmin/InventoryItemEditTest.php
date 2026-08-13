<?php

declare(strict_types=1);

namespace Tests\Feature\TenantAdmin;

use App\Models\InventoryItem;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryItemEditTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_access_edit_inventory_item_page(): void
    {
        $restaurant = Restaurant::factory()->create([
            'name' => 'Pizza Palace',
            'slug' => 'pizza-palace',
        ]);

        $user = User::factory()->create([
            'restaurant_id' => $restaurant->id,
        ]);

        $item = InventoryItem::create([
            'restaurant_id' => $restaurant->id,
            'name' => 'Mozzarella',
            'unit' => 'kg',
            'current_stock' => 10,
            'reorder_level' => 5,
            'cost_per_unit' => 4.50,
        ]);

        $response = $this->actingAs($user)->get("/admin/{$restaurant->slug}/inventory-items/{$item->id}/edit");

        $response->assertStatus(200);
    }
}
