<?php

namespace Database\Factories;

use App\Models\InventoryItem;
use App\Models\MenuItem;
use App\Models\Store;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InventoryItem>
 */
class InventoryItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'store_id' => Store::factory(),
            'menu_item_id' => MenuItem::factory(),
            'quantity' => fake()->randomFloat(2, 0, 100),
            'low_stock_threshold' => fake()->optional(0.6)->randomFloat(2, 5, 20),
            'unit' => fake()->randomElement(['portion', 'kg', 'pcs', 'litre', 'bottle']),
        ];
    }

    public function lowStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'quantity' => fake()->randomFloat(2, 0, 3),
            'low_stock_threshold' => 5,
        ]);
    }

    public function outOfStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'quantity' => 0,
            'low_stock_threshold' => 5,
        ]);
    }
}
