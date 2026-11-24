<x-app-layout title="Pemasok" description="Data pemasok bahan baku untuk keperluan pembelian.">
    <div class="space-y-4">
        @if (session('status'))
            <div class="rounded-lg bg-success/10 px-4 py-3 text-sm font-medium text-success">{{ session('status') }}</div>
        @endif

        @if (session('error'))
            <div class="rounded-lg bg-danger/10 px-4 py-3 text-sm font-medium text-danger">{{ session('error') }}</div>
        @endif

        <div class="flex justify-end">
            <a href="{{ route('warehouse.suppliers.create') }}">
                <x-primary-button type="button">
                    <x-icon name="plus" class="h-4 w-4" />
                    Tambah Pemasok
                </x-primary-button>
            </a>
        </div>

        <x-data-table
            :headers="['Nama', 'Kontak', 'Telepon', 'Email', '']"
            :empty="$suppliers->isEmpty()"
            empty-title="Belum ada pemasok"
            empty-description="Tambahkan pemasok agar bisa membuat pesanan pembelian."
        >
            <x-slot name="emptyAction">
                <a href="{{ route('warehouse.suppliers.create') }}">
                    <x-primary-button type="button">Tambah Pemasok</x-primary-button>
                </a>
            </x-slot>

            @foreach ($suppliers as $supplier)
                <tr>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $supplier->name }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $supplier->contact_person ?: '-' }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $supplier->phone ?: '-' }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $supplier->email ?: '-' }}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <div class="flex items-center justify-end gap-1">
                            <a
                                href="{{ route('warehouse.suppliers.edit', $supplier) }}"
                                class="focus-ring rounded-lg p-1.5 text-subtle hover:bg-page hover:text-ink"
                                aria-label="Edit {{ $supplier->name }}"
                                title="Edit"
                            >
                                <x-icon name="pencil" class="h-4 w-4" />
                            </a>
                            <form method="POST" action="{{ route('warehouse.suppliers.destroy', $supplier) }}" onsubmit="return confirm('Hapus pemasok {{ $supplier->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="focus-ring rounded-lg p-1.5 text-danger hover:bg-danger/10" aria-label="Hapus {{ $supplier->name }}" title="Hapus">
                                    <x-icon name="trash" class="h-4 w-4" />
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach

            <x-slot name="pagination">
                {{ $suppliers->links() }}
            </x-slot>
        </x-data-table>
    </div>
</x-app-layout>
