<x-app-layout title="Kartu Stok" description="Pilih bahan untuk melihat riwayat pergerakan stoknya.">
    <x-data-table
        :headers="['Nama', 'Kategori', 'Stok Saat Ini', ['label' => 'Aksi', 'align' => 'center']]"
        :empty="$ingredients->isEmpty()"
        empty-title="Belum ada bahan baku aktif"
    >
        @foreach ($ingredients as $ingredient)
            <tr>
                <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $ingredient->name }}</td>
                <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $ingredient->category->name ?? '-' }}</td>
                <td class="whitespace-nowrap px-4 py-3 text-ink">
                    {{ number_format($ingredient->current_stock, 3, ',', '.') }} {{ $ingredient->unit->symbol ?? '' }}
                </td>
                <td class="whitespace-nowrap px-4 py-3">
                    <div class="flex items-center justify-center">
                        <a
                            href="{{ route('warehouse.stock-cards.show', $ingredient) }}"
                            class="focus-ring inline-flex items-center gap-1.5 rounded-lg bg-gradient-primary px-3 py-1.5 text-xs font-semibold text-white shadow-glow-sm transition-all duration-150 hover:scale-105 hover:shadow-glow-md active:scale-95"
                        >
                            <x-icon name="identification" class="h-3.5 w-3.5" />
                            Lihat Kartu
                        </a>
                    </div>
                </td>
            </tr>
        @endforeach

        <x-slot name="pagination">
            {{ $ingredients->links() }}
        </x-slot>
    </x-data-table>
</x-app-layout>
