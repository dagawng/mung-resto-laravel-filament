<?php

namespace App\Filament\SuperAdmin\Widgets;

use App\Models\Restaurant;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class SaaSRevenueChartWidget extends ChartWidget
{
    protected ?string $heading = 'Platform SaaS Revenue Growth (6 Months)';

    protected function getData(): array
    {
        $data = [];
        $labels = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::today()->subMonths($i);
            $labels[] = $date->format('M Y');
            
            // Total monthly plan revenue up to that month
            $monthlyRevenue = Restaurant::where('created_at', '<=', $date->endOfMonth())
                ->where('is_active', true)
                ->with('plan')
                ->get()
                ->sum(fn ($r) => (float) ($r->plan?->price_monthly ?? 0.00));

            $data[] = $monthlyRevenue;
        }

        return [
            'datasets' => [
                [
                    'label' => 'SaaS Subscription MRR ($)',
                    'data' => $data,
                    'borderColor' => '#f59e0b',
                    'backgroundColor' => 'rgba(245, 158, 11, 0.1)',
                    'fill' => true,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
