<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Store;
use App\Models\TableSession;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'session_id' => TableSession::factory(),
            'store_id' => Store::factory(),
            'order_number' => fake()->unique()->numberBetween(1000, 9999),
            'status' => fake()->randomElement(['pending', 'confirmed', 'ready', 'served']),
            'placed_by' => fake()->randomElement(['customer', 'staff']),
            'notes' => fake()->optional(0.2)->sentence(),
            'placed_at' => now(),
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
