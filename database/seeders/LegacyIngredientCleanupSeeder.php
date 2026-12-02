<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use Illuminate\Database\Seeder;

/**
 * SEEDER-BAHAN-PENDUKUNG-DAN-ADONAN.md Bagian A.5: nonaktifkan ingredient
 * lama yang sudah diganti referensinya di RecipeSeeder (Bagian A.4), tapi
 * hanya kalau benar-benar sudah tidak dipakai di mana pun - recipe_items,
 * purchase_order_items, stock_movements, dan stock_opname_items dicek dulu
 * supaya tidak diam-diam mematikan ingredient yang masih punya riwayat data.
 *
 * HARUS jalan setelah RecipeSeeder/PurchaseOrderSeeder/StockOpnameSeeder di
 * DatabaseSeeder, supaya pengecekan referensi ini melihat data final, bukan
 * state di tengah seeding.
 */
class LegacyIngredientCleanupSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->legacyIngredientNames() as $name) {
            $ingredient = Ingredient::where('name', $name)->first();

            if ($ingredient === null) {
                continue;
            }

            if ($this->isStillReferenced($ingredient)) {
                $this->command?->warn("LegacyIngredientCleanupSeeder: \"{$name}\" masih punya referensi data, tidak dinonaktifkan.");

                continue;
            }

            $ingredient->update(['is_active' => false]);
        }
    }

    /**
     * @return array<int, string>
     */
    private function legacyIngredientNames(): array
    {
        return [
            // SEEDER-BAHAN-PENDUKUNG-DAN-ADONAN.md Bagian A: adonan pastry sekarang
            // dibuat sendiri dari bahan dasar (Bagian A.1-A.3), bukan lagi dibeli jadi.
            'Adonan Croissant Beku',
            'Adonan Cinnamon Roll Beku',
            'Adonan Cookies Beku',
        ];
    }

    private function isStillReferenced(Ingredient $ingredient): bool
    {
        return $ingredient->recipeItems()->exists()
            || $ingredient->purchaseOrderItems()->exists()
            || $ingredient->stockMovements()->exists()
            || $ingredient->stockOpnameItems()->exists();
    }
}
