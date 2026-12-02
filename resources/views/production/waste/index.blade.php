<x-app-layout title="Waste" description="Catatan waste bahan baku atau produk jadi (append-only).">
    <div class="space-y-4">
        @if (session('status'))
            <div class="rounded-lg bg-success/10 px-4 py-3 text-sm font-medium text-success">{{ session('status') }}</div>
        @endif

        <div class="flex flex-wrap items-center justify-end gap-2">
            <x-export-buttons excel-url="{{ route('production.waste.export.excel') }}" />
            <x-primary-button type="button" x-data="" x-on:click="$dispatch('open-modal', 'create-waste')">
                <x-icon name="plus" class="h-4 w-4" />
                Catat Waste
            </x-primary-button>
        </div>

        <x-data-table
            :headers="['Jenis', 'Nama', 'Kuantitas', 'Alasan', 'Waktu']"
            :empty="$wasteRecords->isEmpty()"
            empty-title="Belum ada catatan waste"
            empty-description="Catat waste bahan baku atau produk jadi agar bisa dipantau pada laporan."
        >
            <x-slot name="emptyAction">
                <x-primary-button type="button" x-data="" x-on:click="$dispatch('open-modal', 'create-waste')">Catat Waste</x-primary-button>
            </x-slot>

            @foreach ($wasteRecords as $waste)
                <tr>
                    <td class="whitespace-nowrap px-4 py-3">
                        <x-status-badge :status="$waste->ingredient_id ? 'warning' : 'neutral'" :label="$waste->ingredient_id ? 'Bahan Baku' : 'Produk Jadi'" />
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">
                        {{ $waste->ingredient->name ?? $waste->product->name ?? '-' }}
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-ink">
                        {{ number_format($waste->quantity, 3, ',', '.') }} {{ $waste->ingredient->unit->symbol ?? '' }}
                    </td>
                    <td class="px-4 py-3 text-subtle">{{ $waste->reason }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $waste->wasted_at->format('d/m/Y H:i') }}</td>
                </tr>
            @endforeach

            <x-slot name="pagination">
                {{ $wasteRecords->links() }}
            </x-slot>
        </x-data-table>
    </div>

    <x-modal name="create-waste" max-width="md" :show="$errors->any()" focusable>
        <div
            x-data="{ wasteType: '{{ old('product_id') ? 'product' : 'ingredient' }}' }"
        >
            <form method="POST" action="{{ route('production.waste.store') }}">
                @csrf

                <div class="flex items-start gap-4 border-b border-line p-6">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-danger text-white shadow-[0_3px_10px_-2px_rgba(220,38,38,0.5)]">
                        <x-icon name="trash" class="h-5 w-5" />
                    </span>
                    <div class="min-w-0">
                        <h2 class="text-base font-semibold text-ink">Catat Waste</h2>
                        <p class="mt-0.5 text-sm text-subtle">Catat waste bahan baku atau produk jadi — pilih salah satu.</p>
                    </div>
                    <button type="button" x-on:click="$dispatch('close')" class="focus-ring ml-auto shrink-0 rounded-lg p-1.5 text-subtle hover:bg-page hover:text-ink" aria-label="Tutup">
                        <x-icon name="x-mark" class="h-5 w-5" />
                    </button>
                </div>

                <div class="space-y-4 p-6">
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
                        <div class="mt-1">
                            <x-select-dropdown
                                id="ingredient_id"
                                name="ingredient_id"
                                :options="$ingredients->map(fn ($i) => ['value' => $i->id, 'label' => $i->name.' ('.($i->unit->symbol ?? $i->unit->name).')'])->all()"
                                :selected="old('ingredient_id')"
                                placeholder="Pilih bahan"
                                disabled-when="wasteType !== 'ingredient'"
                            />
                        </div>
                    </div>

                    <div x-show="wasteType === 'product'">
                        <x-input-label for="product_id" value="Produk Jadi" />
                        <div class="mt-1">
                            <x-select-dropdown
                                id="product_id"
                                name="product_id"
                                :options="$products->map(fn ($p) => ['value' => $p->id, 'label' => $p->name])->all()"
                                :selected="old('product_id')"
                                placeholder="Pilih produk"
                                disabled-when="wasteType !== 'product'"
                            />
                        </div>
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
                </div>

                <div class="flex items-center justify-end gap-2 rounded-b-2xl border-t border-line bg-page px-6 py-4">
                    <x-secondary-button type="button" x-on:click="$dispatch('close')"><x-icon name="x-mark" class="h-4 w-4" />Batal</x-secondary-button>
                    <x-primary-button><x-icon name="clipboard-check" class="h-4 w-4" />Simpan</x-primary-button>
                </div>
            </form>
        </div>
    </x-modal>
</x-app-layout>
