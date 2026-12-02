<?php

namespace Tests\Feature\Ingredient;

use App\Enums\Role;
use App\Models\Ingredient;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IngredientExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_gudang_can_export_ingredients_as_excel(): void
    {
        $staff = User::factory()->role(Role::StaffGudang)->create();
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        Ingredient::factory()->create(['unit_id' => $unit->id]);

        $response = $this->actingAs($staff)->get(route('warehouse.ingredients.export.excel'));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    public function test_non_warehouse_role_is_forbidden_from_exporting_ingredients(): void
    {
        $user = User::factory()->role(Role::StaffProduksi)->create();

        $this->actingAs($user)->get(route('warehouse.ingredients.export.excel'))->assertForbidden();
    }
}
