<?php

declare(strict_types=1);

namespace App\Enums;

enum OrderType: string
{
    case DineIn = 'dine_in';
    case Takeaway = 'takeaway';
    case Delivery = 'delivery';

    public function label(): string
    {
        return match ($this) {
            self::DineIn => 'Dine In',
            self::Takeaway => 'Takeaway',
            self::Delivery => 'Delivery',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::DineIn => 'heroicon-o-building-storefront',
            self::Takeaway => 'heroicon-o-shopping-bag',
            self::Delivery => 'heroicon-o-truck',
        };
    }
}
