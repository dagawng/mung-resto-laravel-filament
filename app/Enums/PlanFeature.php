<?php

declare(strict_types=1);

namespace App\Enums;

enum PlanFeature: string
{
    case OnlineOrdering = 'online_ordering';
    case KitchenDisplay = 'kitchen_display';
    case Inventory = 'inventory';
    case Delivery = 'delivery';
    case Loyalty = 'loyalty';
    case MultiBranch = 'multi_branch';
    case ApiAccess = 'api_access';
    case CustomBranding = 'custom_branding';
    case Reservations = 'reservations';
    case Reports = 'reports';

    public function label(): string
    {
        return match ($this) {
            self::OnlineOrdering => 'Online Ordering',
            self::KitchenDisplay => 'Kitchen Display',
            self::Inventory => 'Inventory Management',
            self::Delivery => 'Delivery Management',
            self::Loyalty => 'Loyalty Program',
            self::MultiBranch => 'Multi-Branch',
            self::ApiAccess => 'API Access',
            self::CustomBranding => 'Custom Branding',
            self::Reservations => 'Reservations',
            self::Reports => 'Advanced Reports',
        };
    }
}
