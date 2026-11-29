<x-app-layout title="Catat Hasil Produksi" description="Pencatatan ini bersifat append-only dan jadi jejak audit (tidak bisa diubah).">
    <div class="mx-auto max-w-xl">
        <div class="rounded-2xl border border-line bg-surface p-6 shadow-card">
            <form method="POST" action="{{ route('production.records.store') }}" class="space-y-4">
                @csrf

                <div>
                    <x-input-label for="product_id" value="Produk" :required="true" />
                    <x-select-input id="product_id" name="product_id" class="mt-1" required>
                        <option value="">Pilih produk</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" @selected(old('product_id') == $product->id)>{{ $product->name }}</option>
                        @endforeach
                    </x-select-input>
                    <x-input-error :messages="$errors->get('product_id')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="production_plan_id" value="Rencana Terkait" />
                    <x-select-input id="production_plan_id" name="production_plan_id" class="mt-1">
                        <option value="">Tanpa rencana</option>
                        @foreach ($plans as $plan)
                            <option value="{{ $plan->id }}" @selected(old('production_plan_id') == $plan->id)>
                                {{ $plan->product->name }} — {{ $plan->planned_date->format('d/m/Y') }} ({{ number_format($plan->planned_quantity, 2, ',', '.') }})
                            </option>
                        @endforeach
                    </x-select-input>
                    <x-input-error :messages="$errors->get('production_plan_id')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="quantity_produced" value="Kuantitas Dihasilkan" :required="true" />
                    <x-text-input
                        id="quantity_produced"
                        name="quantity_produced"
                        type="number"
                        step="0.01"
                        min="0.01"
                        class="mt-1"
                        :value="old('quantity_produced')"
                        required
                    />
                    <x-input-error :messages="$errors->get('quantity_produced')" class="mt-2" />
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
                    <a href="{{ route('production.records.index') }}">
                        <x-secondary-button type="button"><x-icon name="x-mark" class="h-4 w-4" />Batal</x-secondary-button>
                    </a>
                    <x-primary-button><x-icon name="clipboard-check" class="h-4 w-4" />Simpan</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
