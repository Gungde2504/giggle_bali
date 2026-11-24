<x-app-layout title="Pembelian" description="Pesanan pembelian (PO) bahan baku ke pemasok.">
    <div class="space-y-4">
        @if (session('status'))
            <div class="rounded-lg bg-success/10 px-4 py-3 text-sm font-medium text-success">{{ session('status') }}</div>
        @endif

        <div class="flex justify-end">
            <a href="{{ route('warehouse.purchase-orders.create') }}">
                <x-primary-button type="button">
                    <x-icon name="plus" class="h-4 w-4" />
                    Buat PO
                </x-primary-button>
            </a>
        </div>

        <x-data-table
            :headers="['No. PO', 'Pemasok', 'Tanggal', 'Jumlah Item', 'Total', 'Status', '']"
            :empty="$purchaseOrders->isEmpty()"
            empty-title="Belum ada PO"
            empty-description="Buat pesanan pembelian untuk menambah stok bahan baku."
        >
            <x-slot name="emptyAction">
                <a href="{{ route('warehouse.purchase-orders.create') }}">
                    <x-primary-button type="button">Buat PO</x-primary-button>
                </a>
            </x-slot>

            @foreach ($purchaseOrders as $po)
                @php
                    $statusVariant = match ($po->status->value) {
                        'draft' => 'neutral',
                        'ordered' => 'info',
                        'partially_received' => 'warning',
                        'received' => 'success',
                        'cancelled' => 'danger',
                    };
                @endphp
                <tr>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $po->po_number }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $po->supplier->name }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $po->order_date->format('d/m/Y') }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $po->items->count() }} item</td>
                    <td class="whitespace-nowrap px-4 py-3 text-ink">Rp {{ number_format($po->items->sum('subtotal'), 0, ',', '.') }}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <x-status-badge :status="$statusVariant" :label="$po->status->label()" />
                    </td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('warehouse.purchase-orders.show', $po) }}" class="focus-ring rounded text-sm font-medium text-brand hover:text-brand/80">
                                Detail
                            </a>
                            @if ($po->status->value === 'draft')
                                <form method="POST" action="{{ route('warehouse.purchase-orders.mark-ordered', $po) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="focus-ring rounded text-sm font-medium text-ink hover:text-brand">Pesan</button>
                                </form>
                            @endif
                            @if (in_array($po->status->value, ['ordered', 'partially_received'], true))
                                <a href="{{ route('warehouse.goods-receipts.create', $po) }}" class="focus-ring rounded text-sm font-medium text-success hover:text-success/80">
                                    Terima
                                </a>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach

            <x-slot name="pagination">
                {{ $purchaseOrders->links() }}
            </x-slot>
        </x-data-table>
    </div>
</x-app-layout>
