<?php

namespace App\Http\Controllers\Owner;

use App\Exports\TransactionExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Report\ReportPeriodRequest;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * FR-14: Owner/Manager melihat daftar dan detail transaksi dummy.
 * Read-only - transaksi dibuat oleh TransactionSimulatorService, bukan form input manual.
 */
class TransactionController extends Controller
{
    public function index(ReportPeriodRequest $request): View
    {
        $from = $request->periodStart();
        $to = $request->periodEnd();

        $transactions = Transaction::with('items.product')
            ->whereBetween('transacted_at', [$from, $to])
            ->latest('transacted_at')
            ->paginate(15)
            ->withQueryString();

        return view('owner.transactions.index', compact('transactions', 'from', 'to'));
    }

    public function show(Transaction $transaction): View
    {
        $transaction->load('items.product');

        return view('owner.transactions.show', compact('transaction'));
    }

    public function exportPdf(ReportPeriodRequest $request): Response
    {
        $from = $request->periodStart();
        $to = $request->periodEnd();

        $transactions = Transaction::with('items.product')
            ->whereBetween('transacted_at', [$from, $to])
            ->latest('transacted_at')
            ->get();

        return Pdf::loadView('exports.pdf.transactions', compact('transactions', 'from', 'to'))
            ->download('transaksi-'.$from->format('Ymd').'-'.$to->format('Ymd').'.pdf');
    }

    public function exportExcel(ReportPeriodRequest $request): BinaryFileResponse
    {
        $from = $request->periodStart();
        $to = $request->periodEnd();

        $transactions = Transaction::with('items.product')
            ->whereBetween('transacted_at', [$from, $to])
            ->latest('transacted_at')
            ->get();

        return Excel::download(
            new TransactionExport($transactions),
            'transaksi-'.$from->format('Ymd').'-'.$to->format('Ymd').'.xlsx',
        );
    }
}
