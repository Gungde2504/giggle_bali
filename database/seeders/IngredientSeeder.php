<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class IngredientSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            'g' => 'Gram',
            'ml' => 'Mililiter',
            'pcs' => 'Pcs',
        ];

        foreach ($units as $symbol => $name) {
            Unit::firstOrCreate(['symbol' => $symbol], ['name' => $name]);
        }

        $gram = Unit::where('symbol', 'g')->first();
        $ml = Unit::where('symbol', 'ml')->first();
        $pcs = Unit::where('symbol', 'pcs')->first();

        $bahanMinuman = Category::where('type', 'ingredient')->where('name', 'Bahan Minuman')->first();
        $bahanMakanan = Category::where('type', 'ingredient')->where('name', 'Bahan Makanan')->first();
        $kemasan = Category::where('type', 'ingredient')->where('name', 'Kemasan')->first();

        $ingredients = [
            ['category_id' => $bahanMinuman?->id, 'unit_id' => $gram?->id, 'name' => 'Bubuk Matcha', 'current_stock' => 1000, 'minimum_stock' => 200],
            ['category_id' => $bahanMinuman?->id, 'unit_id' => $ml?->id, 'name' => 'Susu Segar', 'current_stock' => 15000, 'minimum_stock' => 3000],
            ['category_id' => $bahanMinuman?->id, 'unit_id' => $gram?->id, 'name' => 'Biji Kopi', 'current_stock' => 5000, 'minimum_stock' => 1000],
            ['category_id' => $bahanMakanan?->id, 'unit_id' => $gram?->id, 'name' => 'Tepung Terigu', 'current_stock' => 8000, 'minimum_stock' => 2000],
            ['category_id' => $bahanMakanan?->id, 'unit_id' => $gram?->id, 'name' => 'Mentega', 'current_stock' => 3000, 'minimum_stock' => 500],
            ['category_id' => $bahanMakanan?->id, 'unit_id' => $gram?->id, 'name' => 'Beras', 'current_stock' => 10000, 'minimum_stock' => 2000],
            ['category_id' => $kemasan?->id, 'unit_id' => $pcs?->id, 'name' => 'Cup Plastik 16oz', 'current_stock' => 500, 'minimum_stock' => 100],
        ];

        foreach ($ingredients as $ingredient) {
            Ingredient::firstOrCreate(
                ['name' => $ingredient['name']],
                [
                    'category_id' => $ingredient['category_id'],
                    'unit_id' => $ingredient['unit_id'],
                    'current_stock' => $ingredient['current_stock'],
                    'minimum_stock' => $ingredient['minimum_stock'],
                    'is_active' => true,
                ],
            );
        }
    }
}
