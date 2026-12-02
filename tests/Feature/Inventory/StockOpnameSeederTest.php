<?php

namespace Tests\Feature\Inventory;

use App\Models\Ingredient;
use App\Models\StockOpname;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * SEEDER-STAFF-GUDANG.md Bagian 4 & 6: contoh stock opname harus lewat
 * StockOpnameService::record() (bukan insert mentah), sehingga hanya bahan
 * yang punya selisih yang menghasilkan stock_movements type `adjustment`.
 */
class StockOpnameSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_stock_opname_has_four_items_with_correct_difference(): void
    {
        $this->seed(DatabaseSeeder::class);

        $opname = StockOpname::with('items.ingredient')->first();

        $this->assertNotNull($opname);
        $this->assertSame(4, $opname->items->count());

        $byName = $opname->items->mapWithKeys(fn ($item) => [$item->ingredient->name => $item]);

        $this->assertSame(-300.0, (float) $byName['Biji Kopi (Espresso Base)']->difference);
        $this->assertSame(-150.0, (float) $byName['Sirup Blueberry']->difference);
        $this->assertSame(0.0, (float) $byName['Cup Minuman 16oz']->difference);
        $this->assertSame(0.0, (float) $byName['Sugar Cone']->difference);
    }

    public function test_only_items_with_difference_create_stock_movement_adjustment(): void
    {
        $this->seed(DatabaseSeeder::class);

        foreach (['Biji Kopi (Espresso Base)', 'Sirup Blueberry'] as $name) {
            $ingredient = Ingredient::where('name', $name)->first();

            $this->assertDatabaseHas('stock_movements', [
                'ingredient_id' => $ingredient->id,
                'type' => 'adjustment',
            ]);
        }

        foreach (['Cup Minuman 16oz', 'Sugar Cone'] as $name) {
            $ingredient = Ingredient::where('name', $name)->first();

            $this->assertDatabaseMissing('stock_movements', [
                'ingredient_id' => $ingredient->id,
                'type' => 'adjustment',
            ]);
        }
    }
}
