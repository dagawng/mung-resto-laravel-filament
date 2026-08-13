<?php

declare(strict_types=1);

namespace Tests\Feature\TenantAdmin;

use App\Enums\DeliveryStatus;
use App\Enums\OrderStatus;
use App\Enums\OrderType;
use App\Models\Delivery;
use App\Models\Order;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeliveryResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_list_and_edit_deliveries(): void
    {
        $restaurant = Restaurant::factory()->create([
            'name' => 'Pizza Palace',
            'slug' => 'pizza-palace',
        ]);

        $user = User::factory()->create([
            'restaurant_id' => $restaurant->id,
        ]);

        if (function_exists('tenancy')) {
            tenancy()->initialize($restaurant);
        }

        $order = Order::create([
            'restaurant_id' => $restaurant->id,
            'order_number' => 'ORD-DEL-101',
            'type' => OrderType::Delivery,
            'status' => OrderStatus::Preparing,
            'total' => 45.00,
        ]);

        $delivery = Delivery::create([
            'restaurant_id' => $restaurant->id,
            'order_id' => $order->id,
            'status' => DeliveryStatus::Pending,
            'fee' => 5.00,
        ]);

        $indexResponse = $this->actingAs($user)->get("/admin/{$restaurant->slug}/deliveries");
        $indexResponse->assertStatus(200);

        $editResponse = $this->actingAs($user)->get("/admin/{$restaurant->slug}/deliveries/{$delivery->id}/edit");
        $editResponse->assertStatus(200);
    }
}
