<?php

namespace App\Http\Controllers\Production;

use App\Exports\ProductionRecordExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Production\StoreProductionRecordRequest;
use App\Models\Product;
use App\Models\ProductionRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * FR-21: catat hasil produksi. Append-only (audit trail).
 */
class ProductionRecordController extends Controller
{
    public function index(): View
    {
        $records = ProductionRecord::with('product')->latest('produced_at')->paginate(15);
        $products = Product::active()->orderBy('name')->get();

        return view('production.records.index', compact('records', 'products'));
    }

    public function exportExcel(): BinaryFileResponse
    {
        $records = ProductionRecord::with('product')->latest('produced_at')->get();

        return Excel::download(new ProductionRecordExport($records), 'hasil-produksi-'.now()->format('Ymd').'.xlsx');
    }

    public function create(): View
    {
        $products = Product::active()->orderBy('name')->get();

        return view('production.records.create', compact('products'));
    }

    public function store(StoreProductionRecordRequest $request): RedirectResponse
    {
        ProductionRecord::create($request->validated() + [
            'produced_at' => now(),
            'recorded_by' => auth()->id(),
        ]);

        return redirect()->route('production.records.index')->with('status', 'Hasil produksi berhasil dicatat.');
    }
}