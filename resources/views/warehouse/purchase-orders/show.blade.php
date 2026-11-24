@php
    $statusVariant = match ($purchaseOrder->status->value) {
        'draft' => 'neutral',
        'ordered' => 'info',
        'partially_received' => 'warning',
        'received' => 'success',
        'cancelled' => 'danger',
    };
@endphp

<x-app-layout title="Detail PO" :description="$purchaseOrder->po_number">
    <div class="mx-auto max-w-2xl space-y-4">
        @if (session('status'))
            <div class="rounded-lg bg-success/10 px-4 py-3 text-sm font-medium text-success">{{ session('status') }}</div>
        @endif

        <a href="{{ route('warehouse.purchase-orders.index') }}" class="focus-ring inline-flex items-center gap-1 rounded text-sm font-medium text-subtle hover:text-ink">
            <x-icon name="chevron-down" class="h-4 w-4 rotate-90" />
            Kembali ke daftar PO
        </a>

        <div class="rounded-2xl border border-line bg-surface p-6 shadow-card">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-line pb-4">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-subtle">No. PO</p>
                    <p class="mt-1 text-lg font-semibold text-ink">{{ $purchaseOrder->po_number }}</p>
                    <p class="mt-1 text-sm text-subtle">{{ $purchaseOrder->supplier->name }} — {{ $purchaseOrder->order_date->format('d/m/Y') }}</p>
                </div>
                <x-status-badge :status="$statusVariant" :label="$purchaseOrder->status->label()" />
            </div>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full min-w-[520px] text-left text-sm">
                    <thead class="text-xs font-medium uppercase tracking-wide text-subtle">
                        <tr>
                            <th class="py-2">Bahan</th>
                            <th class="py-2 text-right">Qty Pesan</th>
                            <th class="py-2 text-right">Qty Diterima</th>
                            <th class="py-2 text-right">Harga</th>
                            <th class="py-2 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($purchaseOrder->items as $item)
                            <tr>
                                <td class="py-2.5 text-ink">{{ $item->ingredient->name }}</td>
                                <td class="py-2.5 text-right text-subtle">{{ number_format($item->quantity_ordered, 3, ',', '.') }}</td>
                                <td class="py-2.5 text-right text-subtle">{{ number_format($item->quantity_received, 3, ',', '.') }}</td>
                                <td class="py-2.5 text-right text-subtle">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                <td class="py-2.5 text-right text-ink">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 flex justify-between border-t border-line pt-4 text-base font-semibold text-ink">
                <span>Total</span>
                <span>Rp {{ number_format($purchaseOrder->items->sum('subtotal'), 0, ',', '.') }}</span>
            </div>

            @if ($purchaseOrder->notes)
                <p class="mt-4 rounded-lg bg-page px-3 py-2 text-sm text-subtle">{{ $purchaseOrder->notes }}</p>
            @endif

            <div class="mt-4 flex flex-wrap items-center justify-end gap-2 border-t border-line pt-4">
                @if ($purchaseOrder->status->value === 'draft')
                    <form method="POST" action="{{ route('warehouse.purchase-orders.cancel', $purchaseOrder) }}" onsubmit="return confirm('Batalkan PO ini?')">
                        @csrf
                        @method('PATCH')
                        <x-secondary-button type="submit" class="!text-danger">Batalkan</x-secondary-button>
                    </form>
                    <form method="POST" action="{{ route('warehouse.purchase-orders.mark-ordered', $purchaseOrder) }}">
                        @csrf
                        @method('PATCH')
                        <x-primary-button type="submit">Pesan ke Pemasok</x-primary-button>
                    </form>
                @endif

                @if ($purchaseOrder->status->value === 'ordered')
                    <form method="POST" action="{{ route('warehouse.purchase-orders.cancel', $purchaseOrder) }}" onsubmit="return confirm('Batalkan PO ini?')">
                        @csrf
                        @method('PATCH')
                        <x-secondary-button type="submit" class="!text-danger">Batalkan</x-secondary-button>
                    </form>
                @endif

                @if (in_array($purchaseOrder->status->value, ['ordered', 'partially_received'], true))
                    <a href="{{ route('warehouse.goods-receipts.create', $purchaseOrder) }}">
                        <x-primary-button type="button">Terima Barang</x-primary-button>
                    </a>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
