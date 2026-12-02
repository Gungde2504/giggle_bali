<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    @include('exports.pdf.partials.style')
</head>
<body>
    <h1>Laporan Penjualan</h1>
    <p class="subtitle">Periode {{ $from->format('d/m/Y') }} &ndash; {{ $to->format('d/m/Y') }}</p>

    <table>
        <tr><th>Jumlah Transaksi</th><td>{{ number_format($summary['transaction_count'], 0, ',', '.') }}</td></tr>
        <tr><th>Total Pendapatan</th><td>Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</td></tr>
    </table>

    <h2 class="section">Penjualan per Hari</h2>
    @if ($byPeriod->isEmpty())
        <p class="empty-note">Tidak ada transaksi pada periode yang dipilih.</p>
    @else
        <table>
            <thead>
                <tr><th>Tanggal</th><th>Jumlah Transaksi</th><th>Total Pendapatan</th></tr>
            </thead>
            <tbody>
                @foreach ($byPeriod as $row)
                    <tr>
                        <td>{{ \Illuminate\Support\Carbon::parse($row->date)->format('d/m/Y') }}</td>
                        <td>{{ $row->transaction_count }}</td>
                        <td class="text-right">Rp {{ number_format($row->total_revenue, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <h2 class="section">Produk Terlaris</h2>
    @if ($topProducts->isEmpty())
        <p class="empty-note">Tidak ada produk terjual pada periode yang dipilih.</p>
    @else
        <table>
            <thead>
                <tr><th>Produk</th><th>Kuantitas Terjual</th><th>Total Pendapatan</th></tr>
            </thead>
            <tbody>
                @foreach ($topProducts as $item)
                    <tr>
                        <td>{{ $item->product->name ?? '-' }}</td>
                        <td>{{ number_format($item->total_quantity, 0, ',', '.') }}</td>
                        <td class="text-right">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
