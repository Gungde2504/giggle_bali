<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    @include('exports.pdf.partials.style')
</head>
<body>
    <h1>Kartu Stok</h1>
    <p class="subtitle">{{ $ingredient->name }} &ndash; Stok saat ini: {{ number_format($ingredient->current_stock, 3, ',', '.') }} {{ $ingredient->unit->symbol ?? '' }}</p>

    @if ($movements->isEmpty())
        <p class="empty-note">Belum ada pergerakan stok untuk bahan ini.</p>
    @else
        <table>
            <thead>
                <tr><th>Waktu</th><th>Jenis</th><th>Kuantitas</th><th>Saldo Setelah</th><th>Catatan</th></tr>
            </thead>
            <tbody>
                @foreach ($movements as $movement)
                    <tr>
                        <td>{{ $movement->occurred_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $movement->type->label() }}</td>
                        <td>{{ number_format($movement->quantity, 3, ',', '.') }}</td>
                        <td>{{ number_format($movement->balance_after, 3, ',', '.') }}</td>
                        <td>{{ $movement->note ?: '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
