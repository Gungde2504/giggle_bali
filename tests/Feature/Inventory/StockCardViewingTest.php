<?php

namespace Tests\Feature\Inventory;

use App\Enums\Role;
use App\Enums\StockMovementType;
use App\Models\Ingredient;
use App\Models\Unit;
use App\Models\User;
use App\Services\Inventory\StockCardService;
use App\Services\Inventory\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * FR-28: kartu stok per bahan.
 */
class StockCardViewingTest extends TestCase
{
    use RefreshDatabase;

    public function test_stock_card_service_returns_movements_in_chronological_order(): void
    {
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $ingredient = Ingredient::factory()->create(['unit_id' => $unit->id, 'current_stock' => 1000]);

        $stockService = new StockService;
        $stockService->reduce($ingredient, 100, StockMovementType::Out, null, null);
        $stockService->reduce($ingredient, 50, StockMovementType::Waste, null, null);

        $card = (new StockCardService)->getCard($ingredient);

        $this->assertCount(2, $card);
        $this->assertEquals(900, $card->first()->balance_after);
        $this->assertEquals(850, $card->last()->balance_after);
    }

    public function test_non_warehouse_role_is_forbidden_from_viewing_stock_movements(): void
    {
        $user = User::factory()->role(Role::StaffProduksi)->create();

        $response = $this->actingAs($user)->get(route('warehouse.stock-movements.index'));

        $response->assertForbidden();
    }
}