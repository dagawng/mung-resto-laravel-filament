<?php

declare(strict_types=1);

namespace App\Enums;

enum KitchenOrderStatus: string
{
    case Queued = 'queued';
    case Preparing = 'preparing';
    case Ready = 'ready';
    case Bumped = 'bumped';

    public function label(): string
    {
        return match ($this) {
            self::Queued => 'Queued',
            self::Preparing => 'Preparing',
            self::Ready => 'Ready',
            self::Bumped => 'Bumped',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Queued => 'warning',
            self::Preparing => 'primary',
            self::Ready => 'success',
            self::Bumped => 'gray',
        };
    }
}
