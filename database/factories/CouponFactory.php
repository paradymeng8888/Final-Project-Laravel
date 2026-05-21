<?php

namespace Database\Factories;

use App\Models\Coupon;
use App\Models\Discount;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Coupon>
 */
class CouponFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'discount_id' => Discount::factory()->coupon(),
            'code' => strtoupper(Str::random(8)),
            'max_uses' => fake()->optional(0.7)->numberBetween(10, 500),
            'used_count' => 0,
        ];
    }

    public function unlimited(): static
    {
        return $this->state(fn (array $attributes) => ['max_uses' => null]);
    }
}
