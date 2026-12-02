<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Ingredient;
use App\Models\User;
use App\Services\Inventory\StockOpnameService;
use Illuminate\Database\Seeder;

/**
 * SEEDER-STAFF-GUDANG.md Bagian 4: satu contoh stock opname mingguan dengan
 * 2 baris selisih (Biji Kopi, Sirup Blueberry), sisanya pas (Cup Minuman
 * 16oz, Sugar Cone). WAJIB lewat StockOpnameService::record() (bukan
 * Model::create() langsung) supaya StockMovement & current_stock ikut
 * konsisten (§8.10, lihat Bagian 0.2).
 *
 * physical_quantity dihitung dari current_stock ingredient SAAT SEEDING
 * ini jalan (bukan angka statis), supaya tetap valid berapa pun urutan
 * seeder sebelumnya dijalankan.
 */
class StockOpnameSeeder extends Seeder
{
    public function run(): void
    {
        $staffGudang = User::where('role', Role::StaffGudang)->first();

        if ($staffGudang === null) {
            $this->command?->warn('StockOpnameSeeder: user Staff Gudang tidak ditemukan, dilewati.');

            return;
        }

        $items = [];

        foreach ($this->selisih() as $name => [$delta, $reason]) {
            $ingredient = Ingredient::where('name', $name)->first();

            if ($ingredient === null) {
                $this->command?->warn("StockOpnameSeeder: bahan \"{$name}\" tidak ditemukan, dilewati.");

                continue;
            }

            $items[] = [
                'ingredient_id' => $ingredient->id,
                'physical_quantity' => (float) $ingredient->current_stock + $delta,
                'reason' => $reason,
            ];
        }

        if ($items === []) {
            return;
        }

        app(StockOpnameService::class)->record($items, $staffGudang->id, 'Stock opname mingguan rutin');
    }

    /**
     * Selisih fisik dari current_stock saat ini (negatif = kurang dari
     * sistem), beserta alasan. 0 = stok fisik sama persis dengan sistem.
     *
     * @return array<string, array{0: float, 1: string|null}>
     */
    private function selisih(): array
    {
        return [
            'Biji Kopi (Espresso Base)' => [-300, 'Penyusutan saat roasting/penyimpanan'],
            'Sirup Blueberry' => [-150, 'Tumpah saat pemindahan wadah'],
            'Cup Minuman 16oz' => [0, null],
            'Sugar Cone' => [0, null],
        ];
    }
}
