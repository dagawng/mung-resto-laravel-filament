<?php

declare(strict_types=1);

namespace Tests\Feature\Ordering;

use App\Enums\OrderStatus;
use App\Enums\OrderType;
use App\Models\Order;
use App\Models\Restaurant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DigitalMenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_view_public_digital_menu(): void
    {
        $restaurant = Restaurant::factory()->create([
            'name' => 'Kachin Native Kitchen',
            'slug' => 'kachin-kitchen',
        ]);

        $response = $this->get('/kachin-kitchen/menu');

        $response->assertStatus(200);
        $response->assertSee('Kachin Native Kitchen');
    }

    public function test_customer_can_track_order_status(): void
    {
        $restaurant = Restaurant::factory()->create([
            'name' => 'Kachin Native Kitchen',
            'slug' => 'kachin-kitchen',
        ]);

        if (function_exists('tenancy')) {
            tenancy()->initialize($restaurant);
        }

        $order = Order::create([
            'restaurant_id' => $restaurant->id,
            'order_number' => 'ORD-TRACK-101',
            'type' => OrderType::Delivery,
            'status' => OrderStatus::Preparing,
            'total' => 35.00,
        ]);

        $response = $this->get("/kachin-kitchen/order/{$order->order_number}/track");

        $response->assertStatus(200);
        $response->assertSee('ORD-TRACK-101');
        $response->assertSee('Preparing');
    }
}
