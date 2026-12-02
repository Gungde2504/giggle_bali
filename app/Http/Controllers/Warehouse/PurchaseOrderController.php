<?php

namespace App\Http\Controllers\Warehouse;

use App\Enums\PurchaseOrderStatus;
use App\Exports\PurchaseOrderExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Purchasing\StorePurchaseOrderRequest;
use App\Models\Ingredient;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * FR-34, FR-37: PO dibuat sebagai draft, lalu dipesan (ordered) lewat
 * aksi terpisah - tanpa approval (keputusan Tahap 2 §3). Tidak ada
 * edit setelah dibuat - hanya transisi status atau penerimaan barang.
 */
class PurchaseOrderController extends Controller
{
    public function index(): View
    {
        $purchaseOrders = PurchaseOrder::with(['supplier', 'items.ingredient'])->latest('order_date')->paginate(15);
        $suppliers = Supplier::orderBy('name')->get();
        $ingredients = Ingredient::active()->with('unit')->orderBy('name')->get();

        return view('warehouse.purchase-orders.index', compact('purchaseOrders', 'suppliers', 'ingredients'));
    }

    public function exportExcel(): BinaryFileResponse
    {
        $purchaseOrders = PurchaseOrder::with(['supplier', 'items'])->latest('order_date')->get();

        return Excel::download(new PurchaseOrderExport($purchaseOrders), 'pembelian-'.now()->format('Ymd').'.xlsx');
    }

    public function create(): View
    {
        $suppliers = Supplier::orderBy('name')->get();
        $ingredients = Ingredient::active()->with('unit')->orderBy('name')->get();

        return view('warehouse.purchase-orders.create', compact('suppliers', 'ingredients'));
    }

    public function store(StorePurchaseOrderRequest $request): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data) {
            $purchaseOrder = PurchaseOrder::create([
                'supplier_id' => $data['supplier_id'],
                'po_number' => $this->generatePoNumber(),
                'order_date' => now()->toDateString(),
                'status' => PurchaseOrderStatus::Draft,
                'created_by' => auth()->id(),
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($data['items'] as $item) {
                $purchaseOrder->items()->create([
                    'ingredient_id' => $item['ingredient_id'],
                    'quantity_ordered' => $item['quantity_ordered'],
                    'quantity_received' => 0,
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $item['quantity_ordered'] * $item['unit_price'],
                ]);
            }
        });

        return redirect()->route('warehouse.purchase-orders.index')->with('status', 'PO berhasil dibuat.');
    }

    public function show(PurchaseOrder $purchaseOrder): View
    {
        $purchaseOrder->load(['supplier', 'items.ingredient']);

        return view('warehouse.purchase-orders.show', compact('purchaseOrder'));
    }

    public function exportPdf(PurchaseOrder $purchaseOrder): Response
    {
        $purchaseOrder->load(['supplier', 'items.ingredient']);

        return Pdf::loadView('exports.pdf.purchase-order', compact('purchaseOrder'))
            ->download($purchaseOrder->po_number.'.pdf');
    }

    public function markAsOrdered(PurchaseOrder $purchaseOrder): RedirectResponse
    {
        abort_unless($purchaseOrder->status === PurchaseOrderStatus::Draft, 409, 'Hanya PO berstatus draft yang bisa dipesan.');

        $purchaseOrder->update(['status' => PurchaseOrderStatus::Ordered]);

        return redirect()->route('warehouse.purchase-orders.index')->with('status', 'PO berhasil dipesan ke pemasok.');
    }

    public function cancel(PurchaseOrder $purchaseOrder): RedirectResponse
    {
        abort_unless(
            in_array($purchaseOrder->status, [PurchaseOrderStatus::Draft, PurchaseOrderStatus::Ordered], true),
            409,
            'PO yang sudah menerima barang tidak bisa dibatalkan.'
        );

        $purchaseOrder->update(['status' => PurchaseOrderStatus::Cancelled]);

        return redirect()->route('warehouse.purchase-orders.index')->with('status', 'PO berhasil dibatalkan.');
    }

    private function generatePoNumber(): string
    {
        do {
            $number = 'PO-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (PurchaseOrder::where('po_number', $number)->exists());

        return $number;
    }
}