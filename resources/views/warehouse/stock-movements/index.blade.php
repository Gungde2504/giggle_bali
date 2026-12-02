<x-app-layout title="Stok Masuk/Keluar" description="Ledger seluruh pergerakan stok bahan baku (read-only).">
    <div class="mb-4 flex justify-end">
        <x-export-buttons
            :pdf-url="route('warehouse.stock-movements.export.pdf')"
            :excel-url="route('warehouse.stock-movements.export.excel')"
        />
    </div>

    <x-data-table
        :headers="['Waktu', 'Bahan', 'Jenis', 'Kuantitas', 'Saldo Setelah', 'Catatan']"
        :empty="$movements->isEmpty()"
        empty-title="Belum ada pergerakan stok"
        empty-description="Pergerakan stok akan tercatat otomatis dari pembelian, pemakaian, waste, atau stock opname."
    >
        @foreach ($movements as $movement)
            @php
                $typeVariant = match ($movement->type->value) {
                    'in' => 'success',
                    'out' => 'info',
                    'waste' => 'warning',
                    'adjustment' => 'neutral',
                };
                $qty = (float) $movement->quantity;
                $isNegative = match ($movement->type->value) {
                    'out', 'waste' => true,
                    'adjustment' => $qty < 0,
                    default => false,
                };
            @endphp
            <tr>
                <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $movement->occurred_at->format('d/m/Y H:i') }}</td>
                <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $movement->ingredient->name }}</td>
                <td class="whitespace-nowrap px-4 py-3">
                    <x-status-badge :status="$typeVariant" :label="$movement->type->label()" />
                </td>
                <td class="whitespace-nowrap px-4 py-3 {{ $isNegative ? 'text-danger' : 'text-success' }}">
                    {{ $isNegative ? '-' : '+' }}{{ number_format(abs($qty), 3, ',', '.') }}
                </td>
                <td class="whitespace-nowrap px-4 py-3 text-ink">{{ number_format($movement->balance_after, 3, ',', '.') }}</td>
                <td class="px-4 py-3 text-subtle">{{ $movement->note ?: '-' }}</td>
            </tr>
        @endforeach

        <x-slot name="pagination">
            {{ $movements->links() }}
        </x-slot>
    </x-data-table>
</x-app-layout>
