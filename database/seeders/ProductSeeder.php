<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * SEEDER-DATA-REAL.md Bagian 2: menu resmi + harga dari PDF menu
     * (Coffee, Gelato & Pastry), dengan popularity_weight dari observasi
     * laporan Moka POS "Brand Sales" (1 hari sampel, lihat kolom
     * "Qty Observasi" di dokumen). Baris yang disebut di dokumen sebagai
     * "tidak dipetakan" (By Cone - Pistachio, Allflavour, Strawberry
     * Smoothie) BUKAN baris menu dan sengaja tidak ada di sini — itu
     * catatan laporan Moka tanpa padanan menu resmi, menunggu konfirmasi
     * Owner.
     */
    public function run(): void
    {
        $products = [
            'Classic Coffee' => [
                ['name' => 'Espresso', 'price' => 26000, 'popularity_weight' => 3],
                ['name' => 'Americano Hot', 'price' => 27000, 'popularity_weight' => 4],
                ['name' => 'Americano Ice', 'price' => 28000, 'popularity_weight' => 36],
                ['name' => 'Piccolo', 'price' => 32000, 'popularity_weight' => 5],
                ['name' => 'Cappuccino Hot', 'price' => 32000, 'popularity_weight' => 3],
                ['name' => 'Cappuccino Ice', 'price' => 34000, 'popularity_weight' => 24],
                ['name' => 'Latte Hot', 'price' => 33000, 'popularity_weight' => 6],
                ['name' => 'Latte Ice', 'price' => 35000, 'popularity_weight' => 24],
                ['name' => 'Flat White', 'price' => 33000, 'popularity_weight' => 5],
            ],
            'Signature Coffee' => [
                ['name' => 'Giggle Kopi', 'price' => 33000, 'popularity_weight' => 115],
                ['name' => 'Vanila Latte', 'price' => 34000, 'popularity_weight' => 39],
                ['name' => 'Berry Latte', 'price' => 34000, 'popularity_weight' => 10],
                ['name' => 'Orange Americano', 'price' => 33000, 'popularity_weight' => 3],
                ['name' => 'Blueberry Americano', 'price' => 33000, 'popularity_weight' => 4],
                ['name' => 'Strawberry Americano', 'price' => 33000, 'popularity_weight' => 1],
                ['name' => 'Americano Coco', 'price' => 32000, 'popularity_weight' => 5],
                ['name' => 'Mocca Ice', 'price' => 35000, 'popularity_weight' => 1],
                ['name' => 'Mocca Hot', 'price' => 34000, 'popularity_weight' => 5],
                ['name' => 'Dirty Latte', 'price' => 38000, 'popularity_weight' => 1],
                ['name' => 'Affogato', 'price' => 37000, 'popularity_weight' => 5],
                ['name' => 'Mont Blanc', 'price' => 43000, 'popularity_weight' => 5],
                ['name' => 'Butterscotch', 'price' => 43000, 'popularity_weight' => 5],
                ['name' => 'Hazelnut', 'price' => 35000, 'popularity_weight' => 5],
                ['name' => 'Seasalt Caramel', 'price' => 43000, 'popularity_weight' => 5],
            ],
            'Add On Coffee' => [
                ['name' => 'Oat Milk', 'price' => 10000, 'popularity_weight' => 4],
                ['name' => 'Extra Shot - Espresso', 'price' => 15000, 'popularity_weight' => 5],
                ['name' => 'Vanilla Syrup', 'price' => 10000, 'popularity_weight' => 5],
                ['name' => 'Palm Sugar', 'price' => 10000, 'popularity_weight' => 5],
                ['name' => 'Caramel Sauce', 'price' => 9000, 'popularity_weight' => 5],
                ['name' => 'Aqua', 'price' => 8000, 'popularity_weight' => 2],
            ],
            'Matcha' => [
                ['name' => 'Matcha Latte Ice', 'price' => 35000, 'popularity_weight' => 104],
                ['name' => 'Matcha Latte Hot', 'price' => 34000, 'popularity_weight' => 4],
                ['name' => 'Matcha Strawberry', 'price' => 36000, 'popularity_weight' => 51],
                ['name' => 'Matcha Cloud', 'price' => 35000, 'popularity_weight' => 5],
            ],
            'Refreshing Soda' => [
                ['name' => 'Blue Berry Soda', 'price' => 33000, 'popularity_weight' => 6],
                ['name' => 'Strawberry Soda', 'price' => 33000, 'popularity_weight' => 3],
            ],
            'Special Smoothies' => [
                ['name' => 'Banana Strawberry Smoothie', 'price' => 37000, 'popularity_weight' => 5],
                ['name' => 'Dragon Strawberry Smoothie', 'price' => 37000, 'popularity_weight' => 5],
                ['name' => 'Banana Smoothie', 'price' => 37000, 'popularity_weight' => 5],
                ['name' => 'Mango Smoothie', 'price' => 37000, 'popularity_weight' => 5],
                ['name' => 'Dragon Banana', 'price' => 37000, 'popularity_weight' => 5],
            ],
            'Chocolate' => [
                ['name' => 'Chocolate Ice', 'price' => 35000, 'popularity_weight' => 54],
                ['name' => 'Chocolate Hot', 'price' => 34000, 'popularity_weight' => 3],
                ['name' => 'Blue Berry Choco', 'price' => 36000, 'popularity_weight' => 8],
            ],
            'Giggle Gelato' => [
                ['name' => 'Small Cup [2 Flavor]', 'price' => 33000, 'popularity_weight' => 197],
                ['name' => 'Large Cup [4 Flavor]', 'price' => 60000, 'popularity_weight' => 9],
                ['name' => 'Sugar Cone [2 Flavor]', 'price' => 33000, 'popularity_weight' => 29],
                ['name' => 'Maxy Cone [2 Flavor]', 'price' => 38000, 'popularity_weight' => 3],
                ['name' => 'Pistachio [1 Scoop]', 'price' => 22000, 'popularity_weight' => 42],
            ],
            'Add On Gelato' => [
                ['name' => 'Extra Flavor', 'price' => 17000, 'popularity_weight' => 5],
                ['name' => 'Extra Sugar Cone', 'price' => 5000, 'popularity_weight' => 2],
                ['name' => 'Extra Maxy Cone', 'price' => 8000, 'popularity_weight' => 5],
                ['name' => 'Extra Small Cup', 'price' => 5000, 'popularity_weight' => 1],
            ],
            'Premium Soft Cookies (With Gelato)' => [
                ['name' => 'Biscof Cookies (With Gelato)', 'price' => 43000, 'popularity_weight' => 5],
                ['name' => 'Double Choco Cookies (With Gelato)', 'price' => 43000, 'popularity_weight' => 5],
                ['name' => 'Matcha White Chocolate (With Gelato)', 'price' => 43000, 'popularity_weight' => 5],
            ],
            'Premium Soft Cookies' => [
                ['name' => 'Biscof Cookies', 'price' => 34000, 'popularity_weight' => 5],
                ['name' => 'Double Choco Cookies', 'price' => 34000, 'popularity_weight' => 5],
                ['name' => 'Matcha White Chocolate', 'price' => 34000, 'popularity_weight' => 5],
            ],
            'Pastry' => [
                ['name' => 'Almond Croissant', 'price' => 37000, 'popularity_weight' => 15],
                ['name' => 'Pain Au Chocolate', 'price' => 34000, 'popularity_weight' => 32],
                ['name' => 'Cinnamon Roll', 'price' => 34000, 'popularity_weight' => 31],
                ['name' => 'Plain Butter Croissant', 'price' => 32000, 'popularity_weight' => 21],
                ['name' => 'Plain Butter Croissant (With Gelato)', 'price' => 43000, 'popularity_weight' => 5],
            ],
        ];

        foreach ($products as $categoryName => $items) {
            $category = Category::where('type', 'product')->where('name', $categoryName)->first();

            foreach ($items as $item) {
                Product::firstOrCreate(
                    ['name' => $item['name']],
                    [
                        'category_id' => $category?->id,
                        'price' => $item['price'],
                        'popularity_weight' => $item['popularity_weight'],
                        'is_active' => true,
                    ],
                );
            }
        }
    }
}
