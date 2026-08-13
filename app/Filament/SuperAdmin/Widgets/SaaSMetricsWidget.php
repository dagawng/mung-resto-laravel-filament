<?php

namespace App\Filament\SuperAdmin\Widgets;

use App\Models\Plan;
use App\Models\Restaurant;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SaaSMetricsWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $totalRestaurants = Restaurant::count();
        $activeRestaurants = Restaurant::where('is_active', true)->count();

        // Calculate Monthly Recurring Revenue (MRR) based on active tenant plans
        $mrr = Restaurant::where('is_active', true)
            ->with('plan')
            ->get()
            ->sum(fn ($r) => (float) ($r->plan?->price_monthly ?? 0.00));

        $totalPlans = Plan::count();

        return [
            Stat::make('Total Restaurants', (string) $totalRestaurants)
                ->description("{$activeRestaurants} Active Tenants")
                ->descriptionIcon('heroicon-o-building-office-2')
                ->color('success'),

            Stat::make('Monthly Recurring Revenue (MRR)', '$' . number_format((float) $mrr, 2))
                ->description('Active SaaS subscriptions')
                ->descriptionIcon('heroicon-o-currency-dollar')
                ->color('primary'),

            Stat::make('Active SaaS Plans', (string) $totalPlans)
                ->description('Tiered subscription offerings')
                ->descriptionIcon('heroicon-o-credit-card')
                ->color('warning'),
        ];
    }
}
