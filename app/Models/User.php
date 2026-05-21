<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'phone', 'password', 'is_owner', 'avatar'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->hasAnyRole(['administration', 'super_admin', 'owner'])
            || $this->stores()->exists()
            || $this->storeStaff()->where('is_active', true)->exists();
    }

    /**
     * Returns IDs of all stores this user can access (owned + staffed).
     */
    public function accessibleStoreIds(): Collection
    {
        $ownedIds = $this->stores()->pluck('id');
        $staffIds = $this->storeStaff()->where('is_active', true)->pluck('store_id');

        return $ownedIds->merge($staffIds)->unique()->values();
    }

    /**
     * Returns owner_ids of stores this user can access, plus their own ID.
     * Used to scope resources that are owned by a user (owner_id column).
     */
    public function accessibleOwnerIds(): Collection
    {
        $storeOwnerIds = Store::whereIn('id', $this->accessibleStoreIds())->pluck('owner_id');

        return $storeOwnerIds->push($this->id)->unique()->values();
    }

    public function stores(): HasMany
    {
        return $this->hasMany(Store::class, 'owner_id');
    }

    public function storeStaff(): HasMany
    {
        return $this->hasMany(StoreStaff::class);
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class, 'owner_id');
    }

    public function menuItems(): HasMany
    {
        return $this->hasMany(MenuItem::class, 'owner_id');
    }

    public function exchangeRates(): HasMany
    {
        return $this->hasMany(ExchangeRate::class, 'owner_id');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_owner' => 'boolean',
        ];
    }
}
