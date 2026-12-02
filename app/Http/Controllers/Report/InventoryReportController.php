<?php

namespace App\Http\Controllers\Report;

use App\Exports\InventoryReportExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Report\ReportPeriodRequest;
use App\Services\Inventory\InventoryReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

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

    public function exportPdf(ReportPeriodRequest $request, InventoryReportService $inventoryReportService): Response
    {
        $from = $request->periodStart();
        $to = $request->periodEnd();

        $lowStock = $inventoryReportService->lowStockIngredients();
        $expiring = $inventoryReportService->expiringIngredients();
        $movements = $inventoryReportService->movements($from, $to);

        return Pdf::loadView('exports.pdf.inventory-report', compact('lowStock', 'expiring', 'movements', 'from', 'to'))
            ->download('laporan-persediaan-'.$from->format('Ymd').'-'.$to->format('Ymd').'.pdf');
    }

    public function exportExcel(ReportPeriodRequest $request, InventoryReportService $inventoryReportService): BinaryFileResponse
    {
        $from = $request->periodStart();
        $to = $request->periodEnd();

        $lowStock = $inventoryReportService->lowStockIngredients();
        $expiring = $inventoryReportService->expiringIngredients();
        $movements = $inventoryReportService->movements($from, $to);

        return Excel::download(
            new InventoryReportExport($lowStock, $expiring, $movements),
            'laporan-persediaan-'.$from->format('Ymd').'-'.$to->format('Ymd').'.xlsx',
        );
    }
}