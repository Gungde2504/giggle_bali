<?php

namespace App\Http\Controllers\Warehouse;

use App\Exports\StockCardExport;
use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use App\Services\Inventory\StockCardService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * FR-28: kartu stok per bahan.
 */
class StockCardController extends Controller
{
    public function index(): View
    {
        $ingredients = Ingredient::active()->orderBy('name')->paginate(15);

        return view('warehouse.stock-cards.index', compact('ingredients'));
    }

    public function show(Ingredient $ingredient, StockCardService $stockCardService): View
    {
        $movements = $stockCardService->getCard($ingredient);

        return view('warehouse.stock-cards.show', compact('ingredient', 'movements'));
    }

    public function exportPdf(Ingredient $ingredient, StockCardService $stockCardService): Response
    {
        $movements = $stockCardService->getCard($ingredient);

        return Pdf::loadView('exports.pdf.stock-card', compact('ingredient', 'movements'))
            ->download('kartu-stok-'.$ingredient->id.'-'.now()->format('Ymd').'.pdf');
    }

    public function exportExcel(Ingredient $ingredient, StockCardService $stockCardService): BinaryFileResponse
    {
        $movements = $stockCardService->getCard($ingredient);

        return Excel::download(new StockCardExport($movements), 'kartu-stok-'.$ingredient->id.'-'.now()->format('Ymd').'.xlsx');
    }
}