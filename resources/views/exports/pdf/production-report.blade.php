<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    @include('exports.pdf.partials.style')
</head>
<body>
    <h1>Laporan Produksi</h1>
    <p class="subtitle">Periode {{ $from->format('d/m/Y') }} &ndash; {{ $to->format('d/m/Y') }}</p>

    <table>
        <tr><th>Total Diproduksi</th><td>{{ number_format($summary['total_quantity_produced'], 3, ',', '.') }}</td></tr>
        <tr><th>Total Pemakaian Bahan</th><td>{{ number_format($summary['total_ingredient_usage_quantity'], 3, ',', '.') }}</td></tr>
        <tr><th>Total Waste</th><td>{{ number_format($summary['total_waste_quantity'], 3, ',', '.') }}</td></tr>
    </table>
</body>
</html>
