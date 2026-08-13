<?php

declare(strict_types=1);

namespace App\Models;

use App\Concerns\BelongsToTenant;
use App\Enums\OrderStatus;
use App\Enums\OrderType;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory, BelongsToTenant;

    protected $fillable = [
        'restaurant_id',
        'order_number',
        'type',
        'status',
        'table_id',
        'customer_id',
        'staff_id',
        'subtotal',
        'tax',
        'discount',
        'tip',
        'total',
        'notes',
    ];

    protected $casts = [
        'type' => OrderType::class,
        'status' => OrderStatus::class,
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'discount' => 'decimal:2',
        'tip' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function table(): BelongsTo
    {
        return $this->belongsTo(Table::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function delivery(): HasOne
    {
        return $this->hasOne(Delivery::class);
    }

    // --- Accounting & Financial Helper Methods ---

    public function getTotalPaidAttribute(): float
    {
        return (float) $this->payments()
            ->where('status', PaymentStatus::Completed)
            ->sum('amount');
    }

    public function isFullyPaid(): bool
    {
        return $this->total_paid >= (float) $this->total;
    }

    public function calculateCogs(): float
    {
        $cogs = 0.0;
        foreach ($this->items as $item) {
            $recipe = Recipe::where('menu_item_id', $item->menu_item_id)->first();
            if ($recipe) {
                foreach ($recipe->ingredients as $ingredient) {
                    $qty = (float) $ingredient->quantity_needed * (float) $item->quantity;
                    $cost = (float) ($ingredient->inventoryItem?->cost_per_unit ?? 0.0);
                    $cogs += ($qty * $cost);
                }
            }
        }

        return $cogs;
    }

    public function getGrossProfitAttribute(): float
    {
        return max(0.0, (float) $this->total - $this->calculateCogs());
    }

    public function recalculateTotals(): void
    {
        $subtotal = (float) $this->items()->sum('subtotal');
        $tax = (float) $this->tax;
        $tip = (float) $this->tip;
        $discount = (float) $this->discount;
        $total = max(0.0, $subtotal + $tax + $tip - $discount);

        $this->update([
            'subtotal' => $subtotal,
            'total' => $total,
        ]);
    }
}
