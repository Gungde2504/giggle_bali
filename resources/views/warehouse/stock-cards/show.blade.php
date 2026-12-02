<x-app-layout title="Kartu Stok" :description="$ingredient->name">
    <div class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('warehouse.stock-cards.index') }}" class="focus-ring inline-flex items-center gap-1 rounded text-sm font-medium text-subtle hover:text-ink">
                <x-icon name="chevron-down" class="h-4 w-4 rotate-90" />
                Kembali ke daftar bahan
            </a>
            <x-export-buttons
                :pdf-url="route('warehouse.stock-cards.export.pdf', $ingredient)"
                :excel-url="route('warehouse.stock-cards.export.excel', $ingredient)"
            />
        </div>

        <div class="rounded-2xl border border-line bg-surface p-5 shadow-card">
            <p class="text-sm text-subtle">Stok Saat Ini</p>
            <p class="mt-1 text-2xl font-semibold text-ink">
                {{ number_format($ingredient->current_stock, 3, ',', '.') }} {{ $ingredient->unit->symbol ?? '' }}
            </p>
        </div>

        <x-data-table
            :headers="['Waktu', 'Jenis', 'Kuantitas', 'Saldo Setelah', 'Catatan']"
            :empty="$movements->isEmpty()"
            empty-title="Belum ada pergerakan stok"
            empty-description="Riwayat pembelian, pemakaian, waste, dan stock opname bahan ini akan muncul di sini."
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
        </x-data-table>
    </div>
</x-app-layout>
