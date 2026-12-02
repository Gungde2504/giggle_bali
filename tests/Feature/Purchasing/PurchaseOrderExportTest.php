<?php

namespace Tests\Feature\Purchasing;

use App\Enums\Role;
use App\Models\Ingredient;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PurchaseOrderExportTest extends TestCase
{
    use RefreshDatabase;

    private function createPurchaseOrder(): PurchaseOrder
    {
        $supplier = Supplier::create(['name' => 'CV Sumber Kopi']);
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $ingredient = Ingredient::factory()->create(['unit_id' => $unit->id]);

        $po = PurchaseOrder::create([
            'supplier_id' => $supplier->id,
            'po_number' => 'PO-TEST-0001',
            'order_date' => now()->toDateString(),
            'status' => 'draft',
            'created_by' => User::factory()->role(Role::StaffGudang)->create()->id,
        ]);

        $po->items()->create([
            'ingredient_id' => $ingredient->id,
            'quantity_ordered' => 1000,
            'quantity_received' => 0,
            'unit_price' => 50,
            'subtotal' => 50000,
        ]);

        return $po;
    }

    public function test_staff_gudang_can_export_purchase_orders_as_excel(): void
    {
        $staff = User::factory()->role(Role::StaffGudang)->create();
        $this->createPurchaseOrder();

        $response = $this->actingAs($staff)->get(route('warehouse.purchase-orders.export.excel'));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    public function test_non_warehouse_role_is_forbidden_from_exporting_purchase_order_excel(): void
    {
        $user = User::factory()->role(Role::StaffProduksi)->create();

        $this->actingAs($user)->get(route('warehouse.purchase-orders.export.excel'))->assertForbidden();
    }

    public function test_staff_gudang_can_export_purchase_order_detail_as_pdf(): void
    {
        $staff = User::factory()->role(Role::StaffGudang)->create();
        $po = $this->createPurchaseOrder();

        $response = $this->actingAs($staff)->get(route('warehouse.purchase-orders.export.pdf', $po));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_non_warehouse_role_is_forbidden_from_exporting_purchase_order_pdf(): void
    {
        $user = User::factory()->role(Role::StaffProduksi)->create();
        $po = $this->createPurchaseOrder();

        $this->actingAs($user)->get(route('warehouse.purchase-orders.export.pdf', $po))->assertForbidden();
    }
}
