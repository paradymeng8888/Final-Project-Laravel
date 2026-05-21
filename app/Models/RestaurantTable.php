<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable(['store_id', 'zone_id', 'number', 'qr_token', 'is_active'])]
class RestaurantTable extends Model
{
    use HasFactory;

    protected $table = 'tables';

    protected static function booted(): void
    {
        static::creating(function (RestaurantTable $table) {
            if (empty($table->qr_token)) {
                do {
                    $token = Str::random(16);
                } while (static::where('qr_token', $token)->exists());

                $table->qr_token = $token;
            }
        });
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(TableZone::class, 'zone_id');
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(TableSession::class, 'table_id');
    }

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
