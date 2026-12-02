<?php

namespace Tests\Feature\Purchasing;

use App\Enums\Role;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupplierExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_gudang_can_export_suppliers_as_excel(): void
    {
        $staff = User::factory()->role(Role::StaffGudang)->create();
        Supplier::create(['name' => 'CV Sumber Kopi']);

        $response = $this->actingAs($staff)->get(route('warehouse.suppliers.export.excel'));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    public function test_non_warehouse_role_is_forbidden_from_exporting_suppliers(): void
    {
        $user = User::factory()->role(Role::StaffProduksi)->create();

        $this->actingAs($user)->get(route('warehouse.suppliers.export.excel'))->assertForbidden();
    }
}
