<?php

namespace Tests\Feature\Inventory;

use App\Enums\Role;
use App\Models\Ingredient;
use App\Models\StockOpname;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * FR-29: export PDF & Excel daftar stock opname - hanya untuk
 * Staff Gudang seperti halaman listnya sendiri.
 */
class StockOpnameExportTest extends TestCase
{
    use RefreshDatabase;

    private function createOpname(User $performer): StockOpname
    {
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $ingredient = Ingredient::factory()->create(['unit_id' => $unit->id, 'current_stock' => 500]);

        $opname = StockOpname::create([
            'opname_date' => now()->toDateString(),
            'performed_by' => $performer->id,
            'notes' => 'Opname rutin',
        ]);

        $opname->items()->create([
            'ingredient_id' => $ingredient->id,
            'system_quantity' => 500,
            'physical_quantity' => 500,
            'difference' => 0,
        ]);

        return $opname;
    }

    public function test_staff_gudang_can_export_stock_opnames_as_pdf(): void
    {
        $staff = User::factory()->role(Role::StaffGudang)->create();
        $this->createOpname($staff);

        $response = $this->actingAs($staff)->get(route('warehouse.stock-opnames.export.pdf'));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_staff_gudang_can_export_stock_opnames_as_excel(): void
    {
        $staff = User::factory()->role(Role::StaffGudang)->create();
        $this->createOpname($staff);

        $response = $this->actingAs($staff)->get(route('warehouse.stock-opnames.export.excel'));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    public function test_non_warehouse_role_is_forbidden_from_exporting_stock_opnames(): void
    {
        $user = User::factory()->role(Role::StaffProduksi)->create();

        $this->actingAs($user)->get(route('warehouse.stock-opnames.export.pdf'))->assertForbidden();
        $this->actingAs($user)->get(route('warehouse.stock-opnames.export.excel'))->assertForbidden();
    }
}
