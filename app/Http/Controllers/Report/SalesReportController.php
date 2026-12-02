<?php

namespace App\Http\Controllers\Report;

use App\Exports\SalesReportExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Report\ReportPeriodRequest;
use App\Services\Sales\SalesReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * FR-38, FR-39, FR-40.
 */
class SalesReportController extends Controller
{
    public function index(ReportPeriodRequest $request, SalesReportService $salesReportService): View
    {
        $from = $request->periodStart();
        $to = $request->periodEnd();

        $summary = $salesReportService->summary($from, $to);
        $byPeriod = $salesReportService->byPeriod($from, $to);
        $topProducts = $salesReportService->topProducts($from, $to);

        return view('reports.sales', compact('summary', 'byPeriod', 'topProducts', 'from', 'to'));
    }

    public function exportPdf(ReportPeriodRequest $request, SalesReportService $salesReportService): Response
    {
        $from = $request->periodStart();
        $to = $request->periodEnd();

        $summary = $salesReportService->summary($from, $to);
        $byPeriod = $salesReportService->byPeriod($from, $to);
        $topProducts = $salesReportService->topProducts($from, $to);

        return Pdf::loadView('exports.pdf.sales-report', compact('summary', 'byPeriod', 'topProducts', 'from', 'to'))
            ->download('laporan-penjualan-'.$from->format('Ymd').'-'.$to->format('Ymd').'.pdf');
    }

    public function exportExcel(ReportPeriodRequest $request, SalesReportService $salesReportService): BinaryFileResponse
    {
        $from = $request->periodStart();
        $to = $request->periodEnd();

        $summary = $salesReportService->summary($from, $to);
        $byPeriod = $salesReportService->byPeriod($from, $to);
        $topProducts = $salesReportService->topProducts($from, $to);

        return Excel::download(
            new SalesReportExport($summary, $byPeriod, $topProducts),
            'laporan-penjualan-'.$from->format('Ymd').'-'.$to->format('Ymd').'.xlsx',
        );
    }
}