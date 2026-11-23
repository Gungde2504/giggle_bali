<?php

namespace Tests\Feature\Inventory;

use App\Enums\Role;
use App\Models\Ingredient;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * FR-29, aturan bisnis §8.10: stok opname langsung disimpan, alasan
 * wajib kalau ada selisih.
 */
class StockOpnameManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_opname_without_difference_does_not_create_stock_movement(): void
    {
        $staff = User::factory()->role(Role::StaffGudang)->create();
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $ingredient = Ingredient::factory()->create(['unit_id' => $unit->id, 'current_stock' => 500]);

        $response = $this->actingAs($staff)->post(route('warehouse.stock-opnames.store'), [
            'items' => [
                ['ingredient_id' => $ingredient->id, 'physical_quantity' => 500],
            ],
        ]);

        $response->assertRedirect(route('warehouse.stock-opnames.index'));
        $this->assertEquals(500, $ingredient->refresh()->current_stock);
        $this->assertDatabaseHas('stock_opname_items', ['ingredient_id' => $ingredient->id, 'difference' => 0]);
        $this->assertDatabaseCount('stock_movements', 0);
    }

    public function test_opname_with_difference_requires_reason_and_adjusts_stock(): void
    {
        $staff = User::factory()->role(Role::StaffGudang)->create();
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $ingredient = Ingredient::factory()->create(['unit_id' => $unit->id, 'current_stock' => 500]);

        $noReasonResponse = $this->actingAs($staff)->post(route('warehouse.stock-opnames.store'), [
            'items' => [
                ['ingredient_id' => $ingredient->id, 'physical_quantity' => 470],
            ],
        ]);
        $noReasonResponse->assertSessionHasErrors('items.0.reason');
        $this->assertEquals(500, $ingredient->refresh()->current_stock);

        $response = $this->actingAs($staff)->post(route('warehouse.stock-opnames.store'), [
            'items' => [
                ['ingredient_id' => $ingredient->id, 'physical_quantity' => 470, 'reason' => 'Susut penyimpanan'],
            ],
        ]);

        $response->assertRedirect(route('warehouse.stock-opnames.index'));
        $this->assertEquals(470, $ingredient->refresh()->current_stock);
        $this->assertDatabaseHas('stock_movements', [
            'ingredient_id' => $ingredient->id,
            'type' => 'adjustment',
            'quantity' => -30,
            'balance_after' => 470,
            'recorded_by' => $staff->id,
        ]);
    }

    public function test_opname_cannot_set_negative_physical_quantity(): void
    {
        $staff = User::factory()->role(Role::StaffGudang)->create();
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $ingredient = Ingredient::factory()->create(['unit_id' => $unit->id, 'current_stock' => 100]);

        $response = $this->actingAs($staff)->post(route('warehouse.stock-opnames.store'), [
            'items' => [
                ['ingredient_id' => $ingredient->id, 'physical_quantity' => -5, 'reason' => 'Test'],
            ],
        ]);

        $response->assertSessionHasErrors('items.0.physical_quantity');
    }

    public function test_non_warehouse_role_is_forbidden(): void
    {
        $user = User::factory()->role(Role::StaffProduksi)->create();
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $ingredient = Ingredient::factory()->create(['unit_id' => $unit->id]);

        $response = $this->actingAs($user)->post(route('warehouse.stock-opnames.store'), [
            'items' => [['ingredient_id' => $ingredient->id, 'physical_quantity' => 10, 'reason' => 'Test']],
        ]);

        $response->assertForbidden();
    }
}