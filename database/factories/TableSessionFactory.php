<?php

namespace Database\Factories;

use App\Models\RestaurantTable;
use App\Models\Store;
use App\Models\TableSession;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TableSession>
 */
class TableSessionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $openedAt = fake()->dateTimeBetween('-1 month', 'now');

        return [
            'store_id' => Store::factory(),
            'table_id' => RestaurantTable::factory(),
            'status' => 'open',
            'opened_at' => $openedAt,
            'closed_at' => null,
        ];
    }

    public function closed(): static
    {
        return $this->state(function (array $attributes) {
            $openedAt = fake()->dateTimeBetween('-1 month', '-1 hour');

            return [
                'status' => 'closed',
                'opened_at' => $openedAt,
                'closed_at' => fake()->dateTimeBetween($openedAt, 'now'),
            ];
        });
    }
}
