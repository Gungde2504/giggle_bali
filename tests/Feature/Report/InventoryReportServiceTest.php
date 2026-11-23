<?php

namespace Tests\Feature\Report;

use App\Models\Ingredient;
use App\Models\Unit;
use App\Services\Inventory\InventoryReportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * FR-41, ALUR §12.
 */
class InventoryReportServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_low_stock_ingredients_returns_only_ingredients_at_or_below_minimum(): void
    {
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $low = Ingredient::factory()->create(['unit_id' => $unit->id, 'current_stock' => 50, 'minimum_stock' => 100]);
        Ingredient::factory()->create(['unit_id' => $unit->id, 'current_stock' => 500, 'minimum_stock' => 100]);

        $result = (new InventoryReportService)->lowStockIngredients();

        $this->assertCount(1, $result);
        $this->assertSame($low->id, $result->first()->id);
    }

    public function test_expiring_ingredients_returns_only_those_within_threshold(): void
    {
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $soonToExpire = Ingredient::factory()->create(['unit_id' => $unit->id, 'expiry_date' => now()->addDays(3)]);
        Ingredient::factory()->create(['unit_id' => $unit->id, 'expiry_date' => now()->addDays(30)]);
        Ingredient::factory()->create(['unit_id' => $unit->id, 'expiry_date' => null]);

        $result = (new InventoryReportService)->expiringIngredients(7);

        $this->assertCount(1, $result);
        $this->assertSame($soonToExpire->id, $result->first()->id);
    }
}