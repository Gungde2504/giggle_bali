<x-app-layout title="Ubah Bahan Baku" :description="$ingredient->name">
    <div class="mx-auto max-w-xl space-y-4">
        <div class="rounded-lg bg-brand/10 px-4 py-3 text-sm text-brand">
            Stok saat ini: <span class="font-semibold">{{ number_format($ingredient->current_stock, 3, ',', '.') }} {{ $ingredient->unit->symbol ?? '' }}</span>
            — saldo stok hanya bisa berubah lewat pembelian, pemakaian, atau stock opname, bukan dari form ini.
        </div>

        <div class="rounded-2xl border border-line bg-surface p-6 shadow-card">
            <form method="POST" action="{{ route('warehouse.ingredients.update', $ingredient) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <x-input-label for="name" value="Nama Bahan" :required="true" />
                    <x-text-input id="name" name="name" type="text" class="mt-1" :value="old('name', $ingredient->name)" required autofocus />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="category_id" value="Kategori" />
                    <x-select-input id="category_id" name="category_id" class="mt-1">
                        <option value="">Tanpa kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $ingredient->category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </x-select-input>
                    <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="unit_id" value="Satuan Dasar" :required="true" />
                    <x-select-input id="unit_id" name="unit_id" class="mt-1" required>
                        <option value="">Pilih satuan</option>
                        @foreach ($units as $unit)
                            <option value="{{ $unit->id }}" @selected(old('unit_id', $ingredient->unit_id) == $unit->id)>{{ $unit->name }} ({{ $unit->symbol }})</option>
                        @endforeach
                    </x-select-input>
                    <x-input-error :messages="$errors->get('unit_id')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="minimum_stock" value="Batas Minimum" :required="true" />
                    <x-text-input id="minimum_stock" name="minimum_stock" type="number" step="0.001" min="0" class="mt-1" :value="old('minimum_stock', $ingredient->minimum_stock)" required />
                    <x-input-error :messages="$errors->get('minimum_stock')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="expiry_date" value="Tanggal Kedaluwarsa" />
                    <x-text-input id="expiry_date" name="expiry_date" type="date" class="mt-1" :value="old('expiry_date', $ingredient->expiry_date?->format('Y-m-d'))" />
                    <x-input-error :messages="$errors->get('expiry_date')" class="mt-2" />
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-line pt-4">
                    <a href="{{ route('warehouse.ingredients.index') }}">
                        <x-secondary-button type="button"><x-icon name="x-mark" class="h-4 w-4" />Batal</x-secondary-button>
                    </a>
                    <x-primary-button><x-icon name="clipboard-check" class="h-4 w-4" />Simpan Perubahan</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
