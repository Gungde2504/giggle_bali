<?php

namespace App\Http\Controllers\Warehouse;

use App\Enums\StockMovementType;
use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use App\Models\StockMovement;
use App\Services\Inventory\InventoryReportService;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

/**
 * Dashboard Staff Gudang (DESIGN_GUIDELINE §6.5): total jenis bahan, bahan
 * stok rendah & mendekati kedaluwarsa, ringkasan stok masuk/keluar hari
 * ini, aktivitas penerimaan terbaru, dan akses cepat ke stock opname.
 * Murni membaca data lewat Service/Model yang sudah ada - tidak ada
 * logika bisnis baru di sini.
 */
class DashboardController extends Controller
{
    public function index(InventoryReportService $inventoryReportService): View
    {
        $todayStart = Carbon::now()->startOfDay();
        $todayEnd = Carbon::now()->endOfDay();

        $lowStock = $inventoryReportService->lowStockIngredients();
        $expiring = $inventoryReportService->expiringIngredients();

        $stockInToday = (float) StockMovement::whereBetween('occurred_at', [$todayStart, $todayEnd])
            ->where('type', StockMovementType::In)
            ->sum('quantity');

        $stockOutToday = (float) StockMovement::whereBetween('occurred_at', [$todayStart, $todayEnd])
            ->where('type', StockMovementType::Out)
            ->sum('quantity');

        $recentReceipts = StockMovement::with('ingredient')
            ->where('type', StockMovementType::In)
            ->latest('occurred_at')
            ->take(5)
            ->get();

        return view('warehouse.dashboard', [
            'totalActiveIngredients' => Ingredient::active()->count(),
            'lowStock' => $lowStock,
            'expiring' => $expiring,
            'stockInToday' => $stockInToday,
            'stockOutToday' => $stockOutToday,
            'recentReceipts' => $recentReceipts,
        ]);
    }
}
