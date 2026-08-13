<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasTenants;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'password', 'restaurant_id', 'is_super_admin'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser, HasTenants
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    protected static function booted(): void
    {
        static::deleting(function (User $user): bool {
            // 1. Prevent logged-in user from deleting their own active account
            if (auth()->check() && auth()->id() === $user->id) {
                throw new \InvalidArgumentException('Security Exception: You cannot delete your own account while logged in.');
            }

            // 2. Prevent deleting the last remaining Super Admin account
            if ($user->is_super_admin && User::where('is_super_admin', true)->count() <= 1) {
                throw new \InvalidArgumentException('Security Exception: Cannot delete the last remaining Super Admin account.');
            }

            return true;
        });
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_super_admin' => 'boolean',
        ];
    }

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function getTenants(Panel $panel): Collection
    {
        if ($this->is_super_admin) {
            return Restaurant::all();
        }

        return Restaurant::where('id', $this->restaurant_id)->get();
    }

    public function canAccessTenant(Model $tenant): bool
    {
        if ($this->is_super_admin) {
            return true;
        }

        return $this->restaurant_id === $tenant->id;
    }

    public function canAccessPanel(Panel $panel): bool
    {
        if ($panel->getId() === 'super-admin') {
            return (bool) $this->is_super_admin;
        }

        return true;
    }
}
