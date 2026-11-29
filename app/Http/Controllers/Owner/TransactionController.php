<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\View\View;

/**
 * FR-14: Owner/Manager melihat daftar dan detail transaksi dummy.
 * Read-only - transaksi dibuat oleh TransactionSimulatorService, bukan form input manual.
 */
class TransactionController extends Controller
{
    public function index(): View
    {
        $transactions = Transaction::with('items.product')
            ->latest('transacted_at')
            ->paginate(15);

        return view('owner.transactions.index', compact('transactions'));
    }

    public function show(Transaction $transaction): View
    {
        $transaction->load('items.product');

        return view('owner.transactions.show', compact('transaction'));
    }
}
