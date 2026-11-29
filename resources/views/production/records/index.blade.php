<x-app-layout title="Hasil Produksi" description="Catatan hasil produksi aktual (append-only, tidak bisa diubah).">
    <div class="space-y-4">
        @if (session('status'))
            <div class="rounded-lg bg-success/10 px-4 py-3 text-sm font-medium text-success">{{ session('status') }}</div>
        @endif

        <div class="flex justify-end">
            <x-primary-button type="button" x-data="" x-on:click="$dispatch('open-modal', 'create-record')">
                <x-icon name="plus" class="h-4 w-4" />
                Catat Hasil Produksi
            </x-primary-button>
        </div>

        <x-data-table
            :headers="['Produk', 'Rencana Terkait', 'Kuantitas Dihasilkan', 'Waktu', 'Catatan']"
            :empty="$records->isEmpty()"
            empty-title="Belum ada hasil produksi"
            empty-description="Catat hasil produksi setiap kali selesai memproduksi suatu menu."
        >
            <x-slot name="emptyAction">
                <x-primary-button type="button" x-data="" x-on:click="$dispatch('open-modal', 'create-record')">Catat Hasil Produksi</x-primary-button>
            </x-slot>

            @foreach ($records as $record)
                <tr>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $record->product->name }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">
                        {{ $record->productionPlan ? $record->productionPlan->planned_date->format('d/m/Y') : '-' }}
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-ink">{{ number_format($record->quantity_produced, 2, ',', '.') }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $record->produced_at->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-3 text-subtle">{{ $record->notes ?: '-' }}</td>
                </tr>
            @endforeach

            <x-slot name="pagination">
                {{ $records->links() }}
            </x-slot>
        </x-data-table>
    </div>

    <x-modal name="create-record" max-width="md" :show="$errors->any()" focusable>
        <form method="POST" action="{{ route('production.records.store') }}">
            @csrf

            <div class="flex items-start gap-4 border-b border-line p-6">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-primary text-white shadow-glow-sm">
                    <x-icon name="cube" class="h-5 w-5" />
                </span>
                <div class="min-w-0">
                    <h2 class="text-base font-semibold text-ink">Catat Hasil Produksi</h2>
                    <p class="mt-0.5 text-sm text-subtle">Pencatatan ini bersifat append-only (tidak bisa diubah).</p>
                </div>
                <button type="button" x-on:click="$dispatch('close')" class="focus-ring ml-auto shrink-0 rounded-lg p-1.5 text-subtle hover:bg-page hover:text-ink" aria-label="Tutup">
                    <x-icon name="x-mark" class="h-5 w-5" />
                </button>
            </div>

            <div class="space-y-4 p-6">
                <div>
                    <x-input-label for="product_id" value="Produk" :required="true" />
                    <div class="mt-1">
                        <x-select-dropdown
                            id="product_id"
                            name="product_id"
                            :options="$products->map(fn ($p) => ['value' => $p->id, 'label' => $p->name])->all()"
                            :selected="old('product_id')"
                            placeholder="Pilih produk"
                            :required="true"
                        />
                    </div>
                    <x-input-error :messages="$errors->get('product_id')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="production_plan_id" value="Rencana Terkait" />
                    <div class="mt-1">
                        <x-select-dropdown
                            id="production_plan_id"
                            name="production_plan_id"
                            :options="$plans->map(fn ($plan) => [
                                'value' => $plan->id,
                                'label' => $plan->product->name.' — '.$plan->planned_date->format('d/m/Y').' ('.number_format($plan->planned_quantity, 2, ',', '.').')',
                            ])->all()"
                            :selected="old('production_plan_id')"
                            placeholder="Tanpa rencana"
                        />
                    </div>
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
            </div>

            <div class="flex items-center justify-end gap-2 rounded-b-2xl border-t border-line bg-page px-6 py-4">
                <x-secondary-button type="button" x-on:click="$dispatch('close')"><x-icon name="x-mark" class="h-4 w-4" />Batal</x-secondary-button>
                <x-primary-button><x-icon name="clipboard-check" class="h-4 w-4" />Simpan</x-primary-button>
            </div>
        </form>
    </x-modal>
</x-app-layout>
