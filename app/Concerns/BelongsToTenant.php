<?php

declare(strict_types=1);

namespace App\Concerns;

use App\Models\Restaurant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToTenant
{
    public static function bootBelongsToTenant(): void
    {
        static::addGlobalScope('tenant', function (Builder $builder): void {
            if (function_exists('tenant') && tenant()) {
                $builder->where($builder->getModel()->getTable() . '.restaurant_id', tenant()->getTenantKey());
            }
        });

        static::creating(function ($model): void {
            if (function_exists('tenant') && tenant() && ! $model->restaurant_id) {
                $model->restaurant_id = tenant()->getTenantKey();
            }
        });
    }

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }
}
