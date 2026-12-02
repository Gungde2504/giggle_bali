<?php

namespace Tests\Feature\Inventory;

use App\Enums\Role;
use App\Models\Ingredient;
use App\Models\Unit;
use App\Models\User;
use App\Services\Inventory\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WarehouseDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_gudang_can_view_dashboard(): void
    {
        $staff = User::factory()->role(Role::StaffGudang)->create();
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $ingredient = Ingredient::factory()->create(['unit_id' => $unit->id, 'current_stock' => 1000]);
        (new StockService)->increase($ingredient, 200, null, $staff->id);

        $response = $this->actingAs($staff)->get(route('warehouse.dashboard'));

        $response->assertOk();
        $response->assertSee($ingredient->name);
    }

    public function test_non_warehouse_role_is_forbidden(): void
    {
        $user = User::factory()->role(Role::StaffProduksi)->create();

        $this->actingAs($user)->get(route('warehouse.dashboard'))->assertForbidden();
    }
}
