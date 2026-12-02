<?php

namespace Tests\Feature\Purchasing;

use App\Models\Ingredient;
use App\Models\PurchaseOrder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * SEEDER-STAFF-GUDANG.md Bagian 3 & 6: data demo 4 PO contoh harus
 * konsisten lewat GoodsReceiptService (status, quantity_received, dan
 * stock_movements type `in`), bukan cuma insert mentah.
 */
class PurchaseOrderSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_purchase_orders_have_expected_status(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('purchase_orders', ['po_number' => 'PO-0001', 'status' => 'received']);
        $this->assertDatabaseHas('purchase_orders', ['po_number' => 'PO-0002', 'status' => 'received']);
        $this->assertDatabaseHas('purchase_orders', ['po_number' => 'PO-0003', 'status' => 'partially_received']);
        $this->assertDatabaseHas('purchase_orders', ['po_number' => 'PO-0004', 'status' => 'ordered']);
    }

    public function test_po_0003_is_only_partially_received(): void
    {
        $this->seed(DatabaseSeeder::class);

        $po3 = PurchaseOrder::where('po_number', 'PO-0003')->with('items.ingredient')->first();

        $received = $po3->items->mapWithKeys(fn ($item) => [$item->ingredient->name => (float) $item->quantity_received]);

        $this->assertSame(1000.0, $received['Pistachio']);
        $this->assertSame(500.0, $received['Nutella']);
        $this->assertSame(0.0, $received['Vanilla']);
    }

    public function test_po_0004_has_no_goods_received(): void
    {
        $this->seed(DatabaseSeeder::class);

        $po4 = PurchaseOrder::where('po_number', 'PO-0004')->with('items')->first();

        foreach ($po4->items as $item) {
            $this->assertEquals(0, $item->quantity_received);
        }
    }

    public function test_each_goods_receipt_creates_a_stock_movement_in_row(): void
    {
        $this->seed(DatabaseSeeder::class);

        $cases = [
            ['Susu UHT Full Cream', 20000],
            ['Susu Oat', 5000],
            ['Sirup Vanilla', 3000],
            ['Sirup Caramel', 3000],
            ['Bubuk Matcha', 1000],
            ['Pistachio', 1000],
            ['Nutella', 500],
        ];

        foreach ($cases as [$name, $quantity]) {
            $ingredient = Ingredient::where('name', $name)->first();

            $this->assertDatabaseHas('stock_movements', [
                'ingredient_id' => $ingredient->id,
                'type' => 'in',
                'quantity' => $quantity,
            ]);
        }

        // "Vanilla" (rasa gelato) di PO-0003 sengaja belum diterima - tidak ada movement.
        $vanilla = Ingredient::where('name', 'Vanilla')->first();
        $this->assertDatabaseMissing('stock_movements', ['ingredient_id' => $vanilla->id, 'type' => 'in']);
    }
}
