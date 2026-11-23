<?php

namespace App\Http\Controllers\Warehouse;

use App\Enums\PurchaseOrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Purchasing\StoreGoodsReceiptRequest;
use App\Models\PurchaseOrder;
use App\Services\Purchasing\GoodsReceiptService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * FR-35, FR-36: penerimaan barang berdasarkan PO.
 */
class GoodsReceiptController extends Controller
{
    public function create(PurchaseOrder $purchaseOrder): View
    {
        $this->ensureCanReceive($purchaseOrder);

        $purchaseOrder->load('items.ingredient');

        return view('warehouse.goods-receipts.create', compact('purchaseOrder'));
    }

    public function store(StoreGoodsReceiptRequest $request, PurchaseOrder $purchaseOrder, GoodsReceiptService $goodsReceiptService): RedirectResponse
    {
        $this->ensureCanReceive($purchaseOrder);

        $goodsReceiptService->receive($purchaseOrder, $request->validated()['items'], auth()->id());

        return redirect()->route('warehouse.purchase-orders.index')->with('status', 'Penerimaan barang berhasil dicatat.');
    }

    private function ensureCanReceive(PurchaseOrder $purchaseOrder): void
    {
        abort_unless(
            in_array($purchaseOrder->status, [PurchaseOrderStatus::Ordered, PurchaseOrderStatus::PartiallyReceived], true),
            409,
            'PO ini belum/tidak bisa menerima barang.'
        );
    }
}