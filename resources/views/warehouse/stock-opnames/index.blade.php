<x-app-layout title="Stock Opname" description="Penyesuaian stok hasil penghitungan fisik (tersimpan langsung tanpa approval).">
    <div class="space-y-4">
        @if (session('status'))
            <div class="rounded-lg bg-success/10 px-4 py-3 text-sm font-medium text-success">{{ session('status') }}</div>
        @endif

        <div class="flex justify-end">
            <a href="{{ route('warehouse.stock-opnames.create') }}">
                <x-primary-button type="button">
                    <x-icon name="plus" class="h-4 w-4" />
                    Catat Stock Opname
                </x-primary-button>
            </a>
        </div>

        <x-data-table
            :headers="['Tanggal', 'Dilakukan Oleh', 'Jumlah Item', 'Item Selisih', 'Catatan']"
            :empty="$opnames->isEmpty()"
            empty-title="Belum ada stock opname"
            empty-description="Lakukan stock opname berkala untuk menyamakan stok sistem dengan fisik."
        >
            <x-slot name="emptyAction">
                <a href="{{ route('warehouse.stock-opnames.create') }}">
                    <x-primary-button type="button">Catat Stock Opname</x-primary-button>
                </a>
            </x-slot>

            @foreach ($opnames as $opname)
                @php $differingCount = $opname->items->filter(fn ($item) => (float) $item->difference !== 0.0)->count(); @endphp
                <tr>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $opname->opname_date->format('d/m/Y') }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $opname->performer->name ?? '-' }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $opname->items->count() }} item</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        @if ($differingCount > 0)
                            <x-status-badge status="warning" :label="$differingCount.' item berbeda'" />
                        @else
                            <x-status-badge status="success" label="Sesuai semua" />
                        @endif
                    </td>
                    <td class="px-4 py-3 text-subtle">{{ $opname->notes ?: '-' }}</td>
                </tr>
            @endforeach

            <x-slot name="pagination">
                {{ $opnames->links() }}
            </x-slot>
        </x-data-table>
    </div>
</x-app-layout>
