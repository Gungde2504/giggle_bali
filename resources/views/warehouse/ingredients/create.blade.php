<x-app-layout title="Tambah Bahan Baku" description="Stok awal hanya dipakai sekali saat bahan pertama kali didaftarkan.">
    <div class="mx-auto max-w-xl">
        <div class="rounded-2xl border border-line bg-surface p-6 shadow-card">
            <form method="POST" action="{{ route('warehouse.ingredients.store') }}" class="space-y-4">
                @csrf

                <div>
                    <x-input-label for="name" value="Nama Bahan" :required="true" />
                    <x-text-input id="name" name="name" type="text" class="mt-1" :value="old('name')" placeholder="Mis. Biji Kopi Arabika" required autofocus />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="category_id" value="Kategori" />
                    <x-select-input id="category_id" name="category_id" class="mt-1">
                        <option value="">Tanpa kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </x-select-input>
                    <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="unit_id" value="Satuan Dasar" :required="true" />
                    <x-select-input id="unit_id" name="unit_id" class="mt-1" required>
                        <option value="">Pilih satuan</option>
                        @foreach ($units as $unit)
                            <option value="{{ $unit->id }}" @selected(old('unit_id') == $unit->id)>{{ $unit->name }} ({{ $unit->symbol }})</option>
                        @endforeach
                    </x-select-input>
                    <x-input-error :messages="$errors->get('unit_id')" class="mt-2" />
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <x-input-label for="current_stock" value="Stok Awal" :required="true" />
                        <x-text-input id="current_stock" name="current_stock" type="number" step="0.001" min="0" class="mt-1" :value="old('current_stock')" required />
                        <x-input-error :messages="$errors->get('current_stock')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="minimum_stock" value="Batas Minimum" :required="true" />
                        <x-text-input id="minimum_stock" name="minimum_stock" type="number" step="0.001" min="0" class="mt-1" :value="old('minimum_stock')" required />
                        <x-input-error :messages="$errors->get('minimum_stock')" class="mt-2" />
                    </div>
                </div>

                <div>
                    <x-input-label for="expiry_date" value="Tanggal Kedaluwarsa" />
                    <x-text-input id="expiry_date" name="expiry_date" type="date" class="mt-1" :value="old('expiry_date')" />
                    <x-input-error :messages="$errors->get('expiry_date')" class="mt-2" />
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-line pt-4">
                    <a href="{{ route('warehouse.ingredients.index') }}">
                        <x-secondary-button type="button"><x-icon name="x-mark" class="h-4 w-4" />Batal</x-secondary-button>
                    </a>
                    <x-primary-button><x-icon name="clipboard-check" class="h-4 w-4" />Simpan</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
