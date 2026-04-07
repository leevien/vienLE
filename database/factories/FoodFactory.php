<?php

namespace Database\Factories;

use App\Models\Food;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Food>
 */
class FoodFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['Hoa quả', 'Thực phẩm khô', 'Rau hữu cơ', 'Sản phẩm nổi bật'];
        $price = $this->faker->numberBetween(10, 100) * 1000;
        return [
            'name' => $this->faker->words(2, true),
            'category' => $this->faker->randomElement($categories),
            'price' => $price,
            'old_price' => $price + 3000,
            'description' => $this->faker->paragraph(),
            'sodium' => $this->faker->numberBetween(5, 50) . 'mg',
            'fiber' => $this->faker->numberBetween(1, 10) . 'g',
            'vitamin_c' => $this->faker->numberBetween(10, 100) . 'mg',
            'image' => 'https://placehold.co/400x400?text=' . urlencode($this->faker->word()),
        ];
    }
}
