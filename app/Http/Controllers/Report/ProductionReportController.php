<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Http\Requests\Report\ReportPeriodRequest;
use App\Services\Production\ProductionReportService;
use Illuminate\View\View;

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
}