<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\PlanFeature;
use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Free',
                'slug' => 'free',
                'description' => 'Ideal for small cafes or pop-up shops getting started.',
                'price_monthly' => 0.00,
                'price_yearly' => 0.00,
                'max_terminals' => 1,
                'max_orders_per_day' => 50,
                'features' => [
                    PlanFeature::Reports->value,
                ],
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Starter',
                'slug' => 'starter',
                'description' => 'For growing restaurants needing multi-terminal & reservation management.',
                'price_monthly' => 49.00,
                'price_yearly' => 490.00,
                'max_terminals' => 2,
                'max_orders_per_day' => 200,
                'features' => [
                    PlanFeature::Reservations->value,
                    PlanFeature::Reports->value,
                ],
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Pro',
                'slug' => 'pro',
                'description' => 'Complete suite with Kitchen Display, Inventory, Delivery & Loyalty.',
                'price_monthly' => 129.00,
                'price_yearly' => 1290.00,
                'max_terminals' => 5,
                'max_orders_per_day' => null,
                'features' => [
                    PlanFeature::OnlineOrdering->value,
                    PlanFeature::KitchenDisplay->value,
                    PlanFeature::Inventory->value,
                    PlanFeature::Delivery->value,
                    PlanFeature::Loyalty->value,
                    PlanFeature::Reservations->value,
                    PlanFeature::Reports->value,
                ],
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Enterprise',
                'slug' => 'enterprise',
                'description' => 'Unlimited capacity, multi-branch support, API access & custom branding.',
                'price_monthly' => 299.00,
                'price_yearly' => 2990.00,
                'max_terminals' => 999,
                'max_orders_per_day' => null,
                'features' => [
                    PlanFeature::OnlineOrdering->value,
                    PlanFeature::KitchenDisplay->value,
                    PlanFeature::Inventory->value,
                    PlanFeature::Delivery->value,
                    PlanFeature::Loyalty->value,
                    PlanFeature::MultiBranch->value,
                    PlanFeature::ApiAccess->value,
                    PlanFeature::CustomBranding->value,
                    PlanFeature::Reservations->value,
                    PlanFeature::Reports->value,
                ],
                'is_active' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($plans as $planData) {
            Plan::updateOrCreate(
                ['slug' => $planData['slug']],
                $planData
            );
        }
    }
}
