<?php

namespace App\Http\Controllers\Warehouse;

use App\Http\Controllers\Controller;
use App\Models\StockMovement;
use Illuminate\View\View;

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
}