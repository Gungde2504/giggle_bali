<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    @include('exports.pdf.partials.style')
</head>
<body>
    <h1>Stock Opname</h1>
    <p class="subtitle">Riwayat penyesuaian stok hasil penghitungan fisik</p>

    @if ($opnames->isEmpty())
        <p class="empty-note">Belum ada stock opname.</p>
    @else
        <table>
            <thead>
                <tr><th>Tanggal</th><th>Dilakukan Oleh</th><th>Jumlah Item</th><th>Item Berbeda</th><th>Catatan</th></tr>
            </thead>
            <tbody>
                @foreach ($opnames as $opname)
                    @php $differingCount = $opname->items->filter(fn ($item) => (float) $item->difference !== 0.0)->count(); @endphp
                    <tr>
                        <td>{{ $opname->opname_date->format('d/m/Y') }}</td>
                        <td>{{ $opname->performer->name ?? '-' }}</td>
                        <td>{{ $opname->items->count() }} item</td>
                        <td>{{ $differingCount }}</td>
                        <td>{{ $opname->notes ?: '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
