<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Seeder;

/**
 * SEEDER-BOM-PRODUKSI.md Bagian 1: satuan dasar dipakai ingredient &
 * recipe_items. firstOrCreate by symbol supaya tidak dobel dengan Unit
 * yang sudah dibuat inline oleh IngredientSeeder/GelatoFlavorIngredientSeeder
 * lama (g/ml/pcs) - harus jalan SEBELUM seeder lain supaya nama kanonik
 * (mis. "Buah/Pcs") yang menang, bukan nama singkat dari seeder lama.
 */
class UnitSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            ['symbol' => 'g', 'name' => 'Gram'],
            ['symbol' => 'ml', 'name' => 'Mililiter'],
            ['symbol' => 'l', 'name' => 'Liter'],
            ['symbol' => 'kg', 'name' => 'Kilogram'],
            ['symbol' => 'pcs', 'name' => 'Buah/Pcs'],
            ['symbol' => 'tsp', 'name' => 'Sendok Teh'],
            ['symbol' => 'tbsp', 'name' => 'Sendok Makan'],
        ];

        foreach ($units as $unit) {
            Unit::firstOrCreate(['symbol' => $unit['symbol']], ['name' => $unit['name']]);
        }
    }
}
