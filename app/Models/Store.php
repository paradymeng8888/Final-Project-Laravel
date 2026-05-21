<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['owner_id', 'name', 'logo', 'slug', 'city', 'latitude', 'longitude', 'brand_color', 'timezone', 'is_active'])]
class Store extends Model
{
    use HasFactory;

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function staff(): HasMany
    {
        return $this->hasMany(StoreStaff::class);
    }

    public function kitchenStations(): HasMany
    {
        return $this->hasMany(KitchenStation::class);
    }

    public function tableZones(): HasMany
    {
        return $this->hasMany(TableZone::class);
    }

    public function tables(): HasMany
    {
        return $this->hasMany(RestaurantTable::class, 'store_id');
    }

    public function tableSessions(): HasMany
    {
        return $this->hasMany(TableSession::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function inventoryItems(): HasMany
    {
        return $this->hasMany(InventoryItem::class);
    }

    public function shifts(): HasMany
    {
        return $this->hasMany(Shift::class);
    }

    public function activeShift(): ?Shift
    {
        return $this->shifts()->whereNull('closed_at')->latest('opened_at')->first();
    }

    /**
     * Categories shared by this store's owner (owner_id scoped).
     */
    public function categories(): HasMany
    {
        return $this->hasMany(Category::class, 'owner_id', 'owner_id');
    }

    /**
     * Menu items shared by this store's owner (owner_id scoped).
     */
    public function menuItems(): HasMany
    {
        return $this->hasMany(MenuItem::class, 'owner_id', 'owner_id');
    }

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'latitude'  => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }
}
