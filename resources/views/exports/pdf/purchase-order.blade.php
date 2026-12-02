<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    @include('exports.pdf.partials.style')
</head>
<body>
    <h1>Detail PO {{ $purchaseOrder->po_number }}</h1>
    <p class="subtitle">{{ $purchaseOrder->supplier->name }} &ndash; {{ $purchaseOrder->order_date->format('d/m/Y') }} &ndash; Status: {{ $purchaseOrder->status->label() }}</p>

    <table>
        <thead>
            <tr>
                <th>Bahan</th>
                <th class="text-right">Qty Pesan</th>
                <th class="text-right">Qty Diterima</th>
                <th class="text-right">Harga</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($purchaseOrder->items as $item)
                <tr>
                    <td>{{ $item->ingredient->name }}</td>
                    <td class="text-right">{{ number_format($item->quantity_ordered, 3, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($item->quantity_received, 3, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="4" class="text-right"><strong>Total</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($purchaseOrder->items->sum('subtotal'), 0, ',', '.') }}</strong></td>
            </tr>
        </tbody>
    </table>

    @if ($purchaseOrder->notes)
        <p>Catatan: {{ $purchaseOrder->notes }}</p>
    @endif
</body>
</html>
