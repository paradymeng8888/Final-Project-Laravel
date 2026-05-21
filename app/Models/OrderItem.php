<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['order_id', 'menu_item_id', 'menu_item_size_id', 'name_en', 'name_kh', 'size_label', 'unit_price_usd', 'quantity', 'status', 'notes'])]
class OrderItem extends Model
{
    use HasFactory;
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function menuItem(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class);
    }

    public function menuItemSize(): BelongsTo
    {
        return $this->belongsTo(MenuItemSize::class);
    }

    public function kitchenTicketItems(): HasMany
    {
        return $this->hasMany(KitchenTicketItem::class);
    }

    protected function casts(): array
    {
        return [
            'unit_price_usd' => 'decimal:2',
        ];
    }
}
