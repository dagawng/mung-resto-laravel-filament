<?php

declare(strict_types=1);

namespace App\Enums;

enum StockMovementType: string
{
    case Purchase = 'purchase';
    case Sale = 'sale';
    case Waste = 'waste';
    case Adjustment = 'adjustment';
    case Transfer = 'transfer';

    public function label(): string
    {
        return match ($this) {
            self::Purchase => 'Purchase',
            self::Sale => 'Sale',
            self::Waste => 'Waste',
            self::Adjustment => 'Adjustment',
            self::Transfer => 'Transfer',
        };
    }
}
