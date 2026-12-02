<x-app-layout title="Pemasok" description="Data pemasok bahan baku untuk keperluan pembelian.">
    <div class="space-y-4">
        @if (session('status'))
            <div class="rounded-lg bg-success/10 px-4 py-3 text-sm font-medium text-success">{{ session('status') }}</div>
        @endif

        @if (session('error'))
            <div class="rounded-lg bg-danger/10 px-4 py-3 text-sm font-medium text-danger">{{ session('error') }}</div>
        @endif

        <div class="flex flex-wrap items-center justify-end gap-2">
            <x-export-buttons excel-url="{{ route('warehouse.suppliers.export.excel') }}" />
            <x-primary-button type="button" x-data="" x-on:click="$dispatch('open-modal', 'create-supplier')">
                <x-icon name="plus" class="h-4 w-4" />
                Tambah Pemasok
            </x-primary-button>
        </div>

        <x-data-table
            :headers="['Nama', 'Kontak', 'Telepon', 'Email', ['label' => 'Aksi', 'align' => 'center']]"
            :empty="$suppliers->isEmpty()"
            empty-title="Belum ada pemasok"
            empty-description="Tambahkan pemasok agar bisa membuat pesanan pembelian."
        >
            <x-slot name="emptyAction">
                <x-primary-button type="button" x-data="" x-on:click="$dispatch('open-modal', 'create-supplier')">Tambah Pemasok</x-primary-button>
            </x-slot>

            @foreach ($suppliers as $supplier)
                <tr>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $supplier->name }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $supplier->contact_person ?: '-' }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $supplier->phone ?: '-' }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $supplier->email ?: '-' }}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <div class="flex items-center justify-center gap-2">
                            <button
                                type="button"
                                x-data=""
                                x-on:click="$dispatch('open-modal', 'edit-supplier-{{ $supplier->id }}')"
                                class="focus-ring flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-edit text-white shadow-[0_4px_12px_-3px_rgba(37,99,235,0.45)] transition-all duration-150 hover:scale-105 active:scale-95"
                                aria-label="Edit {{ $supplier->name }}"
                                title="Edit"
                            >
                                <x-icon name="pencil" class="h-4 w-4" />
                            </button>
                            <form method="POST" action="{{ route('warehouse.suppliers.destroy', $supplier) }}" onsubmit="return confirm('Hapus pemasok {{ $supplier->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="focus-ring flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-danger text-white shadow-[0_4px_12px_-3px_rgba(220,38,38,0.4)] transition-all duration-150 hover:scale-105 active:scale-95"
                                    aria-label="Hapus {{ $supplier->name }}"
                                    title="Hapus"
                                >
                                    <x-icon name="trash" class="h-4 w-4" />
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>

                <x-modal :name="'edit-supplier-' . $supplier->id" max-width="md" :show="old('_form') === 'edit-supplier' && (int) old('_edit_supplier_id') === $supplier->id" focusable>
                    <div class="flex items-start gap-4 border-b border-line p-6">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-edit text-white shadow-[0_4px_12px_-3px_rgba(37,99,235,0.45)]">
                            <x-icon name="pencil" class="h-5 w-5" />
                        </span>
                        <div class="min-w-0">
                            <h2 class="truncate text-base font-semibold text-ink">Ubah Pemasok</h2>
                            <p class="mt-0.5 truncate text-sm text-subtle">{{ $supplier->name }}</p>
                        </div>
                        <button type="button" x-on:click="$dispatch('close')" class="focus-ring ml-auto shrink-0 rounded-lg p-1.5 text-subtle hover:bg-page hover:text-ink" aria-label="Tutup">
                            <x-icon name="x-mark" class="h-5 w-5" />
                        </button>
                    </div>
                    <div class="p-6">
                        @include('warehouse.suppliers._form', [
                            'supplier' => $supplier,
                            'action' => route('warehouse.suppliers.update', $supplier),
                            'method' => 'PUT',
                            'submitLabel' => 'Simpan Perubahan',
                            'inModal' => true,
                        ])
                    </div>
                </x-modal>
            @endforeach

            <x-slot name="pagination">
                {{ $suppliers->links() }}
            </x-slot>
        </x-data-table>
    </div>

    <x-modal name="create-supplier" max-width="md" :show="old('_form') === 'create-supplier'" focusable>
        <div class="flex items-start gap-4 border-b border-line p-6">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-primary text-white shadow-glow-sm">
                <x-icon name="truck" class="h-5 w-5" />
            </span>
            <div class="min-w-0">
                <h2 class="text-base font-semibold text-ink">Tambah Pemasok</h2>
                <p class="mt-0.5 text-sm text-subtle">Data pemasok bahan baku untuk keperluan pembelian.</p>
            </div>
            <button type="button" x-on:click="$dispatch('close')" class="focus-ring ml-auto shrink-0 rounded-lg p-1.5 text-subtle hover:bg-page hover:text-ink" aria-label="Tutup">
                <x-icon name="x-mark" class="h-5 w-5" />
            </button>
        </div>
        <div class="p-6">
            @include('warehouse.suppliers._form', [
                'supplier' => null,
                'action' => route('warehouse.suppliers.store'),
                'method' => 'POST',
                'submitLabel' => 'Simpan',
                'inModal' => true,
            ])
        </div>
    </x-modal>
</x-app-layout>
