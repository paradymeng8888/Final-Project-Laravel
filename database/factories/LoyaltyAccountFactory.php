<?php

namespace Database\Factories;

use App\Models\LoyaltyAccount;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LoyaltyAccount>
 */
class LoyaltyAccountFactory extends Factory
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
            'customer_phone' => fake()->unique()->numerify('+855 ## ### ####'),
            'customer_name' => fake()->optional(0.8)->name(),
            'points_balance' => fake()->numberBetween(0, 5000),
        ];
    }

    public function noPoints(): static
    {
        return $this->state(fn (array $attributes) => ['points_balance' => 0]);
    }
}
