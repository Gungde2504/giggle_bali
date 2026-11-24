<x-app-layout title="Buat Rencana Produksi" description="Tentukan produk, kuantitas, dan tanggal rencana produksi.">
    <div class="mx-auto max-w-xl">
        <div class="rounded-2xl border border-line bg-surface p-6 shadow-card">
            @include('production.plans._form', [
                'action' => route('production.plans.store'),
                'method' => 'POST',
                'submitLabel' => 'Simpan Rencana',
            ])
        </div>
    </div>
</x-app-layout>
