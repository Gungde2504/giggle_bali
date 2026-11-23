<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => Category::where('type', 'product')->inRandomOrder()->first()?->id,
            'name' => fake()->unique()->words(2, true),
            'price' => fake()->randomFloat(2, 10000, 50000),
            'is_active' => true,
        ];
    }
}
