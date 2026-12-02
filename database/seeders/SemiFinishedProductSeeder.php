<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * SEEDER-BOM-PRODUKSI.md Bagian 3: produk "setengah jadi" (batch pagi) -
 * cold brew/gelato base yang diproduksi internal oleh Staff Produksi,
 * bukan dijual ke pelanggan. `is_active = false` + `is_semi_finished = true`
 * supaya tidak pernah dipilih generator transaksi dummy (lihat
 * Product::scopeSellable(), PENYESUAIAN-TA.md Bagian 3). `price = 0` karena
 * tidak ada transaksi penjualan untuk item ini.
 *
 * SEEDER-STAFF-GUDANG.md Bagian 0.1: "Sirup Vanilla (Batch Pagi)" dan
 * "Sirup Caramel (Batch Pagi)" DIBATALKAN sebagai produk semi-finished -
 * sirup dianggap bahan baku yang dibeli jadi dari pemasok, bukan produksi
 * batch internal.
 */
class SemiFinishedProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'Cold Brew Concentrate (Batch Pagi)', 'category' => 'Classic Coffee'],
            ['name' => 'Gelato Base Mix (Batch Pagi)', 'category' => 'Giggle Gelato'],
            // SEEDER-BAHAN-PENDUKUNG-DAN-ADONAN.md Bagian A.2: adonan pastry yang
            // sekarang dibuat sendiri dari bahan dasar (bukan lagi beli jadi).
            ['name' => 'Adonan Croissant (Batch Pagi)', 'category' => 'Pastry'],
            ['name' => 'Adonan Cinnamon Roll (Batch Pagi)', 'category' => 'Pastry'],
            ['name' => 'Adonan Cookies (Batch Pagi)', 'category' => 'Premium Soft Cookies'],
        ];

        foreach ($products as $item) {
            $category = Category::where('type', 'product')->where('name', $item['category'])->first();

            Product::firstOrCreate(
                ['name' => $item['name']],
                [
                    'category_id' => $category?->id,
                    'price' => 0,
                    'is_active' => false,
                    'is_semi_finished' => true,
                ],
            );
        }
    }
}
