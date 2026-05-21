<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['owner_id', 'store_id', 'name', 'type', 'value_type', 'value', 'is_active', 'starts_at', 'ends_at'])]
class Discount extends Model
{
    use HasFactory;
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function coupon(): HasOne
    {
        return $this->hasOne(Coupon::class);
    }

    public function menuItems(): HasMany
    {
        return $this->hasMany(DiscountMenuItem::class);
    }

    public function happyHourSchedules(): HasMany
    {
        return $this->hasMany(HappyHourSchedule::class);
    }

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'value' => 'decimal:2',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }
}
