<?php

namespace Tests\Feature\Export;

use App\Enums\Role;
use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Smoke test: pastikan komponen x-export-buttons (dipasang 2026-12-02 di
 * 8 halaman master data) tidak merusak kompilasi Blade - belum ada test
 * GET index/show sebelumnya untuk halaman-halaman ini (lihat catatan di
 * MenuManagementTest), jadi harus diverifikasi langsung di sini.
 */
class ExportButtonsRenderTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_menu_index_renders(): void
    {
        $owner = User::factory()->role(Role::Owner)->create();
        $category = Category::create(['name' => 'Minuman', 'type' => 'product']);
        Product::factory()->create(['category_id' => $category->id]);

        $this->actingAs($owner)->get(route('owner.menu.index'))->assertOk();
    }

    public function test_production_records_index_renders(): void
    {
        $staff = User::factory()->role(Role::StaffProduksi)->create();

        $this->actingAs($staff)->get(route('production.records.index'))->assertOk();
    }

    public function test_production_ingredient_usages_index_renders(): void
    {
        $staff = User::factory()->role(Role::StaffProduksi)->create();

        $this->actingAs($staff)->get(route('production.ingredient-usages.index'))->assertOk();
    }

    public function test_production_waste_index_renders(): void
    {
        $staff = User::factory()->role(Role::StaffProduksi)->create();

        $this->actingAs($staff)->get(route('production.waste.index'))->assertOk();
    }

    public function test_warehouse_ingredients_index_renders(): void
    {
        $staff = User::factory()->role(Role::StaffGudang)->create();

        $this->actingAs($staff)->get(route('warehouse.ingredients.index'))->assertOk();
    }

    public function test_warehouse_suppliers_index_renders(): void
    {
        $staff = User::factory()->role(Role::StaffGudang)->create();

        $this->actingAs($staff)->get(route('warehouse.suppliers.index'))->assertOk();
    }

    public function test_warehouse_purchase_orders_index_renders(): void
    {
        $staff = User::factory()->role(Role::StaffGudang)->create();

        $this->actingAs($staff)->get(route('warehouse.purchase-orders.index'))->assertOk();
    }

    public function test_warehouse_purchase_order_show_renders(): void
    {
        $staff = User::factory()->role(Role::StaffGudang)->create();
        $supplier = Supplier::create(['name' => 'CV Sumber Kopi']);
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $ingredient = Ingredient::factory()->create(['unit_id' => $unit->id]);

        $po = PurchaseOrder::create([
            'supplier_id' => $supplier->id,
            'po_number' => 'PO-TEST-0002',
            'order_date' => now()->toDateString(),
            'status' => 'draft',
            'created_by' => $staff->id,
        ]);
        $po->items()->create([
            'ingredient_id' => $ingredient->id,
            'quantity_ordered' => 1000,
            'quantity_received' => 0,
            'unit_price' => 50,
            'subtotal' => 50000,
        ]);

        $this->actingAs($staff)->get(route('warehouse.purchase-orders.show', $po))->assertOk();
    }
}
