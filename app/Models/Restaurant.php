<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Stancl\Tenancy\Database\Concerns\HasDomains;
use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;

class Restaurant extends BaseTenant
{
    use HasFactory, HasDomains;

    protected $table = 'restaurants';

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public static function getCustomColumns(): array
    {
        return [
            'id',
            'name',
            'slug',
            'email',
            'phone',
            'address',
            'city',
            'state',
            'zip',
            'country',
            'timezone',
            'currency',
            'logo',
            'plan_id',
            'is_active',
            'settings',
            'created_at',
            'updated_at',
        ];
    }

    protected $fillable = [
        'name',
        'slug',
        'email',
        'phone',
        'address',
        'city',
        'state',
        'zip',
        'country',
        'timezone',
        'currency',
        'logo',
        'plan_id',
        'is_active',
        'settings',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'settings' => 'array',
    ];

    public function getTenantKeyName(): string
    {
        return 'id';
    }

    public function getTenantKey(): mixed
    {
        return $this->getAttribute($this->getTenantKeyName());
    }

    public function members(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function menuCategories(): HasMany
    {
        return $this->hasMany(MenuCategory::class);
    }

    public function menuItems(): HasMany
    {
        return $this->hasMany(MenuItem::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function tables(): HasMany
    {
        return $this->hasMany(Table::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function hasFeature(\App\Enums\PlanFeature $feature): bool
    {
        if (! $this->plan) {
            return false;
        }

        return in_array($feature->value, $this->plan->features ?? [], true);
    }

    public function isSubscribed(): bool
    {
        return $this->is_active && $this->plan_id !== null;
    }

    public function getSubscriptionStatusAttribute(): string
    {
        if (! $this->is_active) {
            return 'Suspended';
        }

        return $this->plan ? "Active ({$this->plan->name})" : 'No Active Plan';
    }
}
