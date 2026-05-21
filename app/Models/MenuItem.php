<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['owner_id', 'category_id', 'kitchen_station_id', 'name_en', 'name_kh', 'description_en', 'description_kh', 'image_url', 'base_price_usd', 'is_available', 'prep_time_minutes'])]
class MenuItem extends Model
{
    use HasFactory, SoftDeletes;

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function kitchenStation(): BelongsTo
    {
        return $this->belongsTo(KitchenStation::class);
    }

    public function sizes(): HasMany
    {
        return $this->hasMany(MenuItemSize::class);
    }

    public function storeOverrides(): HasMany
    {
        return $this->hasMany(MenuItemStoreOverride::class);
    }

    public function inventoryItems(): HasMany
    {
        return $this->hasMany(InventoryItem::class);
    }

    protected function casts(): array
    {
        return [
            'is_available' => 'boolean',
            'base_price_usd' => 'decimal:2',
        ];
    }
}
