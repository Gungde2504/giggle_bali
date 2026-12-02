<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use Illuminate\Database\Seeder;

/**
 * SEEDER-STAFF-GUDANG.md Bagian 2: stok awal (current_stock, minimum_stock,
 * expiry_date) untuk bahan baku yang sudah dibuat IngredientSeeder/
 * GelatoFlavorIngredientSeeder. HARUS jalan setelah kedua seeder itu -
 * update() berdasar `name`, bukan create() baris baru.
 *
 * expiry_date dihitung dari now()->addDays(n) saat seeding (bukan tanggal
 * statis) supaya tidak basi tiap kali migrate:fresh --seed diulang.
 *
 * "Buah Pisang", "Buah Mangga", "Buah Naga/Dragon Fruit" di tabel dokumen
 * merujuk ke ingredient "Buah Pisang (Smoothie)", "Buah Mangga (Smoothie)",
 * "Buah Naga/Dragon Fruit (Smoothie)" di IngredientSeeder - nama beda cuma
 * karena suffix "(Smoothie)", bahan yang sama (dikonfirmasi user, bukan
 * ditebak).
 */
class IngredientStockSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->stocks() as $name => [$currentStock, $minimumStock, $expiryDays]) {
            $ingredient = Ingredient::where('name', $name)->first();

            if ($ingredient === null) {
                $this->command?->warn("IngredientStockSeeder: bahan \"{$name}\" tidak ditemukan, dilewati.");

                continue;
            }

            $ingredient->update([
                'current_stock' => $currentStock,
                'minimum_stock' => $minimumStock,
                'expiry_date' => $expiryDays !== null ? now()->addDays($expiryDays)->toDateString() : null,
            ]);
        }
    }

    /**
     * @return array<string, array{0: float, 1: float, 2: int|null}>
     */
    private function stocks(): array
    {
        return [
            // Kopi & Susu Dasar
            'Biji Kopi (Espresso Base)' => [15000, 3000, null],
            'Susu UHT Full Cream' => [40000, 8000, 14],
            'Susu Oat' => [10000, 2000, 20],
            'Es Batu' => [50000, 10000, null],
            'Air Mineral' => [60000, 10000, null],

            // Sirup & Rasa
            'Sirup Vanilla' => [5000, 1000, 180],
            'Sirup Caramel' => [5000, 1000, 180],
            'Gula Aren/Palm Sugar' => [5000, 1000, null],
            'Bubuk Matcha' => [3000, 500, 365],
            'Bubuk Cokelat' => [4000, 800, 365],
            'Sirup Blueberry' => [4000, 800, 180],
            'Sirup Strawberry' => [4000, 800, 180],
            'Sirup Berry Mix' => [3000, 600, 180],
            'Sirup Orange' => [3000, 600, 180],
            'Sirup Hazelnut' => [3000, 600, 180],
            'Sirup Butterscotch' => [3000, 600, 180],
            'Garam (Seasalt Caramel)' => [2000, 300, null],
            'Buah Pisang (Smoothie)' => [3000, 500, 5],
            'Buah Mangga (Smoothie)' => [3000, 500, 5],
            'Buah Naga/Dragon Fruit (Smoothie)' => [3000, 500, 5],

            // Rasa Gelato (14 item)
            'Vanilla' => [2000, 400, 90],
            'Strawberry Yoghurt Honey' => [2000, 400, 90],
            'Seasalt Caramel' => [2000, 400, 90],
            'Lemon' => [2000, 400, 90],
            'Pistachio' => [2500, 400, 90],
            'Bubble Gum' => [1500, 300, 90],
            'Nutella' => [2500, 400, 90],
            'Cookies' => [2000, 400, 90],
            'Lotus Biscof' => [2000, 400, 90],
            'Tiramisu' => [1500, 300, 90],
            'Wildberry Cheese Cheesecake' => [1500, 300, 90],
            'Mango' => [2000, 400, 90],
            'Hazelnut' => [2000, 400, 90],
            'Chocomint' => [1500, 300, 90],

            // Kemasan/Topping
            'Cup Kecil (Small Cup)' => [300, 50, null],
            'Cup Besar (Large Cup)' => [150, 30, null],
            'Sugar Cone' => [200, 40, null],
            'Maxy Cone' => [150, 30, null],
            'Cup Minuman 16oz' => [500, 100, null],
            'Cup Minuman 22oz' => [200, 40, null],
            'Tutup Cup' => [700, 100, null],
            'Sedotan' => [700, 100, null],

            // Bahan Pastry & Cookies
            'Cokelat Batang (Pain au Chocolate)' => [2000, 400, 180],
            'Biscof Spread' => [2000, 400, 180],
            'Double Choco Chip' => [2000, 400, 180],
            'White Chocolate Chip' => [2000, 400, 180],

            // SEEDER-BAHAN-PENDUKUNG-DAN-ADONAN.md Bagian A.2/A.5: "Adonan
            // Croissant/Cinnamon Roll/Cookies Beku" (nama lama, dibeli jadi) sudah
            // dinonaktifkan - diganti 3 ingredient hasil adonan buatan sendiri, pola
            // sama seperti Cold Brew/Gelato Base (current_stock = 0 dulu, diisi
            // otomatis saat SEEDER-BOM-PRODUKSI.md Bagian 6 dikerjakan).
            'Lembaran Adonan Croissant' => [0, 0, null],
            'Gulungan Adonan Cinnamon' => [0, 0, null],
            'Adonan Cookies Siap Panggang' => [0, 0, null],
        ];
    }
}
