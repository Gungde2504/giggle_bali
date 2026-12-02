<?php

namespace Database\Seeders;

use App\Enums\PurchaseOrderStatus;
use App\Enums\Role;
use App\Models\Ingredient;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Models\User;
use App\Services\Purchasing\GoodsReceiptService;
use Illuminate\Database\Seeder;

/**
 * SEEDER-STAFF-GUDANG.md Bagian 3: 4 PO contoh dengan status berbeda untuk
 * variasi data demo dashboard/laporan. Pemesanan (status awal `ordered`,
 * quantity_received=0) insert langsung lewat Model::create - belum
 * menyentuh stok. Penerimaan barang WAJIB lewat GoodsReceiptService::receive()
 * (bukan insert langsung) supaya StockMovement & current_stock ingredient
 * ikut konsisten (§8.9, lihat SEEDER-STAFF-GUDANG.md Bagian 0.2).
 *
 * PO-0003: dokumen punya kalimat ringkasan vs instruksi detail yang
 * bertentangan soal item "Vanilla" (gelato) - diikuti instruksi detail
 * (dikonfirmasi user, bukan ditebak): Pistachio diterima penuh, Nutella
 * separuh, Vanilla belum diterima sama sekali.
 */
class PurchaseOrderSeeder extends Seeder
{
    public function run(): void
    {
        $staffGudang = User::where('role', Role::StaffGudang)->first();

        if ($staffGudang === null) {
            $this->command?->warn('PurchaseOrderSeeder: user Staff Gudang tidak ditemukan, dilewati.');

            return;
        }

        $receiptService = app(GoodsReceiptService::class);

        $po1 = $this->createPurchaseOrder('PO-0001', 'UD Dairy Segar Denpasar', 10, $staffGudang->id, [
            ['ingredient' => 'Susu UHT Full Cream', 'quantity_ordered' => 20000, 'unit_price' => 18],
            ['ingredient' => 'Susu Oat', 'quantity_ordered' => 5000, 'unit_price' => 35],
        ]);
        if ($po1 !== null) {
            $this->receiveTargets($receiptService, $po1, $staffGudang->id, [
                'Susu UHT Full Cream' => 20000,
                'Susu Oat' => 5000,
            ]);
        }

        $po2 = $this->createPurchaseOrder('PO-0002', 'Toko Sirup & Perasa Giggle', 7, $staffGudang->id, [
            ['ingredient' => 'Sirup Vanilla', 'quantity_ordered' => 3000, 'unit_price' => 45],
            ['ingredient' => 'Sirup Caramel', 'quantity_ordered' => 3000, 'unit_price' => 45],
            ['ingredient' => 'Bubuk Matcha', 'quantity_ordered' => 1000, 'unit_price' => 180],
        ]);
        if ($po2 !== null) {
            $this->receiveTargets($receiptService, $po2, $staffGudang->id, [
                'Sirup Vanilla' => 3000,
                'Sirup Caramel' => 3000,
                'Bubuk Matcha' => 1000,
            ]);
        }

        $po3 = $this->createPurchaseOrder('PO-0003', 'Distributor Gelato Paste Bali', 5, $staffGudang->id, [
            ['ingredient' => 'Pistachio', 'quantity_ordered' => 1000, 'unit_price' => 95],
            ['ingredient' => 'Nutella', 'quantity_ordered' => 1000, 'unit_price' => 95],
            ['ingredient' => 'Vanilla', 'quantity_ordered' => 1000, 'unit_price' => 95],
        ]);
        if ($po3 !== null) {
            $this->receiveTargets($receiptService, $po3, $staffGudang->id, [
                'Pistachio' => 1000,
                'Nutella' => 500,
                // "Vanilla" sengaja tidak disertakan - belum diterima sama sekali.
            ]);
        }

        $this->createPurchaseOrder('PO-0004', 'CV Kemasan Praktis', 2, $staffGudang->id, [
            ['ingredient' => 'Cup Minuman 16oz', 'quantity_ordered' => 500, 'unit_price' => 850],
            ['ingredient' => 'Tutup Cup', 'quantity_ordered' => 500, 'unit_price' => 300],
        ]);
        // PO-0004 sengaja tidak menerima panggilan GoodsReceiptService sama sekali - tetap `ordered`.
    }

    /**
     * @param array<int, array{ingredient: string, quantity_ordered: float, unit_price: float}> $items
     */
    private function createPurchaseOrder(string $poNumber, string $supplierName, int $daysAgo, int $createdBy, array $items): ?PurchaseOrder
    {
        $supplier = Supplier::where('name', $supplierName)->first();

        if ($supplier === null) {
            $this->command?->warn("PurchaseOrderSeeder: pemasok \"{$supplierName}\" tidak ditemukan, {$poNumber} dilewati.");

            return null;
        }

        $purchaseOrder = PurchaseOrder::firstOrCreate(
            ['po_number' => $poNumber],
            [
                'supplier_id' => $supplier->id,
                'order_date' => now()->subDays($daysAgo)->toDateString(),
                'status' => PurchaseOrderStatus::Ordered,
                'created_by' => $createdBy,
            ],
        );

        foreach ($items as $item) {
            $ingredient = Ingredient::where('name', $item['ingredient'])->first();

            if ($ingredient === null) {
                $this->command?->warn("PurchaseOrderSeeder: bahan \"{$item['ingredient']}\" (untuk {$poNumber}) tidak ditemukan, dilewati.");

                continue;
            }

            $purchaseOrder->items()->firstOrCreate(
                ['ingredient_id' => $ingredient->id],
                [
                    'quantity_ordered' => $item['quantity_ordered'],
                    'quantity_received' => 0,
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $item['quantity_ordered'] * $item['unit_price'],
                ],
            );
        }

        return $purchaseOrder->refresh()->loadMissing('items.ingredient');
    }

    /**
     * Terima barang sampai target kumulatif per nama bahan (bukan jumlah
     * tambahan) - idempoten kalau seeder ini dijalankan ulang tanpa
     * migrate:fresh, dan ingredient yang tidak disebut di $targetByIngredient
     * tidak disentuh sama sekali.
     *
     * @param array<string, float> $targetByIngredient
     */
    private function receiveTargets(GoodsReceiptService $service, PurchaseOrder $purchaseOrder, int $recordedBy, array $targetByIngredient): void
    {
        $purchaseOrder->load('items.ingredient');

        $items = [];

        foreach ($purchaseOrder->items as $item) {
            $target = $targetByIngredient[$item->ingredient->name] ?? null;

            if ($target === null) {
                continue;
            }

            $diff = $target - (float) $item->quantity_received;

            if ($diff > 0) {
                $items[] = ['purchase_order_item_id' => $item->id, 'quantity_received' => $diff];
            }
        }

        if ($items !== []) {
            $service->receive($purchaseOrder, $items, $recordedBy);
        }
    }
}
