<?php

namespace Database\Factories;

use App\Models\KitchenStation;
use App\Models\KitchenTicket;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<KitchenTicket>
 */
class KitchenTicketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'kitchen_station_id' => KitchenStation::factory(),
            'status' => 'pending',
            'ready_at' => null,
        ];
    }

    public function ready(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'ready',
            'ready_at' => now(),
        ]);
    }

    public function preparing(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'preparing']);
    }
}
