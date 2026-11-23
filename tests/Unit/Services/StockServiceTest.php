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
 * perubahan stok bahan baku (pengurangan, penambahan, penyesuaian).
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

    public function test_increase_adds_stock_and_records_movement(): void
    {
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $ingredient = Ingredient::factory()->create(['unit_id' => $unit->id, 'current_stock' => 200]);

        $movement = (new StockService)->increase($ingredient, 800, null, null, 'Test penerimaan');

        $this->assertEquals(1000, $ingredient->refresh()->current_stock);
        $this->assertSame(StockMovementType::In, $movement->type);
        $this->assertEquals(800, $movement->quantity);
        $this->assertEquals(1000, $movement->balance_after);
    }

    public function test_adjust_sets_stock_to_physical_quantity_and_records_signed_difference(): void
    {
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $ingredient = Ingredient::factory()->create(['unit_id' => $unit->id, 'current_stock' => 500]);

        $movement = (new StockService)->adjust($ingredient, 470, null, null, 'Susut');

        $this->assertEquals(470, $ingredient->refresh()->current_stock);
        $this->assertSame(StockMovementType::Adjustment, $movement->type);
        $this->assertEquals(-30, $movement->quantity);
        $this->assertEquals(470, $movement->balance_after);
    }

    public function test_adjust_throws_when_physical_quantity_is_negative(): void
    {
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $ingredient = Ingredient::factory()->create(['unit_id' => $unit->id, 'current_stock' => 100]);

        try {
            (new StockService)->adjust($ingredient, -5, null, null);
            $this->fail('Expected ValidationException was not thrown.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('physical_quantity', $e->errors());
        }

        $this->assertEquals(100, $ingredient->refresh()->current_stock);
    }
}