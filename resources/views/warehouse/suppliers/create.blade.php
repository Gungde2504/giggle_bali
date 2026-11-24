<x-app-layout title="Tambah Pemasok" description="Data pemasok untuk keperluan pembelian bahan baku.">
    <div class="mx-auto max-w-xl">
        <div class="rounded-2xl border border-line bg-surface p-6 shadow-card">
            @include('warehouse.suppliers._form', [
                'action' => route('warehouse.suppliers.store'),
                'method' => 'POST',
                'submitLabel' => 'Simpan',
            ])
        </div>
    </div>
</x-app-layout>
