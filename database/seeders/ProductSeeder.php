<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $minuman = Category::where('type', 'product')->where('name', 'Minuman')->first();
        $makanan = Category::where('type', 'product')->where('name', 'Makanan')->first();

        $products = [
            ['category_id' => $minuman?->id, 'name' => 'Matcha Latte', 'price' => 32000],
            ['category_id' => $minuman?->id, 'name' => 'Es Kopi Susu', 'price' => 25000],
            ['category_id' => $minuman?->id, 'name' => 'Americano', 'price' => 22000],
            ['category_id' => $makanan?->id, 'name' => 'Croissant', 'price' => 28000],
            ['category_id' => $makanan?->id, 'name' => 'Nasi Goreng Giggle', 'price' => 35000],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(
                ['name' => $product['name']],
                ['category_id' => $product['category_id'], 'price' => $product['price'], 'is_active' => true],
            );
        }
    }
}
