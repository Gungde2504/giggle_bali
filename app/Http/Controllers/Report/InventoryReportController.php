<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Http\Requests\Report\ReportPeriodRequest;
use App\Services\Inventory\InventoryReportService;
use Illuminate\View\View;

/**
 * FR-41.
 */
class InventoryReportController extends Controller
{
    public function index(ReportPeriodRequest $request, InventoryReportService $inventoryReportService): View
    {
        $from = $request->periodStart();
        $to = $request->periodEnd();

        $lowStock = $inventoryReportService->lowStockIngredients();
        $expiring = $inventoryReportService->expiringIngredients();
        $movements = $inventoryReportService->movements($from, $to);

        return view('reports.inventory', compact('lowStock', 'expiring', 'movements', 'from', 'to'));
    }
}