<?php

declare(strict_types=1);

namespace App\Models;

use App\Concerns\BelongsToTenant;
use App\Enums\DeliveryStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Delivery extends Model
{
    use HasFactory, BelongsToTenant;

    protected $fillable = [
        'restaurant_id',
        'order_id',
        'driver_id',
        'status',
        'pickup_at',
        'delivered_at',
        'distance_km',
        'fee',
        'delivery_address',
    ];

    protected $casts = [
        'status' => DeliveryStatus::class,
        'pickup_at' => 'datetime',
        'delivered_at' => 'datetime',
        'distance_km' => 'decimal:2',
        'fee' => 'decimal:2',
        'delivery_address' => 'array',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'driver_id');
    }
}
