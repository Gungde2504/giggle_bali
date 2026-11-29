<?php

namespace Tests\Feature\Production;

use App\Enums\Role;
use App\Models\Ingredient;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * FR-22, ALUR §10, aturan bisnis §8.8: pemakaian bahan aktual
 * memotong stok lewat StockService (satu-satunya titik pengurangan).
 */
class IngredientUsageManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_recording_usage_reduces_ingredient_stock_and_creates_stock_movement(): void
    {
        $staff = User::factory()->role(Role::StaffProduksi)->create();
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $ingredient = Ingredient::factory()->create(['unit_id' => $unit->id, 'current_stock' => 1000]);

        $response = $this->actingAs($staff)->post(route('production.ingredient-usages.store'), [
            'ingredient_id' => $ingredient->id,
            'quantity' => 150,
            'notes' => 'Produksi matcha latte pagi',
        ]);

        $response->assertRedirect(route('production.ingredient-usages.index'));
        $this->assertEquals(850, $ingredient->refresh()->current_stock);
        $this->assertDatabaseHas('ingredient_usages', ['ingredient_id' => $ingredient->id, 'quantity' => 150]);
        $this->assertDatabaseHas('stock_movements', [
            'ingredient_id' => $ingredient->id,
            'type' => 'out',
            'quantity' => 150,
            'balance_after' => 850,
            'recorded_by' => $staff->id,
        ]);
    }

    public function test_cannot_record_usage_exceeding_available_stock(): void
    {
        $staff = User::factory()->role(Role::StaffProduksi)->create();
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $ingredient = Ingredient::factory()->create(['unit_id' => $unit->id, 'current_stock' => 100]);

        $response = $this->actingAs($staff)->post(route('production.ingredient-usages.store'), [
            'ingredient_id' => $ingredient->id,
            'quantity' => 500,
        ]);

        $response->assertSessionHasErrors('quantity');
        $this->assertEquals(100, $ingredient->refresh()->current_stock);
        $this->assertDatabaseCount('ingredient_usages', 0);
        $this->assertDatabaseCount('stock_movements', 0);
    }

    public function test_non_production_role_is_forbidden(): void
    {
        $user = User::factory()->role(Role::StaffGudang)->create();
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $ingredient = Ingredient::factory()->create(['unit_id' => $unit->id]);

        $response = $this->actingAs($user)->post(route('production.ingredient-usages.store'), [
            'ingredient_id' => $ingredient->id,
            'quantity' => 10,
        ]);

        $response->assertForbidden();
    }
}