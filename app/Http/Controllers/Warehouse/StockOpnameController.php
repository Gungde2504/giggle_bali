<?php

namespace App\Http\Controllers\Warehouse;

use App\Http\Controllers\Controller;
use App\Http\Requests\Inventory\StoreStockOpnameRequest;
use App\Models\StockOpname;
use App\Services\Inventory\StockOpnameService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * FR-29: stok opname - langsung disimpan tanpa approval (keputusan Tahap 2 §4).
 */
class StockOpnameController extends Controller
{
    public function index(): View
    {
        $opnames = StockOpname::with(['performer', 'items.ingredient'])->latest('opname_date')->paginate(15);

        return view('warehouse.stock-opnames.index', compact('opnames'));
    }

    public function create(): View
    {
        return view('warehouse.stock-opnames.create');
    }

    public function store(StoreStockOpnameRequest $request, StockOpnameService $stockOpnameService): RedirectResponse
    {
        $data = $request->validated();

        $stockOpnameService->record($data['items'], auth()->id(), $data['notes'] ?? null);

        return redirect()->route('warehouse.stock-opnames.index')->with('status', 'Stok opname berhasil disimpan.');
    }
}