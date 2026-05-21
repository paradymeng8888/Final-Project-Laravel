<?php

namespace Database\Factories;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrderItem>
 */
class OrderItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nameEn = fake()->words(fake()->numberBetween(2, 4), true);

        return [
            'order_id' => Order::factory(),
            'menu_item_id' => MenuItem::factory(),
            'menu_item_size_id' => null,
            'name_en' => $nameEn,
            'name_kh' => $nameEn,
            'size_label' => null,
            'unit_price_usd' => fake()->randomFloat(2, 1, 25),
            'quantity' => fake()->numberBetween(1, 5),
            'status' => fake()->randomElement(['pending', 'preparing', 'ready', 'served']),
            'notes' => fake()->optional(0.15)->sentence(),
        ];
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'pending']);
    }

    public function served(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'served']);
    }

    public function voided(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'voided']);
    }
}
