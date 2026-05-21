<?php

namespace Database\Factories;

use App\Models\Discount;
use App\Models\HappyHourSchedule;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HappyHourSchedule>
 */
class HappyHourScheduleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'discount_id' => Discount::factory()->happyHour(),
            'day_of_week' => fake()->numberBetween(0, 6),
            'start_time' => fake()->randomElement(['11:00:00', '14:00:00', '15:00:00', '16:00:00']),
            'end_time' => fake()->randomElement(['14:00:00', '17:00:00', '18:00:00', '19:00:00']),
        ];
    }
}
