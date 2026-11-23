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
 * FR-35, FR-36, aturan bisnis §8.9: stok bertambah sesuai jumlah
 * yang benar-benar diterima, bisa parsial.
 */
class GoodsReceiptManagementTest extends TestCase
{
    use RefreshDatabase;

    private function createOrderedPo(Ingredient $ingredient, float $quantityOrdered = 1000): \App\Models\PurchaseOrder
    {
        $supplier = Supplier::create(['name' => 'CV Sumber Kopi']);
        $po = $supplier->purchaseOrders()->create([
            'po_number' => 'PO-TEST-'.uniqid(),
            'order_date' => now()->toDateString(),
            'status' => 'ordered',
        ]);
        $po->items()->create([
            'ingredient_id' => $ingredient->id,
            'quantity_ordered' => $quantityOrdered,
            'quantity_received' => 0,
            'unit_price' => 100,
            'subtotal' => $quantityOrdered * 100,
        ]);

        return $po;
    }

    public function test_full_receipt_marks_po_as_received_and_increases_stock(): void
    {
        $staff = User::factory()->role(Role::StaffGudang)->create();
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $ingredient = Ingredient::factory()->create(['unit_id' => $unit->id, 'current_stock' => 500]);
        $po = $this->createOrderedPo($ingredient, 1000);
        $poItem = $po->items->first();

        $response = $this->actingAs($staff)->post(route('warehouse.goods-receipts.store', $po), [
            'items' => [
                ['purchase_order_item_id' => $poItem->id, 'quantity_received' => 1000],
            ],
        ]);

        $response->assertRedirect(route('warehouse.purchase-orders.index'));
        $this->assertEquals(1500, $ingredient->refresh()->current_stock);
        $this->assertDatabaseHas('purchase_orders', ['id' => $po->id, 'status' => 'received']);
        $this->assertDatabaseHas('purchase_order_items', ['id' => $poItem->id, 'quantity_received' => 1000]);
        $this->assertDatabaseHas('stock_movements', ['ingredient_id' => $ingredient->id, 'type' => 'in', 'quantity' => 1000, 'balance_after' => 1500]);
    }

    public function test_partial_receipt_marks_po_as_partially_received(): void
    {
        $staff = User::factory()->role(Role::StaffGudang)->create();
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $ingredient = Ingredient::factory()->create(['unit_id' => $unit->id, 'current_stock' => 0]);
        $po = $this->createOrderedPo($ingredient, 1000);
        $poItem = $po->items->first();

        $response = $this->actingAs($staff)->post(route('warehouse.goods-receipts.store', $po), [
            'items' => [
                ['purchase_order_item_id' => $poItem->id, 'quantity_received' => 400],
            ],
        ]);

        $response->assertRedirect(route('warehouse.purchase-orders.index'));
        $this->assertEquals(400, $ingredient->refresh()->current_stock);
        $this->assertDatabaseHas('purchase_orders', ['id' => $po->id, 'status' => 'partially_received']);
    }

    public function test_cannot_receive_more_than_remaining_ordered_quantity(): void
    {
        $staff = User::factory()->role(Role::StaffGudang)->create();
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $ingredient = Ingredient::factory()->create(['unit_id' => $unit->id, 'current_stock' => 0]);
        $po = $this->createOrderedPo($ingredient, 500);
        $poItem = $po->items->first();

        $response = $this->actingAs($staff)->post(route('warehouse.goods-receipts.store', $po), [
            'items' => [
                ['purchase_order_item_id' => $poItem->id, 'quantity_received' => 600],
            ],
        ]);

        $response->assertSessionHasErrors('quantity_received');
        $this->assertEquals(0, $ingredient->refresh()->current_stock);
        $this->assertDatabaseHas('purchase_order_items', ['id' => $poItem->id, 'quantity_received' => 0]);
    }

    public function test_cannot_receive_goods_for_draft_po(): void
    {
        $staff = User::factory()->role(Role::StaffGudang)->create();
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $ingredient = Ingredient::factory()->create(['unit_id' => $unit->id]);
        $supplier = Supplier::create(['name' => 'CV Sumber Kopi']);
        $po = $supplier->purchaseOrders()->create([
            'po_number' => 'PO-TEST-DRAFT',
            'order_date' => now()->toDateString(),
            'status' => 'draft',
        ]);
        $poItem = $po->items()->create([
            'ingredient_id' => $ingredient->id,
            'quantity_ordered' => 100,
            'quantity_received' => 0,
            'unit_price' => 100,
            'subtotal' => 10000,
        ]);

        $response = $this->actingAs($staff)->post(route('warehouse.goods-receipts.store', $po), [
            'items' => [['purchase_order_item_id' => $poItem->id, 'quantity_received' => 50]],
        ]);

        $response->assertStatus(409);
    }

    public function test_non_warehouse_role_is_forbidden(): void
    {
        $user = User::factory()->role(Role::StaffProduksi)->create();
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $ingredient = Ingredient::factory()->create(['unit_id' => $unit->id]);
        $po = $this->createOrderedPo($ingredient);
        $poItem = $po->items->first();

        $response = $this->actingAs($user)->post(route('warehouse.goods-receipts.store', $po), [
            'items' => [['purchase_order_item_id' => $poItem->id, 'quantity_received' => 10]],
        ]);

        $response->assertForbidden();
    }
}