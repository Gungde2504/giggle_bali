<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ingredient>
 */
class IngredientFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => Category::where('type', 'ingredient')->inRandomOrder()->first()?->id,
            'unit_id' => Unit::inRandomOrder()->first()?->id
                ?? Unit::firstOrCreate(['symbol' => 'g'], ['name' => 'Gram'])->id,
            'name' => fake()->unique()->words(2, true),
            'current_stock' => fake()->randomFloat(3, 0, 100),
            'minimum_stock' => fake()->randomFloat(3, 5, 20),
            'expiry_date' => fake()->optional()->dateTimeBetween('now', '+6 months'),
            'is_active' => true,
        ];
    }
}
