<?php

namespace Database\Factories;

use App\Models\Store;
use App\Models\StoreStaff;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StoreStaff>
 */
class StoreStaffFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'store_id' => Store::factory(),
            'role' => fake()->randomElement(['director', 'manager', 'cashier', 'kitchen', 'runner']),
            'is_active' => true,
        ];
    }

    public function cashier(): static
    {
        return $this->state(fn (array $attributes) => ['role' => 'cashier']);
    }

    public function manager(): static
    {
        return $this->state(fn (array $attributes) => ['role' => 'manager']);
    }

    public function kitchen(): static
    {
        return $this->state(fn (array $attributes) => ['role' => 'kitchen']);
    }

    public function director(): static
    {
        return $this->state(fn (array $attributes) => ['role' => 'director']);
    }

    public function runner(): static
    {
        return $this->state(fn (array $attributes) => ['role' => 'runner']);
    }
}
