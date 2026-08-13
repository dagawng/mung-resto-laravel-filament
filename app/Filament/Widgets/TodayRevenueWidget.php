<?php

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Models\Order;

class TodayRevenueWidget extends \Filament\Widgets\StatsOverviewWidget
{
    protected function getStats(): array
    {
        $todayOrders = Order::whereDate('created_at', today());
        $todayRevenue = (clone $todayOrders)->whereNotIn('status', [OrderStatus::Cancelled, OrderStatus::Refunded])->sum('total');
        $ordersCount = (clone $todayOrders)->count();
        $averageOrderValue = $ordersCount > 0 ? $todayRevenue / $ordersCount : 0.00;

        return [
            \Filament\Widgets\StatsOverviewWidget\Stat::make('Today\'s Revenue', '$' . number_format((float) $todayRevenue, 2))
                ->description('Completed & active orders')
                ->descriptionIcon('heroicon-o-currency-dollar')
                ->color('success'),

            \Filament\Widgets\StatsOverviewWidget\Stat::make('Today\'s Orders', (string) $ordersCount)
                ->description('Total orders placed today')
                ->descriptionIcon('heroicon-o-shopping-bag')
                ->color('primary'),

            \Filament\Widgets\StatsOverviewWidget\Stat::make('Average Order Value (AOV)', '$' . number_format((float) $averageOrderValue, 2))
                ->description('Revenue per order ratio')
                ->descriptionIcon('heroicon-o-chart-bar')
                ->color('warning'),
        ];
    }
}
