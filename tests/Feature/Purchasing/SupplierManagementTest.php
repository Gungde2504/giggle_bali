<?php

namespace Tests\Feature\Purchasing;

use App\Enums\Role;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupplierManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_gudang_can_create_supplier(): void
    {
        $staff = User::factory()->role(Role::StaffGudang)->create();

        $response = $this->actingAs($staff)->post(route('warehouse.suppliers.store'), [
            'name' => 'CV Sumber Kopi',
            'contact_person' => 'Budi',
            'phone' => '08123456789',
        ]);

        $response->assertRedirect(route('warehouse.suppliers.index'));
        $this->assertDatabaseHas('suppliers', ['name' => 'CV Sumber Kopi']);
    }

    public function test_staff_gudang_cannot_delete_supplier_with_purchase_history(): void
    {
        $staff = User::factory()->role(Role::StaffGudang)->create();
        $supplier = Supplier::create(['name' => 'CV Sumber Kopi']);
        $supplier->purchaseOrders()->create([
            'po_number' => 'PO-TEST-0001',
            'order_date' => now()->toDateString(),
            'status' => 'draft',
        ]);

        $response = $this->actingAs($staff)->delete(route('warehouse.suppliers.destroy', $supplier));

        $response->assertRedirect(route('warehouse.suppliers.index'));
        $this->assertDatabaseHas('suppliers', ['id' => $supplier->id]);
    }

    public function test_non_warehouse_role_is_forbidden(): void
    {
        $user = User::factory()->role(Role::StaffProduksi)->create();

        $response = $this->actingAs($user)->post(route('warehouse.suppliers.store'), ['name' => 'Test']);

        $response->assertForbidden();
    }
}