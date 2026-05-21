<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /** @var string[] */
    private static array $khmerWords = ['ម្ហូប', 'បន្លែ', 'ភេសជ្ជៈ', 'បង្អែម', 'សាច់', 'ត្រី', 'មី', 'បាយ'];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['Beverages', 'Main Course', 'Appetizers', 'Desserts', 'Salads', 'Soups', 'Grills', 'Noodles', 'Rice Dishes', 'Specials'];

        return [
            'owner_id' => User::factory(),
            'name_en' => fake()->randomElement($categories),
            'name_kh' => fake()->randomElement(self::$khmerWords),
            'sort_order' => fake()->numberBetween(0, 100),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => ['is_active' => false]);
    }
}
