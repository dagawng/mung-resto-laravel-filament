<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\MenuCategory;
use App\Models\Order;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DigitalMenuController extends Controller
{
    public function menu(string $tenant): View
    {
        $restaurant = Restaurant::where('slug', $tenant)->firstOrFail();

        if (function_exists('tenancy')) {
            tenancy()->initialize($restaurant);
        }

        $categories = MenuCategory::query()
            ->where('is_active', true)
            ->with(['menuItems' => fn ($query) => $query->where('is_available', true)->with('variants')])
            ->orderBy('sort_order', 'asc')
            ->get();

        return view('ordering.menu', [
            'restaurant' => $restaurant,
            'categories' => $categories,
        ]);
    }

    public function track(string $tenant, string $orderNumber): View
    {
        $restaurant = Restaurant::where('slug', $tenant)->firstOrFail();

        if (function_exists('tenancy')) {
            tenancy()->initialize($restaurant);
        }

        $order = Order::where('order_number', $orderNumber)
            ->with(['items.menuItem', 'table', 'payments'])
            ->firstOrFail();

        return view('ordering.track', [
            'restaurant' => $restaurant,
            'order' => $order,
        ]);
    }
}
