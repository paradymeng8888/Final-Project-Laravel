<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['store_id', 'name'])]
class TableZone extends Model
{
    use HasFactory;
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function tables(): HasMany
    {
        return $this->hasMany(RestaurantTable::class, 'zone_id');
    }
}
