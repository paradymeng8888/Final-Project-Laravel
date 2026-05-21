<?php

namespace Database\Factories;

use App\Models\Discount;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Discount>
 */
class DiscountFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'owner_id' => User::factory(),
            'store_id' => null,
            'name' => fake()->words(3, true),
            'type' => fake()->randomElement(['staff', 'happy_hour', 'item_promo', 'coupon', 'loyalty']),
            'value_type' => fake()->randomElement(['percentage', 'fixed']),
            'value' => fake()->randomFloat(2, 5, 30),
            'is_active' => true,
            'starts_at' => null,
            'ends_at' => null,
        ];
    }

    public function percentage(): static
    {
        return $this->state(fn (array $attributes) => [
            'value_type' => 'percentage',
            'value' => fake()->randomElement([5, 10, 15, 20, 25]),
        ]);
    }

    public function fixed(): static
    {
        return $this->state(fn (array $attributes) => [
            'value_type' => 'fixed',
            'value' => fake()->randomFloat(2, 1, 10),
        ]);
    }

    public function staff(): static
    {
        return $this->state(fn (array $attributes) => ['type' => 'staff']);
    }

    public function happyHour(): static
    {
        return $this->state(fn (array $attributes) => ['type' => 'happy_hour']);
    }

    public function coupon(): static
    {
        return $this->state(fn (array $attributes) => ['type' => 'coupon']);
    }
}
