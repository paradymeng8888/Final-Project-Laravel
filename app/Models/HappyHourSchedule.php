<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['discount_id', 'day_of_week', 'start_time', 'end_time'])]
class HappyHourSchedule extends Model
{
    use HasFactory;
    public function discount(): BelongsTo
    {
        return $this->belongsTo(Discount::class);
    }
}
