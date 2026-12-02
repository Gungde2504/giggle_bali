<?php

namespace App\Http\Controllers\Production;

use App\Http\Controllers\Controller;
use App\Models\ProductionRecord;
use App\Models\WasteRecord;
use App\Services\Production\ProductionReportService;
use App\Services\Recipe\IngredientRequirementService;
use App\Services\Sales\SalesReportService;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

/**
 * Dashboard Staff Produksi (DESIGN_GUIDELINE §6.4): ringkasan produksi hari
 * ini, estimasi kebutuhan bahan & produk permintaan tertinggi (7 hari
 * terakhir, murni estimasi teoritis dari IngredientRequirementService -
 * dibedakan secara visual dari pemakaian aktual), serta aktivitas produksi
 * & waste terbaru. Murni membaca data lewat Service yang sudah ada -
 * tidak ada logika bisnis baru di sini.
 */
class DashboardController extends Controller
{
    public function index(
        ProductionReportService $productionReportService,
        IngredientRequirementService $ingredientRequirementService,
        SalesReportService $salesReportService,
    ): View {
        $today = Carbon::now();
        $todayStart = $today->copy()->startOfDay();
        $todayEnd = $today->copy()->endOfDay();
        $weekStart = $todayStart->copy()->subDays(6);

        $productionSummary = $productionReportService->summary($todayStart, $todayEnd);

        $ingredientRequirements = $ingredientRequirementService->estimate($weekStart, $todayEnd)
            ->sortByDesc('required_quantity')
            ->take(5)
            ->values();

        $topProducts = $salesReportService->topProducts($weekStart, $todayEnd, 5);

        $recentRecords = ProductionRecord::with('product')->latest('produced_at')->take(5)->get();
        $recentWaste = WasteRecord::with(['ingredient', 'product'])->latest('wasted_at')->take(5)->get();

        return view('production.dashboard', [
            'productionSummary' => $productionSummary,
            'ingredientRequirements' => $ingredientRequirements,
            'topProducts' => $topProducts,
            'recentRecords' => $recentRecords,
            'recentWaste' => $recentWaste,
        ]);
    }
}
