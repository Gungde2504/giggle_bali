<x-app-layout title="Waste" description="Catatan waste bahan baku atau produk jadi (append-only).">
    <div class="space-y-4">
        @if (session('status'))
            <div class="rounded-lg bg-success/10 px-4 py-3 text-sm font-medium text-success">{{ session('status') }}</div>
        @endif

        <div class="flex justify-end">
            <a href="{{ route('production.waste.create') }}">
                <x-primary-button type="button">
                    <x-icon name="plus" class="h-4 w-4" />
                    Catat Waste
                </x-primary-button>
            </a>
        </div>

        <x-data-table
            :headers="['Jenis', 'Nama', 'Kuantitas', 'Alasan', 'Waktu']"
            :empty="$wasteRecords->isEmpty()"
            empty-title="Belum ada catatan waste"
            empty-description="Catat waste bahan baku atau produk jadi agar bisa dipantau pada laporan."
        >
            <x-slot name="emptyAction">
                <a href="{{ route('production.waste.create') }}">
                    <x-primary-button type="button">Catat Waste</x-primary-button>
                </a>
            </x-slot>

            @foreach ($wasteRecords as $waste)
                <tr>
                    <td class="whitespace-nowrap px-4 py-3">
                        <x-status-badge :status="$waste->ingredient_id ? 'warning' : 'neutral'" :label="$waste->ingredient_id ? 'Bahan Baku' : 'Produk Jadi'" />
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">
                        {{ $waste->ingredient->name ?? $waste->product->name ?? '-' }}
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-ink">
                        {{ number_format($waste->quantity, 3, ',', '.') }} {{ $waste->ingredient->unit->symbol ?? '' }}
                    </td>
                    <td class="px-4 py-3 text-subtle">{{ $waste->reason }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $waste->wasted_at->format('d/m/Y H:i') }}</td>
                </tr>
            @endforeach

            <x-slot name="pagination">
                {{ $wasteRecords->links() }}
            </x-slot>
        </x-data-table>
    </div>
</x-app-layout>
