<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['type' => 'product', 'name' => 'Minuman'],
            ['type' => 'product', 'name' => 'Makanan'],
            ['type' => 'product', 'name' => 'Dessert'],
            ['type' => 'ingredient', 'name' => 'Bahan Minuman'],
            ['type' => 'ingredient', 'name' => 'Bahan Makanan'],
            ['type' => 'ingredient', 'name' => 'Kemasan'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate($category);
        }
    }
}
