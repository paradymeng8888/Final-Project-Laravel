<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['menu_item_id', 'label', 'base_price_usd', 'sort_order'])]
class MenuItemSize extends Model
{
    use HasFactory;
    public function menuItem(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class);
    }

    public function storeOverrides(): HasMany
    {
        return $this->hasMany(MenuItemSizeStoreOverride::class);
    }

    protected function casts(): array
    {
        return [
            'base_price_usd' => 'decimal:2',
        ];
    }
}
