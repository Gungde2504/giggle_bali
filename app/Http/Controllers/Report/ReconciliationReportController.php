<?php

namespace App\Http\Controllers\Report;

use App\Exports\ReconciliationReportExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Report\ReportPeriodRequest;
use App\Services\Inventory\ReconciliationReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Laporan rekonsiliasi estimasi vs pemakaian aktual (PENYESUAIAN-TA.md
 * Bagian 4) - representasi konkret aturan bisnis §8.7.
 */
class ReconciliationReportController extends Controller
{
    public function index(ReportPeriodRequest $request, ReconciliationReportService $reconciliationReportService): View
    {
        $from = $request->periodStart();
        $to = $request->periodEnd();

        $rows = $reconciliationReportService->compare($from, $to);

        return view('reports.reconciliation', compact('rows', 'from', 'to'));
    }

    public function exportPdf(ReportPeriodRequest $request, ReconciliationReportService $reconciliationReportService): Response
    {
        $from = $request->periodStart();
        $to = $request->periodEnd();

        $rows = $reconciliationReportService->compare($from, $to);

        return Pdf::loadView('exports.pdf.reconciliation-report', compact('rows', 'from', 'to'))
            ->download('rekonsiliasi-bahan-'.$from->format('Ymd').'-'.$to->format('Ymd').'.pdf');
    }

    public function exportExcel(ReportPeriodRequest $request, ReconciliationReportService $reconciliationReportService): BinaryFileResponse
    {
        $from = $request->periodStart();
        $to = $request->periodEnd();

        $rows = $reconciliationReportService->compare($from, $to);

        return Excel::download(
            new ReconciliationReportExport($rows),
            'rekonsiliasi-bahan-'.$from->format('Ymd').'-'.$to->format('Ymd').'.xlsx',
        );
    }
}
