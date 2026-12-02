<?php

namespace App\Http\Controllers\Production;

use App\Enums\StockMovementType;
use App\Exports\IngredientUsageExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Production\StoreIngredientUsageRequest;
use App\Models\Ingredient;
use App\Models\IngredientUsage;
use App\Models\ProductionRecord;
use App\Services\Inventory\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * FR-22, ALUR §10: pemakaian bahan aktual. Satu-satunya titik
 * pengurangan stok untuk pemakaian ada di StockService::reduce().
 * Append-only (audit trail) - tidak ada edit/update.
 */
class IngredientUsageController extends Controller
{
    public function index(): View
    {
        $usages = IngredientUsage::with(['ingredient', 'productionRecord'])->latest('used_at')->paginate(15);
        $ingredients = Ingredient::active()->with('unit')->orderBy('name')->get();
        $productionRecords = ProductionRecord::with('product')->latest('produced_at')->get();

        return view('production.ingredient-usages.index', compact('usages', 'ingredients', 'productionRecords'));
    }

    public function exportExcel(): BinaryFileResponse
    {
        $usages = IngredientUsage::with(['ingredient', 'productionRecord.product'])->latest('used_at')->get();

        return Excel::download(new IngredientUsageExport($usages), 'pemakaian-bahan-'.now()->format('Ymd').'.xlsx');
    }

    public function create(): View
    {
        $ingredients = Ingredient::active()->with('unit')->orderBy('name')->get();
        $productionRecords = ProductionRecord::with('product')->latest('produced_at')->get();

        return view('production.ingredient-usages.create', compact('ingredients', 'productionRecords'));
    }

    public function store(StoreIngredientUsageRequest $request, StockService $stockService): RedirectResponse
    {
        $data = $request->validated();
        $ingredient = Ingredient::findOrFail($data['ingredient_id']);

        DB::transaction(function () use ($data, $ingredient, $stockService) {
            $usage = IngredientUsage::create([
                'production_record_id' => $data['production_record_id'] ?? null,
                'ingredient_id' => $ingredient->id,
                'quantity' => $data['quantity'],
                'used_at' => now(),
                'recorded_by' => auth()->id(),
                'notes' => $data['notes'] ?? null,
            ]);

            $stockService->reduce(
                $ingredient,
                (float) $data['quantity'],
                StockMovementType::Out,
                $usage,
                auth()->id(),
                'Pemakaian bahan aktual (FR-22)'.(isset($data['notes']) ? " - {$data['notes']}" : ''),
            );
        });

        return redirect()->route('production.ingredient-usages.index')->with('status', 'Pemakaian bahan berhasil dicatat.');
    }
}