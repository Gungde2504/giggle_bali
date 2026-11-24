<x-app-layout title="Ubah Resep" :description="$product->name">
    <div class="mx-auto max-w-2xl space-y-4">
        <div class="rounded-lg bg-brand/10 px-4 py-3 text-sm text-brand">
            Menyimpan perubahan akan membuat <span class="font-medium">versi resep baru</span> dan menonaktifkan versi sebelumnya — riwayat resep lama tetap tersimpan.
        </div>

        <div class="rounded-2xl border border-line bg-surface p-6 shadow-card">
            @php
                $initialItems = $recipe->items->map(fn ($item) => [
                    'ingredient_id' => (string) $item->ingredient_id,
                    'unit_id' => (string) $item->unit_id,
                    'quantity' => (string) $item->quantity,
                ])->values()->all();
            @endphp

            @include('production.recipes._form', [
                'action' => route('production.recipes.update', $product),
                'method' => 'PUT',
                'submitLabel' => 'Simpan Perubahan',
                'initialItems' => $initialItems,
            ])
        </div>
    </div>
</x-app-layout>
