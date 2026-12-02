<?php

namespace App\Http\Controllers\Warehouse;

use App\Exports\StockMovementExport;
use App\Http\Controllers\Controller;
use App\Models\StockMovement;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * FR-27: viewer ledger stok masuk/keluar. Read-only - pergerakan
 * stok hanya dibuat lewat StockService dari modul lain.
 */
class StockMovementController extends Controller
{
    public function index(): View
    {
        $movements = StockMovement::with('ingredient')->latest('occurred_at')->paginate(20);

        return view('warehouse.stock-movements.index', compact('movements'));
    }

    public function exportPdf(): Response
    {
        $movements = StockMovement::with('ingredient')->latest('occurred_at')->get();

        return Pdf::loadView('exports.pdf.stock-movements', compact('movements'))
            ->download('pergerakan-stok-'.now()->format('Ymd').'.pdf');
    }

    public function exportExcel(): BinaryFileResponse
    {
        $movements = StockMovement::with('ingredient')->latest('occurred_at')->get();

        return Excel::download(new StockMovementExport($movements), 'pergerakan-stok-'.now()->format('Ymd').'.xlsx');
    }
}