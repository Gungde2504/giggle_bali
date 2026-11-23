<?php

namespace Tests\Feature\Purchasing;

use App\Enums\Role;
use App\Models\Ingredient;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * FR-34, FR-37: PO draft -> ordered -> (partially_received/received) atau cancelled.
 */
class PurchaseOrderManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_gudang_can_create_purchase_order_as_draft(): void
    {
        $staff = User::factory()->role(Role::StaffGudang)->create();
        $supplier = Supplier::create(['name' => 'CV Sumber Kopi']);
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $ingredient = Ingredient::factory()->create(['unit_id' => $unit->id]);

        $response = $this->actingAs($staff)->post(route('warehouse.purchase-orders.store'), [
            'supplier_id' => $supplier->id,
            'items' => [
                ['ingredient_id' => $ingredient->id, 'quantity_ordered' => 5000, 'unit_price' => 150],
            ],
        ]);

        $response->assertRedirect(route('warehouse.purchase-orders.index'));
        $this->assertDatabaseHas('purchase_orders', ['supplier_id' => $supplier->id, 'status' => 'draft']);
        $this->assertDatabaseHas('purchase_order_items', [
            'ingredient_id' => $ingredient->id,
            'quantity_ordered' => 5000,
            'unit_price' => 150,
            'subtotal' => 750000,
        ]);
    }

    public function test_staff_gudang_can_mark_draft_po_as_ordered(): void
    {
        $staff = User::factory()->role(Role::StaffGudang)->create();
        $supplier = Supplier::create(['name' => 'CV Sumber Kopi']);
        $po = $supplier->purchaseOrders()->create([
            'po_number' => 'PO-TEST-0001',
            'order_date' => now()->toDateString(),
            'status' => 'draft',
        ]);

        $response = $this->actingAs($staff)->patch(route('warehouse.purchase-orders.mark-ordered', $po));

        $response->assertRedirect(route('warehouse.purchase-orders.index'));
        $this->assertDatabaseHas('purchase_orders', ['id' => $po->id, 'status' => 'ordered']);
    }

    public function test_cannot_mark_already_ordered_po_as_ordered_again(): void
    {
        $staff = User::factory()->role(Role::StaffGudang)->create();
        $supplier = Supplier::create(['name' => 'CV Sumber Kopi']);
        $po = $supplier->purchaseOrders()->create([
            'po_number' => 'PO-TEST-0002',
            'order_date' => now()->toDateString(),
            'status' => 'ordered',
        ]);

        $response = $this->actingAs($staff)->patch(route('warehouse.purchase-orders.mark-ordered', $po));

        $response->assertStatus(409);
    }

    public function test_staff_gudang_can_cancel_draft_po(): void
    {
        $staff = User::factory()->role(Role::StaffGudang)->create();
        $supplier = Supplier::create(['name' => 'CV Sumber Kopi']);
        $po = $supplier->purchaseOrders()->create([
            'po_number' => 'PO-TEST-0003',
            'order_date' => now()->toDateString(),
            'status' => 'draft',
        ]);

        $response = $this->actingAs($staff)->patch(route('warehouse.purchase-orders.cancel', $po));

        $response->assertRedirect(route('warehouse.purchase-orders.index'));
        $this->assertDatabaseHas('purchase_orders', ['id' => $po->id, 'status' => 'cancelled']);
    }

    public function test_cannot_cancel_po_that_has_received_goods(): void
    {
        $staff = User::factory()->role(Role::StaffGudang)->create();
        $supplier = Supplier::create(['name' => 'CV Sumber Kopi']);
        $po = $supplier->purchaseOrders()->create([
            'po_number' => 'PO-TEST-0004',
            'order_date' => now()->toDateString(),
            'status' => 'partially_received',
        ]);

        $response = $this->actingAs($staff)->patch(route('warehouse.purchase-orders.cancel', $po));

        $response->assertStatus(409);
    }

    public function test_non_warehouse_role_is_forbidden(): void
    {
        $user = User::factory()->role(Role::StaffProduksi)->create();
        $supplier = Supplier::create(['name' => 'CV Sumber Kopi']);
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $ingredient = Ingredient::factory()->create(['unit_id' => $unit->id]);

        $response = $this->actingAs($user)->post(route('warehouse.purchase-orders.store'), [
            'supplier_id' => $supplier->id,
            'items' => [['ingredient_id' => $ingredient->id, 'quantity_ordered' => 10, 'unit_price' => 100]],
        ]);

        $response->assertForbidden();
    }
}