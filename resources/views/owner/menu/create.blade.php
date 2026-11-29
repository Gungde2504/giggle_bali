<x-app-layout title="Tambah Menu" description="Buat produk baru untuk dijual.">
    <div class="mx-auto max-w-xl">
        <div class="rounded-2xl border border-line bg-surface p-6 shadow-card">
            <form method="POST" action="{{ route('owner.menu.store') }}" class="space-y-4">
                @csrf

                <div>
                    <x-input-label for="name" value="Nama Menu" :required="true" />
                    <x-text-input id="name" name="name" type="text" class="mt-1" :value="old('name')" placeholder="Mis. Es Kopi Susu" required autofocus />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="category_id" value="Kategori" :required="true" />
                    <x-select-input id="category_id" name="category_id" class="mt-1" required>
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </x-select-input>
                    <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="price" value="Harga" :required="true" />
                    <div class="relative mt-1">
                        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm text-subtle">Rp</span>
                        <x-text-input id="price" name="price" type="number" min="0" step="100" class="pl-9" :value="old('price')" placeholder="0" required />
                    </div>
                    <x-input-error :messages="$errors->get('price')" class="mt-2" />
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-line pt-4">
                    <a href="{{ route('owner.menu.index') }}">
                        <x-secondary-button type="button"><x-icon name="x-mark" class="h-4 w-4" />Batal</x-secondary-button>
                    </a>
                    <x-primary-button><x-icon name="clipboard-check" class="h-4 w-4" />Simpan</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
