<?php

namespace App\Http\Controllers\Report;

use App\Exports\ProductionReportExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Report\ReportPeriodRequest;
use App\Services\Production\ProductionReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * FR-42.
 */
class ProductionReportController extends Controller
{
    public function index(ReportPeriodRequest $request, ProductionReportService $productionReportService): View
    {
        $from = $request->periodStart();
        $to = $request->periodEnd();

        $summary = $productionReportService->summary($from, $to);

        return view('reports.production', compact('summary', 'from', 'to'));
    }

    public function exportPdf(ReportPeriodRequest $request, ProductionReportService $productionReportService): Response
    {
        $from = $request->periodStart();
        $to = $request->periodEnd();

        $summary = $productionReportService->summary($from, $to);

        return Pdf::loadView('exports.pdf.production-report', compact('summary', 'from', 'to'))
            ->download('laporan-produksi-'.$from->format('Ymd').'-'.$to->format('Ymd').'.pdf');
    }

    public function exportExcel(ReportPeriodRequest $request, ProductionReportService $productionReportService): BinaryFileResponse
    {
        $from = $request->periodStart();
        $to = $request->periodEnd();

        $summary = $productionReportService->summary($from, $to);

        return Excel::download(
            new ProductionReportExport($summary),
            'laporan-produksi-'.$from->format('Ymd').'-'.$to->format('Ymd').'.xlsx',
        );
    }
}