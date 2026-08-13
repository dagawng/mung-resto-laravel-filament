<?php

declare(strict_types=1);

namespace Tests\Feature\SuperAdmin;

use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class RestaurantResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_list_restaurants(): void
    {
        $superAdmin = User::factory()->create([
            'is_super_admin' => true,
        ]);

        $restaurant = Restaurant::factory()->create([
            'name' => 'Test Restaurant',
            'slug' => 'test-restaurant',
        ]);

        $this->actingAs($superAdmin);

        Livewire::test(\App\Filament\SuperAdmin\Resources\Restaurants\Pages\ListRestaurants::class)
            ->loadTable()
            ->assertCanSeeTableRecords([$restaurant]);
    }
}
