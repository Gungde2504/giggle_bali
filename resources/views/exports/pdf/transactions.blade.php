<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    @include('exports.pdf.partials.style')
</head>
<body>
    <h1>Riwayat Transaksi</h1>
    <p class="subtitle">Periode {{ $from->format('d/m/Y') }} &ndash; {{ $to->format('d/m/Y') }} (simulasi)</p>

    @if ($transactions->isEmpty())
        <p class="empty-note">Tidak ada transaksi pada periode yang dipilih.</p>
    @else
        <table>
            <thead>
                <tr><th>No. Transaksi</th><th>Waktu</th><th>Item</th><th>Total</th></tr>
            </thead>
            <tbody>
                @foreach ($transactions as $transaction)
                    <tr>
                        <td>{{ $transaction->transaction_code }}</td>
                        <td>{{ $transaction->transacted_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $transaction->items->sum('quantity') }} item</td>
                        <td class="text-right">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
