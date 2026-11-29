<x-app-layout title="Resep / BOM" description="Kelola resep (bill of materials) untuk setiap produk menu.">
    <div class="space-y-4">
        @if (session('status'))
            <div class="rounded-lg bg-success/10 px-4 py-3 text-sm font-medium text-success">{{ session('status') }}</div>
        @endif

        <x-data-table
            :headers="['Produk', 'Kategori', 'Jumlah Bahan', 'Status Resep', ['label' => 'Aksi', 'align' => 'center']]"
            :empty="$products->isEmpty()"
            empty-title="Belum ada produk menu"
            empty-description="Tambahkan menu di modul Menu terlebih dahulu sebelum membuat resep."
        >
            @foreach ($products as $product)
                @php $recipe = $product->recipes->first(); @endphp
                <tr>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $product->name }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $product->category->name }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $recipe ? $recipe->items->count().' bahan' : '-' }}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <x-status-badge :status="$recipe ? 'success' : 'neutral'" :label="$recipe ? 'Ada Resep' : 'Belum Ada Resep'" />
                    </td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <div class="flex items-center justify-center">
                            @if ($recipe)
                                <button
                                    type="button"
                                    x-data=""
                                    x-on:click="$dispatch('open-modal', 'recipe-modal-{{ $product->id }}')"
                                    class="focus-ring inline-flex items-center gap-1.5 rounded-lg bg-gradient-edit px-3 py-1.5 text-xs font-semibold text-white shadow-[0_4px_12px_-3px_rgba(37,99,235,0.45)] transition-all duration-150 hover:scale-105 active:scale-95"
                                >
                                    <x-icon name="beaker" class="h-3.5 w-3.5" />
                                    Ubah Resep
                                </button>
                            @else
                                <button
                                    type="button"
                                    x-data=""
                                    x-on:click="$dispatch('open-modal', 'recipe-modal-{{ $product->id }}')"
                                    class="focus-ring inline-flex items-center gap-1.5 rounded-lg bg-gradient-add px-3 py-1.5 text-xs font-semibold text-white shadow-[0_4px_12px_-3px_rgba(5,150,105,0.4)] transition-all duration-150 hover:scale-105 active:scale-95"
                                >
                                    <x-icon name="plus" class="h-3.5 w-3.5" />
                                    Buat Resep
                                </button>
                            @endif
                        </div>
                    </td>
                </tr>

                {{-- Modal resep per produk - satu modal per baris (create atau edit,
                     tidak pernah dua-duanya untuk produk yang sama). --}}
                <x-modal :name="'recipe-modal-' . $product->id" max-width="xl" :show="old('_product_id') == $product->id" focusable>
                    <div class="flex items-start gap-4 border-b border-line p-6">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $recipe ? 'bg-gradient-edit shadow-[0_4px_12px_-3px_rgba(37,99,235,0.45)]' : 'bg-gradient-add shadow-[0_4px_12px_-3px_rgba(5,150,105,0.4)]' }} text-white">
                            <x-icon name="beaker" class="h-5 w-5" />
                        </span>
                        <div class="min-w-0">
                            <h2 class="truncate text-base font-semibold text-ink">{{ $recipe ? 'Ubah Resep' : 'Buat Resep' }}</h2>
                            <p class="mt-0.5 truncate text-sm text-subtle">{{ $product->name }}</p>
                        </div>
                        <button type="button" x-on:click="$dispatch('close')" class="focus-ring ml-auto shrink-0 rounded-lg p-1.5 text-subtle hover:bg-page hover:text-ink" aria-label="Tutup">
                            <x-icon name="x-mark" class="h-5 w-5" />
                        </button>
                    </div>

                    <div class="max-h-[70vh] overflow-y-auto p-6">
                        @if ($recipe)
                            <div class="mb-4 rounded-lg bg-brand/10 px-4 py-3 text-sm text-brand">
                                Menyimpan perubahan akan membuat <span class="font-medium">versi resep baru</span> dan menonaktifkan versi sebelumnya — riwayat resep lama tetap tersimpan.
                            </div>

                            @php
                                $initialItems = $recipe->items->map(fn ($item) => [
                                    'ingredient_id' => (string) $item->ingredient_id,
                                    'unit_id' => (string) $item->unit_id,
                                    'quantity' => (string) $item->quantity,
                                ])->values()->all();
                            @endphp

                            @include('production.recipes._form', [
                                'product' => $product,
                                'ingredients' => $ingredients,
                                'action' => route('production.recipes.update', $product),
                                'method' => 'PUT',
                                'submitLabel' => 'Simpan Perubahan',
                                'initialItems' => $initialItems,
                                'inModal' => true,
                            ])
                        @else
                            @include('production.recipes._form', [
                                'product' => $product,
                                'ingredients' => $ingredients,
                                'action' => route('production.recipes.store', $product),
                                'method' => 'POST',
                                'submitLabel' => 'Simpan Resep',
                                'inModal' => true,
                            ])
                        @endif
                    </div>
                </x-modal>
            @endforeach

            <x-slot name="pagination">
                {{ $products->links() }}
            </x-slot>
        </x-data-table>
    </div>
</x-app-layout>
