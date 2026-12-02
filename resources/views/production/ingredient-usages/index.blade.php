<x-app-layout title="Pemakaian Bahan" description="Pemakaian bahan aktual — setiap catatan langsung mengurangi stok (append-only).">
    <div class="space-y-4">
        @if (session('status'))
            <div class="rounded-lg bg-success/10 px-4 py-3 text-sm font-medium text-success">{{ session('status') }}</div>
        @endif

        <div class="flex flex-wrap items-center justify-end gap-2">
            <x-export-buttons excel-url="{{ route('production.ingredient-usages.export.excel') }}" />
            <x-primary-button type="button" x-data="" x-on:click="$dispatch('open-modal', 'create-usage')">
                <x-icon name="plus" class="h-4 w-4" />
                Catat Pemakaian
            </x-primary-button>
        </div>

        <x-data-table
            :headers="['Bahan', 'Kuantitas', 'Terkait Produksi', 'Waktu', 'Catatan']"
            :empty="$usages->isEmpty()"
            empty-title="Belum ada pemakaian bahan"
            empty-description="Catat pemakaian bahan aktual setelah produksi selesai."
        >
            <x-slot name="emptyAction">
                <x-primary-button type="button" x-data="" x-on:click="$dispatch('open-modal', 'create-usage')">Catat Pemakaian</x-primary-button>
            </x-slot>

            @foreach ($usages as $usage)
                <tr>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $usage->ingredient->name }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-ink">{{ number_format($usage->quantity, 3, ',', '.') }} {{ $usage->ingredient->unit->symbol ?? '' }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">
                        {{ $usage->productionRecord?->product?->name ?? '-' }}
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $usage->used_at->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-3 text-subtle">{{ $usage->notes ?: '-' }}</td>
                </tr>
            @endforeach

            <x-slot name="pagination">
                {{ $usages->links() }}
            </x-slot>
        </x-data-table>
    </div>

    <x-modal name="create-usage" max-width="md" :show="$errors->any()" focusable>
        <form method="POST" action="{{ route('production.ingredient-usages.store') }}">
            @csrf

            <div class="flex items-start gap-4 border-b border-line p-6">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-primary text-white shadow-glow-sm">
                    <x-icon name="arrows-right-left" class="h-5 w-5" />
                </span>
                <div class="min-w-0">
                    <h2 class="text-base font-semibold text-ink">Catat Pemakaian Bahan</h2>
                    <p class="mt-0.5 text-sm text-subtle">Stok langsung berkurang saat disimpan (bukan estimasi).</p>
                </div>
                <button type="button" x-on:click="$dispatch('close')" class="focus-ring ml-auto shrink-0 rounded-lg p-1.5 text-subtle hover:bg-page hover:text-ink" aria-label="Tutup">
                    <x-icon name="x-mark" class="h-5 w-5" />
                </button>
            </div>

            <div class="space-y-4 p-6">
                <div class="rounded-lg bg-warning/10 px-4 py-3 text-sm text-warning">
                    Ini adalah pemakaian <span class="font-medium">aktual</span>, berbeda dari estimasi kebutuhan bahan, dan tidak bisa diubah setelah disimpan.
                </div>

                <div>
                    <x-input-label for="ingredient_id" value="Bahan" :required="true" />
                    <div class="mt-1">
                        <x-select-dropdown
                            id="ingredient_id"
                            name="ingredient_id"
                            :options="$ingredients->map(fn ($i) => ['value' => $i->id, 'label' => $i->name.' ('.($i->unit->symbol ?? $i->unit->name).')'])->all()"
                            :selected="old('ingredient_id')"
                            placeholder="Pilih bahan"
                            :required="true"
                        />
                    </div>
                    <x-input-error :messages="$errors->get('ingredient_id')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="production_record_id" value="Terkait Hasil Produksi" />
                    <div class="mt-1">
                        <x-select-dropdown
                            id="production_record_id"
                            name="production_record_id"
                            :options="$productionRecords->map(fn ($record) => [
                                'value' => $record->id,
                                'label' => $record->product->name.' — '.$record->produced_at->format('d/m/Y H:i'),
                            ])->all()"
                            :selected="old('production_record_id')"
                            placeholder="Tidak terkait"
                        />
                    </div>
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
            </div>

            <div class="flex items-center justify-end gap-2 rounded-b-2xl border-t border-line bg-page px-6 py-4">
                <x-secondary-button type="button" x-on:click="$dispatch('close')"><x-icon name="x-mark" class="h-4 w-4" />Batal</x-secondary-button>
                <x-primary-button><x-icon name="clipboard-check" class="h-4 w-4" />Simpan</x-primary-button>
            </div>
        </form>
    </x-modal>
</x-app-layout>
