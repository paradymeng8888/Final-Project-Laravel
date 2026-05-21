<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['order_id', 'kitchen_station_id', 'status', 'ready_at'])]
class KitchenTicket extends Model
{
    use HasFactory;
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function kitchenStation(): BelongsTo
    {
        return $this->belongsTo(KitchenStation::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(KitchenTicketItem::class, 'kitchen_ticket_id');
    }

    protected function casts(): array
    {
        return [
            'ready_at' => 'datetime',
        ];
    }
}
