<?php

namespace Tests\Feature\Production;

use App\Enums\Role;
use App\Models\Ingredient;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IngredientUsageExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_produksi_can_export_ingredient_usages_as_excel(): void
    {
        $staff = User::factory()->role(Role::StaffProduksi)->create();
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $ingredient = Ingredient::factory()->create(['unit_id' => $unit->id, 'current_stock' => 1000]);
        $this->actingAs($staff)->post(route('production.ingredient-usages.store'), [
            'ingredient_id' => $ingredient->id,
            'quantity' => 50,
        ]);

        $response = $this->actingAs($staff)->get(route('production.ingredient-usages.export.excel'));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    public function test_non_production_role_is_forbidden_from_exporting_ingredient_usages(): void
    {
        $user = User::factory()->role(Role::StaffGudang)->create();

        $this->actingAs($user)->get(route('production.ingredient-usages.export.excel'))->assertForbidden();
    }
}
