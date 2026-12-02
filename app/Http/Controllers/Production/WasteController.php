<?php

namespace App\Http\Controllers\Production;

use App\Enums\StockMovementType;
use App\Exports\WasteExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Production\StoreWasteRequest;
use App\Models\Ingredient;
use App\Models\Product;
use App\Models\ProductionRecord;
use App\Models\WasteRecord;
use App\Services\Inventory\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * FR-23: waste bahan baku atau produk jadi. Waste bahan memicu
 * StockService::reduce(); waste produk tidak (tidak ada stok produk jadi).
 * Append-only (audit trail) - tidak ada edit/update.
 */
class WasteController extends Controller
{
    public function index(): View
    {
        $wasteRecords = WasteRecord::with(['ingredient', 'product', 'productionRecord'])->latest('wasted_at')->paginate(15);
        $ingredients = Ingredient::active()->with('unit')->orderBy('name')->get();
        $products = Product::active()->orderBy('name')->get();
        $productionRecords = ProductionRecord::with('product')->latest('produced_at')->get();

        return view('production.waste.index', compact('wasteRecords', 'ingredients', 'products', 'productionRecords'));
    }

    public function exportExcel(): BinaryFileResponse
    {
        $wasteRecords = WasteRecord::with(['ingredient', 'product'])->latest('wasted_at')->get();

        return Excel::download(new WasteExport($wasteRecords), 'waste-'.now()->format('Ymd').'.xlsx');
    }

    public function create(): View
    {
        $ingredients = Ingredient::active()->with('unit')->orderBy('name')->get();
        $products = Product::active()->orderBy('name')->get();
        $productionRecords = ProductionRecord::with('product')->latest('produced_at')->get();

        return view('production.waste.create', compact('ingredients', 'products', 'productionRecords'));
    }

    public function store(StoreWasteRequest $request, StockService $stockService): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $stockService) {
            $waste = WasteRecord::create([
                'production_record_id' => $data['production_record_id'] ?? null,
                'ingredient_id' => $data['ingredient_id'] ?? null,
                'product_id' => $data['product_id'] ?? null,
                'quantity' => $data['quantity'],
                'reason' => $data['reason'],
                'recorded_by' => auth()->id(),
                'wasted_at' => now(),
            ]);

            if (! empty($data['ingredient_id'])) {
                $ingredient = Ingredient::findOrFail($data['ingredient_id']);

                $stockService->reduce(
                    $ingredient,
                    (float) $data['quantity'],
                    StockMovementType::Waste,
                    $waste,
                    auth()->id(),
                    "Waste: {$data['reason']}",
                );
            }
        });

        return redirect()->route('production.waste.index')->with('status', 'Waste berhasil dicatat.');
    }
}