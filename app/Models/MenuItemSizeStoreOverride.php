<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['menu_item_size_id', 'store_id', 'price_usd_override'])]
class MenuItemSizeStoreOverride extends Model
{
    public function menuItemSize(): BelongsTo
    {
        return $this->belongsTo(MenuItemSize::class);
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    protected function casts(): array
    {
        return [
            'price_usd_override' => 'decimal:2',
        ];
    }
}
