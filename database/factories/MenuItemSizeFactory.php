<?php

namespace Database\Factories;

use App\Models\MenuItem;
use App\Models\MenuItemSize;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MenuItemSize>
 */
class MenuItemSizeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'menu_item_id' => MenuItem::factory(),
            'label' => fake()->randomElement(['S', 'M', 'L', 'XL']),
            'base_price_usd' => fake()->randomFloat(2, 1, 20),
            'sort_order' => fake()->numberBetween(0, 3),
        ];
    }

    public function small(): static
    {
        return $this->state(fn (array $attributes) => ['label' => 'S', 'sort_order' => 0]);
    }

    public function medium(): static
    {
        return $this->state(fn (array $attributes) => ['label' => 'M', 'sort_order' => 1]);
    }

    public function large(): static
    {
        return $this->state(fn (array $attributes) => ['label' => 'L', 'sort_order' => 2]);
    }
}
