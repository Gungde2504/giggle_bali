<x-app-layout title="Ubah Pemasok" :description="$supplier->name">
    <div class="mx-auto max-w-xl">
        <div class="rounded-2xl border border-line bg-surface p-6 shadow-card">
            @include('warehouse.suppliers._form', [
                'action' => route('warehouse.suppliers.update', $supplier),
                'method' => 'PUT',
                'submitLabel' => 'Simpan Perubahan',
            ])
        </div>
    </div>
</x-app-layout>
