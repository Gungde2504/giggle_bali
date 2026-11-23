<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Http\Requests\Report\ReportPeriodRequest;
use App\Services\Sales\SalesReportService;
use Illuminate\View\View;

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
}