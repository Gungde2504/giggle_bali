<x-app-layout title="Edit Menu" :description="$product->name">
    <div class="mx-auto max-w-xl">
        <div class="rounded-2xl border border-line bg-surface p-6 shadow-card">
            <div class="mb-4 flex items-center justify-between border-b border-line pb-4">
                <p class="text-sm text-subtle">Status saat ini</p>
                <x-status-badge :status="$product->is_active ? 'success' : 'neutral'" :label="$product->is_active ? 'Aktif' : 'Nonaktif'" />
            </div>

            <form method="POST" action="{{ route('owner.menu.update', $product) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <x-input-label for="name" value="Nama Menu" :required="true" />
                    <x-text-input id="name" name="name" type="text" class="mt-1" :value="old('name', $product->name)" required autofocus />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="category_id" value="Kategori" :required="true" />
                    <x-select-input id="category_id" name="category_id" class="mt-1" required>
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </x-select-input>
                    <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="price" value="Harga" :required="true" />
                    <div class="relative mt-1">
                        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm text-subtle">Rp</span>
                        <x-text-input id="price" name="price" type="number" min="0" step="100" class="pl-9" :value="old('price', $product->price)" required />
                    </div>
                    <x-input-error :messages="$errors->get('price')" class="mt-2" />
                </div>

                <div>
                    <label for="is_semi_finished" class="flex items-start gap-2.5 rounded-lg border border-line bg-page px-3 py-2.5">
                        <input id="is_semi_finished" type="checkbox" name="is_semi_finished" value="1" class="mt-0.5 rounded border-line text-brand focus:ring-brand" @checked(old('is_semi_finished', $product->is_semi_finished))>
                        <span>
                            <span class="block text-sm font-medium text-ink">Bahan Setengah Jadi (Batch Internal)</span>
                            <span class="block text-xs text-subtle">Tidak dijual ke pelanggan dan tidak muncul di simulasi transaksi - hanya dipakai internal oleh Staff Produksi (mis. sirup, cold brew, gelato base).</span>
                        </span>
                    </label>
                    <x-input-error :messages="$errors->get('is_semi_finished')" class="mt-2" />
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-line pt-4">
                    <a href="{{ route('owner.menu.index') }}">
                        <x-secondary-button type="button"><x-icon name="x-mark" class="h-4 w-4" />Batal</x-secondary-button>
                    </a>
                    <x-primary-button><x-icon name="clipboard-check" class="h-4 w-4" />Simpan Perubahan</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
