<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * SEEDER-DATA-REAL.md Bagian 1: 12 kategori menu resmi Giggle Bali
     * (PDF "A4 - 25" Coffee, "A4 - 26" Gelato & Pastry), ditambah kategori
     * bahan baku "Rasa Gelato" untuk Bagian 3 (14 rasa gelato sebagai
     * ingredient). Kategori bahan lain (Bahan Minuman/Bahan Makanan/
     * Kemasan) dipertahankan karena masih dipakai IngredientSeeder.
     *
     * SEEDER-BOM-PRODUKSI.md Bagian 2: 5 kategori bahan baku tambahan untuk
     * resep menu (Kopi & Susu Dasar, Sirup & Rasa, Kemasan/Topping, Bahan
     * Pastry & Cookies, Bahan Produksi Batch) - dibiarkan terpisah dari
     * kategori ingredient lama (Bahan Minuman/Bahan Makanan/Kemasan) karena
     * namanya tidak identik, bukan pengganti.
     */
    public function run(): void
    {
        $categories = [
            ['type' => 'product', 'name' => 'Classic Coffee'],
            ['type' => 'product', 'name' => 'Signature Coffee'],
            ['type' => 'product', 'name' => 'Add On Coffee'],
            ['type' => 'product', 'name' => 'Matcha'],
            ['type' => 'product', 'name' => 'Refreshing Soda'],
            ['type' => 'product', 'name' => 'Special Smoothies'],
            ['type' => 'product', 'name' => 'Chocolate'],
            ['type' => 'product', 'name' => 'Giggle Gelato'],
            ['type' => 'product', 'name' => 'Add On Gelato'],
            ['type' => 'product', 'name' => 'Premium Soft Cookies (With Gelato)'],
            ['type' => 'product', 'name' => 'Premium Soft Cookies'],
            ['type' => 'product', 'name' => 'Pastry'],
            ['type' => 'ingredient', 'name' => 'Bahan Minuman'],
            ['type' => 'ingredient', 'name' => 'Bahan Makanan'],
            ['type' => 'ingredient', 'name' => 'Kemasan'],
            ['type' => 'ingredient', 'name' => 'Rasa Gelato'],
            ['type' => 'ingredient', 'name' => 'Kopi & Susu Dasar'],
            ['type' => 'ingredient', 'name' => 'Sirup & Rasa'],
            ['type' => 'ingredient', 'name' => 'Kemasan/Topping'],
            ['type' => 'ingredient', 'name' => 'Bahan Pastry & Cookies'],
            ['type' => 'ingredient', 'name' => 'Bahan Produksi Batch'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate($category);
        }
    }
}
