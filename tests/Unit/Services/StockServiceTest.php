<?php

namespace Tests\Unit\Services;

use App\Enums\StockMovementType;
use App\Models\Ingredient;
use App\Models\Unit;
use App\Services\Inventory\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

/**
 * Aturan bisnis §8.8: StockService adalah satu-satunya titik
 * pengurangan stok bahan baku.
 */
class StockServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_reduce_decreases_stock_and_records_movement(): void
    {
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $ingredient = Ingredient::factory()->create(['unit_id' => $unit->id, 'current_stock' => 1000]);

        $movement = (new StockService)->reduce($ingredient, 300, StockMovementType::Out, null, null, 'Test pemakaian');

        $this->assertEquals(700, $ingredient->refresh()->current_stock);
        $this->assertSame(StockMovementType::Out, $movement->type);
        $this->assertEquals(300, $movement->quantity);
        $this->assertEquals(700, $movement->balance_after);
    }

    public function test_reduce_throws_when_stock_is_insufficient(): void
    {
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $ingredient = Ingredient::factory()->create(['unit_id' => $unit->id, 'current_stock' => 50]);

        try {
            (new StockService)->reduce($ingredient, 100, StockMovementType::Out, null, null);
            $this->fail('Expected ValidationException was not thrown.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('quantity', $e->errors());
        }

        $this->assertEquals(50, $ingredient->refresh()->current_stock);
        $this->assertDatabaseCount('stock_movements', 0);
    }
}