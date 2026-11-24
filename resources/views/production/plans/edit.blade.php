<x-app-layout title="Ubah Rencana Produksi" :description="$plan->product->name">
    <div class="mx-auto max-w-xl">
        <div class="rounded-2xl border border-line bg-surface p-6 shadow-card">
            @include('production.plans._form', [
                'action' => route('production.plans.update', $plan),
                'method' => 'PUT',
                'submitLabel' => 'Simpan Perubahan',
            ])
        </div>
    </div>
</x-app-layout>
