<?php

namespace App\Services\Purchasing;

use App\Enums\PurchaseOrderStatus;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Services\Inventory\StockService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * FR-35, FR-36, aturan bisnis §8.9: stok bertambah hanya setelah
 * barang diterima dan jumlah penerimaan dicatat - bukan sejumlah
 * yang dipesan. Bisa parsial (quantity_received terakumulasi per baris).
 */
class GoodsReceiptService
{
    public function __construct(private StockService $stockService)
    {
    }

    /**
     * @param array<int, array{purchase_order_item_id: int, quantity_received: float}> $items
     */
    public function receive(PurchaseOrder $purchaseOrder, array $items, int $recordedBy): PurchaseOrder
    {
        return DB::transaction(function () use ($purchaseOrder, $items, $recordedBy) {
            foreach ($items as $item) {
                $poItem = PurchaseOrderItem::where('purchase_order_id', $purchaseOrder->id)
                    ->findOrFail($item['purchase_order_item_id']);

                $quantityNow = (float) $item['quantity_received'];
                $remaining = (float) $poItem->quantity_ordered - (float) $poItem->quantity_received;

                if ($quantityNow > $remaining) {
                    throw ValidationException::withMessages([
                        'quantity_received' => "Jumlah diterima untuk {$poItem->ingredient->name} melebihi sisa pesanan ({$remaining}).",
                    ]);
                }

                $poItem->update(['quantity_received' => $poItem->quantity_received + $quantityNow]);

                $this->stockService->increase(
                    $poItem->ingredient,
                    $quantityNow,
                    $poItem,
                    $recordedBy,
                    "Penerimaan barang PO {$purchaseOrder->po_number}",
                );
            }

            $purchaseOrder->refresh();
            $purchaseOrder->load('items');

            $allReceived = $purchaseOrder->items->every(
                fn ($poItem) => (float) $poItem->quantity_received >= (float) $poItem->quantity_ordered
            );

            $purchaseOrder->update([
                'status' => $allReceived ? PurchaseOrderStatus::Received : PurchaseOrderStatus::PartiallyReceived,
            ]);

            return $purchaseOrder;
        });
    }
}