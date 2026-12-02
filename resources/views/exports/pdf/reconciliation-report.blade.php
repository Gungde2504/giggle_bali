<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    @include('exports.pdf.partials.style')
</head>
<body>
    <h1>Rekonsiliasi Bahan</h1>
    <p class="subtitle">Periode {{ $from->format('d/m/Y') }} &ndash; {{ $to->format('d/m/Y') }}</p>

    @if ($rows->isEmpty())
        <p class="empty-note">Belum ada data rekonsiliasi pada periode ini.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Bahan</th>
                    <th class="text-right">Estimasi</th>
                    <th class="text-right">Aktual</th>
                    <th class="text-right">Selisih</th>
                    <th class="text-right">% Selisih</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rows as $row)
                    <tr>
                        <td>{{ $row['ingredient']->name }}</td>
                        <td class="text-right">{{ number_format($row['estimated_quantity'], 3, ',', '.') }}</td>
                        <td class="text-right">{{ number_format($row['actual_quantity'], 3, ',', '.') }}</td>
                        <td class="text-right">{{ number_format($row['difference'], 3, ',', '.') }}</td>
                        <td class="text-right">{{ $row['difference_percent'] !== null ? number_format($row['difference_percent'], 1, ',', '.').'%' : '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
