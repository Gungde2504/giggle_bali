<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use App\Models\Product;
use App\Models\ProductRecipe;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class ProductRecipeSeeder extends Seeder
{
    /**
     * Contoh resep mengikuti ilustrasi ALUR_PROSES.md §5: 1 Matcha Latte
     * membutuhkan 10 gram matcha dan 150 ml susu.
     */
    public function run(): void
    {
        $gram = Unit::where('symbol', 'g')->first();
        $ml = Unit::where('symbol', 'ml')->first();

        $recipes = [
            'Matcha Latte' => [
                ['ingredient' => 'Bubuk Matcha', 'unit_id' => $gram?->id, 'quantity' => 10],
                ['ingredient' => 'Susu Segar', 'unit_id' => $ml?->id, 'quantity' => 150],
            ],
            'Es Kopi Susu' => [
                ['ingredient' => 'Biji Kopi', 'unit_id' => $gram?->id, 'quantity' => 18],
                ['ingredient' => 'Susu Segar', 'unit_id' => $ml?->id, 'quantity' => 120],
            ],
        ];

        foreach ($recipes as $productName => $items) {
            $product = Product::where('name', $productName)->first();

            if ($product === null) {
                continue;
            }

            $recipe = ProductRecipe::firstOrCreate(
                ['product_id' => $product->id, 'is_active' => true],
                ['effective_date' => now()->toDateString()],
            );

            foreach ($items as $item) {
                $ingredient = Ingredient::where('name', $item['ingredient'])->first();

                if ($ingredient === null) {
                    continue;
                }

                $recipe->items()->firstOrCreate(
                    ['ingredient_id' => $ingredient->id],
                    ['unit_id' => $item['unit_id'], 'quantity' => $item['quantity']],
                );
            }
        }
    }
}
