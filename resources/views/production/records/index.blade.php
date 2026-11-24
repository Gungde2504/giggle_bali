<x-app-layout title="Hasil Produksi" description="Catatan hasil produksi aktual (append-only, tidak bisa diubah).">
    <div class="space-y-4">
        @if (session('status'))
            <div class="rounded-lg bg-success/10 px-4 py-3 text-sm font-medium text-success">{{ session('status') }}</div>
        @endif

        <div class="flex justify-end">
            <a href="{{ route('production.records.create') }}">
                <x-primary-button type="button">
                    <x-icon name="plus" class="h-4 w-4" />
                    Catat Hasil Produksi
                </x-primary-button>
            </a>
        </div>

        <x-data-table
            :headers="['Produk', 'Rencana Terkait', 'Kuantitas Dihasilkan', 'Waktu', 'Catatan']"
            :empty="$records->isEmpty()"
            empty-title="Belum ada hasil produksi"
            empty-description="Catat hasil produksi setiap kali selesai memproduksi suatu menu."
        >
            <x-slot name="emptyAction">
                <a href="{{ route('production.records.create') }}">
                    <x-primary-button type="button">Catat Hasil Produksi</x-primary-button>
                </a>
            </x-slot>

            @foreach ($records as $record)
                <tr>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $record->product->name }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">
                        {{ $record->productionPlan ? $record->productionPlan->planned_date->format('d/m/Y') : '-' }}
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-ink">{{ number_format($record->quantity_produced, 2, ',', '.') }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $record->produced_at->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-3 text-subtle">{{ $record->notes ?: '-' }}</td>
                </tr>
            @endforeach

            <x-slot name="pagination">
                {{ $records->links() }}
            </x-slot>
        </x-data-table>
    </div>
</x-app-layout>
