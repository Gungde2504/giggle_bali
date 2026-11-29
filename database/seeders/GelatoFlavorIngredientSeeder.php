<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class GelatoFlavorIngredientSeeder extends Seeder
{
    /**
     * SEEDER-DATA-REAL.md Bagian 3: 14 rasa gelato dimodelkan sebagai
     * bahan baku (ingredient), bukan produk/SKU terpisah per rasa,
     * karena laporan Moka POS Giggle Bali tidak mencatat rasa yang
     * dipilih pelanggan per baris transaksi (hanya format cup/cone-nya).
     * Stok awal dan resep aktualnya belum divalidasi ke Staff Produksi -
     * baris ingredient ini hanya disiapkan dulu (current_stock 0).
     */
    public function run(): void
    {
        $gram = Unit::firstOrCreate(['symbol' => 'g'], ['name' => 'Gram']);
        $category = Category::firstOrCreate(['type' => 'ingredient', 'name' => 'Rasa Gelato']);

        $flavors = [
            'Vanilla',
            'Strawberry Yoghurt Honey',
            'Seasalt Caramel',
            'Lemon',
            'Pistachio',
            'Bubble Gum',
            'Nutella',
            'Cookies',
            'Lotus Biscof',
            'Tiramisu',
            'Wildberry Cheese Cheesecake',
            'Mango',
            'Hazelnut',
            'Chocomint',
        ];

        foreach ($flavors as $flavor) {
            Ingredient::firstOrCreate(
                ['name' => $flavor],
                [
                    'category_id' => $category->id,
                    'unit_id' => $gram->id,
                    'current_stock' => 0,
                    'minimum_stock' => 0,
                    'is_active' => true,
                ],
            );
        }
    }
}
