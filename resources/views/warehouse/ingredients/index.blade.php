<x-app-layout title="Bahan Baku" description="Data master bahan baku, satuan, dan batas minimum stok.">
    <div class="space-y-4">
        @if (session('status'))
            <div class="rounded-lg bg-success/10 px-4 py-3 text-sm font-medium text-success">{{ session('status') }}</div>
        @endif

        <div class="flex justify-end">
            <a href="{{ route('warehouse.ingredients.create') }}">
                <x-primary-button type="button">
                    <x-icon name="plus" class="h-4 w-4" />
                    Tambah Bahan
                </x-primary-button>
            </a>
        </div>

        <x-data-table
            :headers="['Nama', 'Kategori', 'Stok', 'Batas Minimum', 'Kedaluwarsa', 'Status', '']"
            :empty="$ingredients->isEmpty()"
            empty-title="Belum ada bahan baku"
            empty-description="Tambahkan bahan baku agar bisa dipakai di resep dan pembelian."
        >
            <x-slot name="emptyAction">
                <a href="{{ route('warehouse.ingredients.create') }}">
                    <x-primary-button type="button">Tambah Bahan</x-primary-button>
                </a>
            </x-slot>

            @foreach ($ingredients as $ingredient)
                @php $lowStock = $ingredient->current_stock <= $ingredient->minimum_stock; @endphp
                <tr>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $ingredient->name }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $ingredient->category->name ?? '-' }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-ink">
                        {{ number_format($ingredient->current_stock, 3, ',', '.') }} {{ $ingredient->unit->symbol ?? '' }}
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">
                        {{ number_format($ingredient->minimum_stock, 3, ',', '.') }} {{ $ingredient->unit->symbol ?? '' }}
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">
                        {{ $ingredient->expiry_date?->format('d/m/Y') ?? '-' }}
                    </td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <div class="flex flex-wrap gap-1.5">
                            <x-status-badge :status="$ingredient->is_active ? 'success' : 'neutral'" :label="$ingredient->is_active ? 'Aktif' : 'Nonaktif'" />
                            @if ($lowStock)
                                <x-status-badge status="warning" label="Stok Rendah" />
                            @endif
                        </div>
                    </td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <div class="flex items-center justify-end gap-2">
                            <a
                                href="{{ route('warehouse.ingredients.edit', $ingredient) }}"
                                class="focus-ring rounded-lg p-1.5 text-subtle hover:bg-page hover:text-ink"
                                aria-label="Edit {{ $ingredient->name }}"
                                title="Edit"
                            >
                                <x-icon name="pencil" class="h-4 w-4" />
                            </a>
                            <form method="POST" action="{{ route('warehouse.ingredients.toggle-active', $ingredient) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="focus-ring rounded-lg px-2 py-1 text-xs font-medium {{ $ingredient->is_active ? 'text-warning hover:bg-warning/10' : 'text-success hover:bg-success/10' }}">
                                    {{ $ingredient->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach

            <x-slot name="pagination">
                {{ $ingredients->links() }}
            </x-slot>
        </x-data-table>
    </div>
</x-app-layout>
