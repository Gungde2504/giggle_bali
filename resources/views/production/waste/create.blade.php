<x-app-layout title="Catat Waste" description="Catat waste bahan baku atau produk jadi — pilih salah satu.">
    <div class="mx-auto max-w-xl">
        <div
            x-data="{ wasteType: '{{ old('product_id') ? 'product' : 'ingredient' }}' }"
            class="rounded-2xl border border-line bg-surface p-6 shadow-card"
        >
            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-danger/10 px-4 py-3 text-sm text-danger">
                    <ul class="list-inside list-disc space-y-0.5">
                        @foreach ($errors->all() as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('production.waste.store') }}" class="space-y-4">
                @csrf

                <div>
                    <x-input-label value="Jenis Waste" :required="true" />
                    <div class="mt-1 flex gap-4">
                        <label class="focus-ring inline-flex items-center gap-2 rounded">
                            <input type="radio" name="waste_type" value="ingredient" x-model="wasteType" class="border-line text-brand focus:ring-brand">
                            <span class="text-sm text-ink">Bahan Baku</span>
                        </label>
                        <label class="focus-ring inline-flex items-center gap-2 rounded">
                            <input type="radio" name="waste_type" value="product" x-model="wasteType" class="border-line text-brand focus:ring-brand">
                            <span class="text-sm text-ink">Produk Jadi</span>
                        </label>
                    </div>
                </div>

                <div x-show="wasteType === 'ingredient'">
                    <x-input-label for="ingredient_id" value="Bahan Baku" />
                    <x-select-input id="ingredient_id" name="ingredient_id" class="mt-1" x-bind:disabled="wasteType !== 'ingredient'">
                        <option value="">Pilih bahan</option>
                        @foreach ($ingredients as $ingredient)
                            <option value="{{ $ingredient->id }}" @selected(old('ingredient_id') == $ingredient->id)>
                                {{ $ingredient->name }} ({{ $ingredient->unit->symbol ?? $ingredient->unit->name }})
                            </option>
                        @endforeach
                    </x-select-input>
                </div>

                <div x-show="wasteType === 'product'">
                    <x-input-label for="product_id" value="Produk Jadi" />
                    <x-select-input id="product_id" name="product_id" class="mt-1" x-bind:disabled="wasteType !== 'product'">
                        <option value="">Pilih produk</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" @selected(old('product_id') == $product->id)>{{ $product->name }}</option>
                        @endforeach
                    </x-select-input>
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
                </div>

                <div>
                    <x-input-label for="quantity" value="Kuantitas" :required="true" />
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
                </div>

                <div>
                    <x-input-label for="reason" value="Alasan" :required="true" />
                    <x-text-input id="reason" name="reason" type="text" class="mt-1" :value="old('reason')" placeholder="Mis. Kedaluwarsa, rusak, gagal produksi" required />
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-line pt-4">
                    <a href="{{ route('production.waste.index') }}">
                        <x-secondary-button type="button"><x-icon name="x-mark" class="h-4 w-4" />Batal</x-secondary-button>
                    </a>
                    <x-primary-button><x-icon name="clipboard-check" class="h-4 w-4" />Simpan</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
