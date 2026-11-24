<x-app-layout title="Buat Resep" :description="$product->name">
    <div class="mx-auto max-w-2xl">
        <div class="rounded-2xl border border-line bg-surface p-6 shadow-card">
            @include('production.recipes._form', [
                'action' => route('production.recipes.store', $product),
                'method' => 'POST',
                'submitLabel' => 'Simpan Resep',
            ])
        </div>
    </div>
</x-app-layout>
