<x-app-layout title="Pemakaian Bahan" description="Pemakaian bahan aktual — setiap catatan langsung mengurangi stok (append-only).">
    <div class="space-y-4">
        @if (session('status'))
            <div class="rounded-lg bg-success/10 px-4 py-3 text-sm font-medium text-success">{{ session('status') }}</div>
        @endif

        <div class="flex justify-end">
            <a href="{{ route('production.ingredient-usages.create') }}">
                <x-primary-button type="button">
                    <x-icon name="plus" class="h-4 w-4" />
                    Catat Pemakaian
                </x-primary-button>
            </a>
        </div>

        <x-data-table
            :headers="['Bahan', 'Kuantitas', 'Terkait Produksi', 'Waktu', 'Catatan']"
            :empty="$usages->isEmpty()"
            empty-title="Belum ada pemakaian bahan"
            empty-description="Catat pemakaian bahan aktual setelah produksi selesai."
        >
            <x-slot name="emptyAction">
                <a href="{{ route('production.ingredient-usages.create') }}">
                    <x-primary-button type="button">Catat Pemakaian</x-primary-button>
                </a>
            </x-slot>

            @foreach ($usages as $usage)
                <tr>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $usage->ingredient->name }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-ink">{{ number_format($usage->quantity, 3, ',', '.') }} {{ $usage->ingredient->unit->symbol ?? '' }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">
                        {{ $usage->productionRecord?->product?->name ?? '-' }}
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $usage->used_at->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-3 text-subtle">{{ $usage->notes ?: '-' }}</td>
                </tr>
            @endforeach

            <x-slot name="pagination">
                {{ $usages->links() }}
            </x-slot>
        </x-data-table>
    </div>
</x-app-layout>
