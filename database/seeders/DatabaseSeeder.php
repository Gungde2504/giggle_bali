<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleUserSeeder::class,
            CategorySeeder::class,
            UnitSeeder::class,
            IngredientSeeder::class,
            GelatoFlavorIngredientSeeder::class,
            SupplierSeeder::class,
            IngredientStockSeeder::class,
            ProductSeeder::class,
            SemiFinishedProductSeeder::class,
            RecipeSeeder::class,
            PurchaseOrderSeeder::class,
            StockOpnameSeeder::class,
            LegacyIngredientCleanupSeeder::class,
        ]);
    }
}
