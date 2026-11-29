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
            CategorySeeder::class,
            ProductSeeder::class,
            GelatoFlavorIngredientSeeder::class,
            RoleUserSeeder::class,
            IngredientSeeder::class,
            ProductRecipeSeeder::class,
        ]);
    }
}
