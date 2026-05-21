<?php

namespace Database\Factories;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $amountUsd = fake()->randomFloat(2, 5, 100);
        $rate = 4100;

        return [
            'invoice_id' => Invoice::factory(),
            'processed_by' => User::factory(),
            'method' => fake()->randomElement(['cash', 'card', 'aba_pay']),
            'amount_usd' => $amountUsd,
            'amount_khr' => (int) round($amountUsd * $rate),
            'processed_at' => now(),
        ];
    }

    public function cash(): static
    {
        return $this->state(fn (array $attributes) => ['method' => 'cash']);
    }

    public function card(): static
    {
        return $this->state(fn (array $attributes) => ['method' => 'card']);
    }

    public function abaPay(): static
    {
        return $this->state(fn (array $attributes) => ['method' => 'aba_pay']);
    }
}
