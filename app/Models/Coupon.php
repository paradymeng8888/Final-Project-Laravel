<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['discount_id', 'code', 'max_uses', 'used_count'])]
class Coupon extends Model
{
    use HasFactory;
    public function discount(): BelongsTo
    {
        return $this->belongsTo(Discount::class);
    }
}
