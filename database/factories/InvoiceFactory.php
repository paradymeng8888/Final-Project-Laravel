<?php

namespace Database\Factories;

use App\Models\ExchangeRate;
use App\Models\Invoice;
use App\Models\Store;
use App\Models\TableSession;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Invoice>
 */
class InvoiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subtotal = fake()->randomFloat(2, 5, 100);
        $discount = fake()->randomFloat(2, 0, $subtotal * 0.2);
        $total = $subtotal - $discount;
        $rate = 4100;

        return [
            'session_id' => TableSession::factory(),
            'store_id' => Store::factory(),
            'exchange_rate_id' => ExchangeRate::factory(),
            'subtotal_usd' => $subtotal,
            'discount_usd' => $discount,
            'total_usd' => $total,
            'total_khr' => (int) round($total * $rate),
            'status' => 'draft',
            'issued_at' => null,
            'paid_at' => null,
        ];
    }

    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'paid',
            'issued_at' => now()->subMinutes(30),
            'paid_at' => now(),
        ]);
    }

    public function issued(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'issued',
            'issued_at' => now()->subMinutes(5),
        ]);
    }
}
