<?php

namespace Tests\Feature\Inventory;

use App\Enums\Role;
use App\Enums\StockMovementType;
use App\Models\Ingredient;
use App\Models\Unit;
use App\Models\User;
use App\Services\Inventory\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * FR-27: export PDF & Excel ledger stok masuk/keluar - hanya untuk
 * Staff Gudang seperti halaman listnya sendiri.
 */
class StockMovementExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_gudang_can_export_stock_movements_as_pdf(): void
    {
        $staff = User::factory()->role(Role::StaffGudang)->create();
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $ingredient = Ingredient::factory()->create(['unit_id' => $unit->id, 'current_stock' => 1000]);
        (new StockService)->reduce($ingredient, 100, StockMovementType::Out, null, null);

        $response = $this->actingAs($staff)->get(route('warehouse.stock-movements.export.pdf'));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_staff_gudang_can_export_stock_movements_as_excel(): void
    {
        $staff = User::factory()->role(Role::StaffGudang)->create();
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $ingredient = Ingredient::factory()->create(['unit_id' => $unit->id, 'current_stock' => 1000]);
        (new StockService)->reduce($ingredient, 100, StockMovementType::Out, null, null);

        $response = $this->actingAs($staff)->get(route('warehouse.stock-movements.export.excel'));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    public function test_non_warehouse_role_is_forbidden_from_exporting_stock_movements(): void
    {
        $user = User::factory()->role(Role::StaffProduksi)->create();

        $this->actingAs($user)->get(route('warehouse.stock-movements.export.pdf'))->assertForbidden();
        $this->actingAs($user)->get(route('warehouse.stock-movements.export.excel'))->assertForbidden();
    }
}
