<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use App\Services\Inventory\InventoryReportService;
use App\Services\Production\ProductionReportService;
use App\Services\Sales\SalesReportService;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

/**
 * Dashboard Owner/Manager (DESIGN_GUIDELINE §6.2): KPI penjualan & transaksi
 * hari ini, tren penjualan 7 hari terakhir, produk terlaris 30 hari terakhir,
 * ringkasan stok minimum, dan ringkasan produksi & waste hari ini. Murni
 * membaca data lewat Service yang sudah ada (FR-38-42) - tidak ada logika
 * bisnis baru di sini.
 */
class DashboardController extends Controller
{
    public function index(
        SalesReportService $salesReportService,
        InventoryReportService $inventoryReportService,
        ProductionReportService $productionReportService,
    ): View {
        $today = Carbon::now();
        $todayStart = $today->copy()->startOfDay();
        $todayEnd = $today->copy()->endOfDay();

        $yesterdayStart = $todayStart->copy()->subDay();
        $yesterdayEnd = $todayEnd->copy()->subDay();

        $todaySummary = $salesReportService->summary($todayStart, $todayEnd);
        $yesterdaySummary = $salesReportService->summary($yesterdayStart, $yesterdayEnd);

        $revenueChangePercent = $this->percentChange(
            $yesterdaySummary['total_revenue'],
            $todaySummary['total_revenue'],
        );
        $transactionDelta = $todaySummary['transaction_count'] - $yesterdaySummary['transaction_count'];

        $trendStart = $todayStart->copy()->subDays(6);
        $trendRows = $salesReportService->byPeriod($trendStart, $todayEnd)
            ->keyBy(fn ($row) => Carbon::parse($row->date)->toDateString());

        $salesTrend = collect(range(0, 6))->map(function (int $offset) use ($trendStart, $trendRows) {
            $date = $trendStart->copy()->addDays($offset);
            $row = $trendRows->get($date->toDateString());

            return [
                'label' => $date->translatedFormat('d M'),
                'total_revenue' => $row ? (float) $row->total_revenue : 0.0,
                'transaction_count' => $row ? (int) $row->transaction_count : 0,
            ];
        });

        $topProducts = $salesReportService->topProducts($todayStart->copy()->subDays(29), $todayEnd, 5);

        $lowStockIngredients = $inventoryReportService->lowStockIngredients();

        $productionSummary = $productionReportService->summary($todayStart, $todayEnd);

        return view('owner.dashboard', [
            'todaySummary' => $todaySummary,
            'revenueChangePercent' => $revenueChangePercent,
            'transactionDelta' => $transactionDelta,
            'salesTrend' => $salesTrend,
            'topProducts' => $topProducts,
            'lowStockIngredients' => $lowStockIngredients,
            'lowStockCount' => $lowStockIngredients->count(),
            'totalActiveIngredients' => Ingredient::active()->count(),
            'productionSummary' => $productionSummary,
        ]);
    }

    private function percentChange(float $previous, float $current): ?float
    {
        if ($previous <= 0.0) {
            return null;
        }

        return round((($current - $previous) / $previous) * 100, 1);
    }
}
