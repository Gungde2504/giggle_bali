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

        $this->seedRecipeIngredients();
    }

    /**
     * SEEDER-BOM-PRODUKSI.md Bagian 2: bahan baku untuk resep menu real
     * (Template A-I di RecipeSeeder). current_stock/minimum_stock belum
     * divalidasi ke Staff Produksi - disiapkan 0 dulu (pola sama seperti
     * GelatoFlavorIngredientSeeder), bukan ditebak sendiri.
     *
     * "Bubuk Matcha" sudah ada (dibuat di atas, kategori lama "Bahan
     * Minuman") - dipindah ke kategori baru "Sirup & Rasa" di sini tanpa
     * mengubah current_stock/minimum_stock-nya. "Biji Kopi (Espresso Base)"
     * sengaja dibuat sebagai ingredient BARU, terpisah dari "Biji Kopi"
     * lama (nama beda, bukan baris yang sama) - keputusan user, bukan
     * ditebak.
     */
    private function seedRecipeIngredients(): void
    {
        $gram = Unit::where('symbol', 'g')->first();
        $ml = Unit::where('symbol', 'ml')->first();
        $pcs = Unit::where('symbol', 'pcs')->first();

        $kopiSusu = Category::firstOrCreate(['type' => 'ingredient', 'name' => 'Kopi & Susu Dasar']);
        $sirupRasa = Category::firstOrCreate(['type' => 'ingredient', 'name' => 'Sirup & Rasa']);
        $kemasanTopping = Category::firstOrCreate(['type' => 'ingredient', 'name' => 'Kemasan/Topping']);
        $pastryCookies = Category::firstOrCreate(['type' => 'ingredient', 'name' => 'Bahan Pastry & Cookies']);
        $produksiBatch = Category::firstOrCreate(['type' => 'ingredient', 'name' => 'Bahan Produksi Batch']);

        Ingredient::where('name', 'Bubuk Matcha')->update(['category_id' => $sirupRasa->id]);

        $newIngredients = [
            // Kopi & Susu Dasar
            ['category_id' => $kopiSusu->id, 'unit_id' => $gram?->id, 'name' => 'Biji Kopi (Espresso Base)'],
            ['category_id' => $kopiSusu->id, 'unit_id' => $ml?->id, 'name' => 'Susu UHT Full Cream'],
            ['category_id' => $kopiSusu->id, 'unit_id' => $ml?->id, 'name' => 'Susu Oat'],
            ['category_id' => $kopiSusu->id, 'unit_id' => $gram?->id, 'name' => 'Es Batu'],
            ['category_id' => $kopiSusu->id, 'unit_id' => $ml?->id, 'name' => 'Air Mineral'],

            // Sirup & Rasa (Coffee/Soda/Smoothie) - "Bubuk Matcha" tidak diulang di sini, sudah ditangani di atas.
            ['category_id' => $sirupRasa->id, 'unit_id' => $ml?->id, 'name' => 'Sirup Vanilla'],
            ['category_id' => $sirupRasa->id, 'unit_id' => $ml?->id, 'name' => 'Sirup Caramel'],
            ['category_id' => $sirupRasa->id, 'unit_id' => $ml?->id, 'name' => 'Gula Aren/Palm Sugar'],
            ['category_id' => $sirupRasa->id, 'unit_id' => $gram?->id, 'name' => 'Bubuk Cokelat'],
            ['category_id' => $sirupRasa->id, 'unit_id' => $ml?->id, 'name' => 'Sirup Blueberry'],
            ['category_id' => $sirupRasa->id, 'unit_id' => $ml?->id, 'name' => 'Sirup Strawberry'],
            ['category_id' => $sirupRasa->id, 'unit_id' => $ml?->id, 'name' => 'Sirup Berry Mix'],
            ['category_id' => $sirupRasa->id, 'unit_id' => $ml?->id, 'name' => 'Sirup Orange'],
            ['category_id' => $sirupRasa->id, 'unit_id' => $ml?->id, 'name' => 'Sirup Hazelnut'],
            ['category_id' => $sirupRasa->id, 'unit_id' => $ml?->id, 'name' => 'Sirup Butterscotch'],
            ['category_id' => $sirupRasa->id, 'unit_id' => $gram?->id, 'name' => 'Garam (Seasalt Caramel)'],
            ['category_id' => $sirupRasa->id, 'unit_id' => $gram?->id, 'name' => 'Buah Pisang (Smoothie)'],
            ['category_id' => $sirupRasa->id, 'unit_id' => $gram?->id, 'name' => 'Buah Mangga (Smoothie)'],
            ['category_id' => $sirupRasa->id, 'unit_id' => $gram?->id, 'name' => 'Buah Naga/Dragon Fruit (Smoothie)'],

            // SEEDER-BAHAN-PENDUKUNG-DAN-ADONAN.md Bagian B.2: topping untuk
            // perbaikan resep Mont Blanc/Matcha Cloud (+ opsional Dirty Latte).
            ['category_id' => $sirupRasa->id, 'unit_id' => $gram?->id, 'name' => 'Krim Kastanye (Chestnut Cream)'],
            ['category_id' => $sirupRasa->id, 'unit_id' => $gram?->id, 'name' => 'Krim Kocok (Whipped Cream)'],

            // SEEDER-BAHAN-PENDUKUNG-DAN-ADONAN.md Bagian B.3: pemanis netral dasar
            // untuk soda/smoothie, terpisah dari sirup rasa yang sudah ada - sengaja
            // TIDAK dipakai di resep kopi dasar (lihat RecipeSeeder).
            ['category_id' => $sirupRasa->id, 'unit_id' => $ml?->id, 'name' => 'Sirup Gula Dasar (Simple Syrup)'],

            // Kemasan/Topping
            ['category_id' => $kemasanTopping->id, 'unit_id' => $pcs?->id, 'name' => 'Cup Kecil (Small Cup)'],
            ['category_id' => $kemasanTopping->id, 'unit_id' => $pcs?->id, 'name' => 'Cup Besar (Large Cup)'],
            ['category_id' => $kemasanTopping->id, 'unit_id' => $pcs?->id, 'name' => 'Sugar Cone'],
            ['category_id' => $kemasanTopping->id, 'unit_id' => $pcs?->id, 'name' => 'Maxy Cone'],
            ['category_id' => $kemasanTopping->id, 'unit_id' => $pcs?->id, 'name' => 'Cup Minuman 16oz'],
            ['category_id' => $kemasanTopping->id, 'unit_id' => $pcs?->id, 'name' => 'Cup Minuman 22oz'],
            ['category_id' => $kemasanTopping->id, 'unit_id' => $pcs?->id, 'name' => 'Tutup Cup'],
            ['category_id' => $kemasanTopping->id, 'unit_id' => $pcs?->id, 'name' => 'Sedotan'],

            // SEEDER-BAHAN-PENDUKUNG-DAN-ADONAN.md Bagian B.1: kemasan/consumable
            // tambahan - lihat RecipeSeeder untuk daftar produk yang memakainya.
            ['category_id' => $kemasanTopping->id, 'unit_id' => $pcs?->id, 'name' => 'Tisu'],
            ['category_id' => $kemasanTopping->id, 'unit_id' => $pcs?->id, 'name' => 'Kantong Kertas Pastry'],
            ['category_id' => $kemasanTopping->id, 'unit_id' => $pcs?->id, 'name' => 'Sendok Gelato'],
            ['category_id' => $kemasanTopping->id, 'unit_id' => $pcs?->id, 'name' => 'Stiker Label Cup'],

            // Bahan Pastry & Cookies
            // "Adonan Croissant/Cinnamon Roll/Cookies Beku" tetap dibuat di sini (riwayat
            // data, bukan dihapus) tapi dinonaktifkan belakangan oleh
            // LegacyIngredientCleanupSeeder - SEEDER-BAHAN-PENDUKUNG-DAN-ADONAN.md Bagian
            // A.5 (adonan sekarang dibuat sendiri, bukan beli jadi, lihat Bagian A.1-A.3).
            ['category_id' => $pastryCookies->id, 'unit_id' => $pcs?->id, 'name' => 'Adonan Croissant Beku'],
            ['category_id' => $pastryCookies->id, 'unit_id' => $gram?->id, 'name' => 'Cokelat Batang (Pain au Chocolate)'],
            ['category_id' => $pastryCookies->id, 'unit_id' => $pcs?->id, 'name' => 'Adonan Cinnamon Roll Beku'],
            ['category_id' => $pastryCookies->id, 'unit_id' => $pcs?->id, 'name' => 'Adonan Cookies Beku'],
            ['category_id' => $pastryCookies->id, 'unit_id' => $gram?->id, 'name' => 'Biscof Spread'],
            ['category_id' => $pastryCookies->id, 'unit_id' => $gram?->id, 'name' => 'Double Choco Chip'],
            ['category_id' => $pastryCookies->id, 'unit_id' => $gram?->id, 'name' => 'White Chocolate Chip'],

            // Bahan Pastry & Cookies - SEEDER-BAHAN-PENDUKUNG-DAN-ADONAN.md Bagian A.1:
            // bahan dasar untuk adonan pastry/cookies yang sekarang dibuat sendiri.
            // "Susu UHT Full Cream" dan "Air Mineral" di-reuse dari Kopi & Susu Dasar di
            // atas, tidak dibuat ulang.
            ['category_id' => $pastryCookies->id, 'unit_id' => $gram?->id, 'name' => 'Tepung Terigu Protein Tinggi'],
            ['category_id' => $pastryCookies->id, 'unit_id' => $gram?->id, 'name' => 'Mentega Tawar (Unsalted Butter)'],
            ['category_id' => $pastryCookies->id, 'unit_id' => $gram?->id, 'name' => 'Ragi Instan'],
            ['category_id' => $pastryCookies->id, 'unit_id' => $gram?->id, 'name' => 'Gula Pasir'],
            ['category_id' => $pastryCookies->id, 'unit_id' => $gram?->id, 'name' => 'Gula Coklat/Brown Sugar'],
            ['category_id' => $pastryCookies->id, 'unit_id' => $gram?->id, 'name' => 'Garam'],
            ['category_id' => $pastryCookies->id, 'unit_id' => $gram?->id, 'name' => 'Telur Ayam (Kocok Lepas)'],
            ['category_id' => $pastryCookies->id, 'unit_id' => $gram?->id, 'name' => 'Baking Soda'],
            ['category_id' => $pastryCookies->id, 'unit_id' => $gram?->id, 'name' => 'Baking Powder'],
            ['category_id' => $pastryCookies->id, 'unit_id' => $gram?->id, 'name' => 'Bubuk Vanili'],
            ['category_id' => $pastryCookies->id, 'unit_id' => $gram?->id, 'name' => 'Bubuk Kayu Manis'],

            // Bahan Produksi Batch (Semi-Finished) - output batch pagi, dikonsumsi resep lain (RecipeSeeder).
            ['category_id' => $produksiBatch->id, 'unit_id' => $ml?->id, 'name' => 'Kopi Seduh Dingin (Cold Brew Concentrate)'],
            ['category_id' => $produksiBatch->id, 'unit_id' => $ml?->id, 'name' => 'Basis Gelato Netral (Gelato Base Mix)'],
            // Bagian A.2: hasil produksi adonan pastry (nama BEDA dari product
            // semi-finished-nya di SemiFinishedProductSeeder, sama seperti pola Cold
            // Brew/Gelato Base) - current_stock = 0 dulu, diisi otomatis saat
            // SEEDER-BOM-PRODUKSI.md Bagian 6 dikerjakan (scheduler produksi harian).
            ['category_id' => $produksiBatch->id, 'unit_id' => $pcs?->id, 'name' => 'Lembaran Adonan Croissant'],
            ['category_id' => $produksiBatch->id, 'unit_id' => $pcs?->id, 'name' => 'Gulungan Adonan Cinnamon'],
            ['category_id' => $produksiBatch->id, 'unit_id' => $pcs?->id, 'name' => 'Adonan Cookies Siap Panggang'],
        ];

        foreach ($newIngredients as $ingredient) {
            Ingredient::firstOrCreate(
                ['name' => $ingredient['name']],
                [
                    'category_id' => $ingredient['category_id'],
                    'unit_id' => $ingredient['unit_id'],
                    'current_stock' => 0,
                    'minimum_stock' => 0,
                    'is_active' => true,
                ],
            );
        }
    }
}
