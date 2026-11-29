<x-app-layout title="Catat Pemakaian Bahan" description="Mencatat pemakaian aktual, bukan estimasi — stok langsung berkurang saat disimpan.">
    <div class="mx-auto max-w-xl space-y-4">
        <div class="rounded-lg bg-warning/10 px-4 py-3 text-sm text-warning">
            Ini adalah pemakaian <span class="font-medium">aktual</span>, berbeda dari estimasi kebutuhan bahan. Stok bahan akan langsung dikurangi begitu disimpan dan catatan ini tidak bisa diubah.
        </div>

        <div class="rounded-2xl border border-line bg-surface p-6 shadow-card">
            <form method="POST" action="{{ route('production.ingredient-usages.store') }}" class="space-y-4">
                @csrf

                <div>
                    <x-input-label for="ingredient_id" value="Bahan" :required="true" />
                    <x-select-input id="ingredient_id" name="ingredient_id" class="mt-1" required>
                        <option value="">Pilih bahan</option>
                        @foreach ($ingredients as $ingredient)
                            <option value="{{ $ingredient->id }}" @selected(old('ingredient_id') == $ingredient->id)>
                                {{ $ingredient->name }} ({{ $ingredient->unit->symbol ?? $ingredient->unit->name }})
                            </option>
                        @endforeach
                    </x-select-input>
                    <x-input-error :messages="$errors->get('ingredient_id')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="production_record_id" value="Terkait Hasil Produksi" />
                    <x-select-input id="production_record_id" name="production_record_id" class="mt-1">
                        <option value="">Tidak terkait</option>
                        @foreach ($productionRecords as $record)
                            <option value="{{ $record->id }}" @selected(old('production_record_id') == $record->id)>
                                {{ $record->product->name }} — {{ $record->produced_at->format('d/m/Y H:i') }}
                            </option>
                        @endforeach
                    </x-select-input>
                    <x-input-error :messages="$errors->get('production_record_id')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="quantity" value="Kuantitas Terpakai" :required="true" />
                    <x-text-input
                        id="quantity"
                        name="quantity"
                        type="number"
                        step="0.001"
                        min="0.001"
                        class="mt-1"
                        :value="old('quantity')"
                        required
                    />
                    <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="notes" value="Catatan" />
                    <textarea
                        id="notes"
                        name="notes"
                        rows="3"
                        class="focus-ring mt-1 block w-full rounded-lg border border-line bg-surface px-3 py-2 text-sm text-ink placeholder:text-subtle focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand"
                        placeholder="Opsional"
                    >{{ old('notes') }}</textarea>
                    <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-line pt-4">
                    <a href="{{ route('production.ingredient-usages.index') }}">
                        <x-secondary-button type="button"><x-icon name="x-mark" class="h-4 w-4" />Batal</x-secondary-button>
                    </a>
                    <x-primary-button><x-icon name="clipboard-check" class="h-4 w-4" />Simpan</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
