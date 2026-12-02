<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    @include('exports.pdf.partials.style')
</head>
<body>
    <h1>Laporan Persediaan</h1>
    <p class="subtitle">Pergerakan stok periode {{ $from->format('d/m/Y') }} &ndash; {{ $to->format('d/m/Y') }}</p>

    <h2 class="section">Peringatan Stok Rendah</h2>
    @if ($lowStock->isEmpty())
        <p class="empty-note">Tidak ada bahan dengan stok rendah.</p>
    @else
        <table>
            <thead>
                <tr><th>Nama</th><th>Kategori</th><th>Stok Saat Ini</th><th>Stok Minimum</th></tr>
            </thead>
            <tbody>
                @foreach ($lowStock as $ingredient)
                    <tr>
                        <td>{{ $ingredient->name }}</td>
                        <td>{{ $ingredient->category->name ?? '-' }}</td>
                        <td>{{ number_format($ingredient->current_stock, 3, ',', '.') }} {{ $ingredient->unit->symbol ?? '' }}</td>
                        <td>{{ number_format($ingredient->minimum_stock, 3, ',', '.') }} {{ $ingredient->unit->symbol ?? '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <h2 class="section">Bahan Akan Kedaluwarsa</h2>
    @if ($expiring->isEmpty())
        <p class="empty-note">Tidak ada bahan yang akan kedaluwarsa.</p>
    @else
        <table>
            <thead>
                <tr><th>Nama</th><th>Kategori</th><th>Tanggal Kedaluwarsa</th></tr>
            </thead>
            <tbody>
                @foreach ($expiring as $ingredient)
                    <tr>
                        <td>{{ $ingredient->name }}</td>
                        <td>{{ $ingredient->category->name ?? '-' }}</td>
                        <td>{{ $ingredient->expiry_date->format('d/m/Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <h2 class="section">Pergerakan Stok</h2>
    @if ($movements->isEmpty())
        <p class="empty-note">Tidak ada pergerakan stok pada periode yang dipilih.</p>
    @else
        <table>
            <thead>
                <tr><th>Tanggal</th><th>Bahan</th><th>Tipe</th><th>Kuantitas</th><th>Saldo Akhir</th></tr>
            </thead>
            <tbody>
                @foreach ($movements as $movement)
                    <tr>
                        <td>{{ $movement->occurred_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $movement->ingredient->name ?? '-' }}</td>
                        <td>{{ $movement->type->label() }}</td>
                        <td>{{ number_format($movement->quantity, 3, ',', '.') }}</td>
                        <td>{{ number_format($movement->balance_after, 3, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
