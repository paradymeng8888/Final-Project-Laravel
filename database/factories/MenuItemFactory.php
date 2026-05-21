<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MenuItem>
 */
class MenuItemFactory extends Factory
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
            'category_id' => Category::factory(),
            'name_en' => fake()->words(fake()->numberBetween(2, 4), true),
            'name_kh' => fake()->words(2, true),
            'description_en' => fake()->optional(0.6)->sentence(),
            'description_kh' => null,
            'image_url' => null,
            'base_price_usd' => fake()->randomFloat(2, 1, 25),
            'is_available' => true,
            'prep_time_minutes' => fake()->randomElement([0, 5, 10, 15, 20, 30]),
        ];
    }

    public function unavailable(): static
    {
        return $this->state(fn (array $attributes) => ['is_available' => false]);
    }
}
