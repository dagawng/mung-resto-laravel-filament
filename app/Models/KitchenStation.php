<?php

declare(strict_types=1);

namespace App\Models;

use App\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KitchenStation extends Model
{
    use HasFactory, BelongsToTenant;

    protected $fillable = [
        'restaurant_id',
        'name',
        'display_order',
        'assigned_categories',
        'is_active',
    ];

    protected $casts = [
        'display_order' => 'integer',
        'assigned_categories' => 'array',
        'is_active' => 'boolean',
    ];
}
