<?php

namespace Database\Factories;

use App\Models\KitchenStation;
use App\Models\Store;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<KitchenStation>
 */
class KitchenStationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $stations = ['Hot Kitchen', 'Cold Kitchen', 'Grill', 'Bar', 'Desserts', 'Bakery'];

        return [
            'store_id' => Store::factory(),
            'name' => fake()->randomElement($stations),
            'name_kh' => null,
        ];
    }
}
