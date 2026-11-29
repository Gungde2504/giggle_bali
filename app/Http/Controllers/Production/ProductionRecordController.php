<?php

namespace App\Http\Controllers\Production;

use App\Http\Controllers\Controller;
use App\Http\Requests\Production\StoreProductionRecordRequest;
use App\Models\Product;
use App\Models\ProductionPlan;
use App\Models\ProductionRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * FR-21: catat hasil produksi. Append-only (audit trail).
 */
class ProductionRecordController extends Controller
{
    public function index(): View
    {
        $records = ProductionRecord::with(['product', 'productionPlan'])->latest('produced_at')->paginate(15);
        $products = Product::active()->orderBy('name')->get();
        $plans = ProductionPlan::with('product')->latest('planned_date')->get();

        return view('production.records.index', compact('records', 'products', 'plans'));
    }

    public function create(): View
    {
        $products = Product::active()->orderBy('name')->get();
        $plans = ProductionPlan::with('product')->latest('planned_date')->get();

        return view('production.records.create', compact('products', 'plans'));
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