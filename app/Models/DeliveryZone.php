<?php

declare(strict_types=1);

namespace App\Models;

use App\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryZone extends Model
{
    use HasFactory, BelongsToTenant;

    protected $fillable = [
        'restaurant_id',
        'name',
        'polygon_coordinates',
        'delivery_fee',
        'min_order_amount',
        'estimated_minutes',
        'is_active',
    ];

    protected $casts = [
        'polygon_coordinates' => 'array',
        'delivery_fee' => 'decimal:2',
        'min_order_amount' => 'decimal:2',
        'estimated_minutes' => 'integer',
        'is_active' => 'boolean',
    ];
}
