<x-app-layout title="Kartu Stok" description="Pilih bahan untuk melihat riwayat pergerakan stoknya.">
    <x-data-table
        :headers="['Nama', 'Kategori', 'Stok Saat Ini', '']"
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
                <td class="whitespace-nowrap px-4 py-3 text-right">
                    <a href="{{ route('warehouse.stock-cards.show', $ingredient) }}" class="focus-ring rounded text-sm font-medium text-brand hover:text-brand/80">
                        Lihat Kartu
                    </a>
                </td>
            </tr>
        @endforeach

        <x-slot name="pagination">
            {{ $ingredients->links() }}
        </x-slot>
    </x-data-table>
</x-app-layout>
