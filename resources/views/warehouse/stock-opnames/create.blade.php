<x-app-layout title="Catat Stock Opname" description="Bandingkan stok fisik dengan stok sistem. Alasan wajib diisi jika ada selisih.">
    <div class="mx-auto max-w-3xl">
        <div
            x-data="{
                items: @js(old('items', [['ingredient_id' => '', 'physical_quantity' => '', 'reason' => '']])),
                ingredients: @js($ingredients->map(fn ($i) => ['id' => $i->id, 'name' => $i->name, 'unit' => $i->unit->symbol ?? $i->unit->name, 'stock' => (float) $i->current_stock])->values()->all()),
                addRow() { this.items.push({ ingredient_id: '', physical_quantity: '', reason: '' }) },
                removeRow(index) { this.items.splice(index, 1) },
                ingredientOf(id) { return this.ingredients.find(i => i.id == id) },
                systemStock(id) { const i = this.ingredientOf(id); return i ? i.stock : null },
                unitFor(id) { const i = this.ingredientOf(id); return i ? i.unit : '' },
                difference(item) {
                    const sys = this.systemStock(item.ingredient_id);
                    if (sys === null || item.physical_quantity === '') return null;
                    return (parseFloat(item.physical_quantity) || 0) - sys;
                },
            }"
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

            <form method="POST" action="{{ route('warehouse.stock-opnames.store') }}" class="space-y-4">
                @csrf

                <div class="space-y-3">
                    <div class="hidden gap-2 px-1 text-xs font-medium uppercase tracking-wide text-subtle sm:grid sm:grid-cols-[1fr_6rem_6rem_6rem_1fr_2.5rem]">
                        <span>Bahan</span>
                        <span>Stok Sistem</span>
                        <span>Qty Fisik</span>
                        <span>Selisih</span>
                        <span>Alasan (jika selisih)</span>
                        <span></span>
                    </div>

                    <template x-for="(item, index) in items" :key="index">
                        <div class="grid grid-cols-2 gap-2 rounded-lg border border-line p-3 sm:grid-cols-[1fr_6rem_6rem_6rem_1fr_2.5rem] sm:items-center sm:border-0 sm:p-0">
                            <select
                                :name="`items[${index}][ingredient_id]`" x-model="item.ingredient_id" required
                                class="focus-ring col-span-2 block w-full rounded-lg border border-line bg-surface px-3 py-2 text-sm text-ink focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand sm:col-span-1"
                            >
                                <option value="">Pilih bahan</option>
                                <template x-for="ingredient in ingredients" :key="ingredient.id">
                                    <option :value="ingredient.id" x-text="ingredient.name"></option>
                                </template>
                            </select>

                            <input type="text" disabled :value="systemStock(item.ingredient_id) !== null ? systemStock(item.ingredient_id) + ' ' + unitFor(item.ingredient_id) : '-'" class="block w-full rounded-lg border border-line bg-page px-3 py-2 text-sm text-subtle">

                            <input
                                type="number" step="0.001" min="0" placeholder="Qty"
                                :name="`items[${index}][physical_quantity]`" x-model="item.physical_quantity" required
                                class="focus-ring block w-full rounded-lg border border-line bg-surface px-3 py-2 text-sm text-ink placeholder:text-subtle focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand"
                            >

                            <span
                                class="text-sm font-medium"
                                :class="difference(item) === null ? 'text-subtle' : (difference(item) === 0 ? 'text-subtle' : (difference(item) > 0 ? 'text-success' : 'text-danger'))"
                                x-text="difference(item) === null ? '-' : (difference(item) > 0 ? '+' + difference(item) : difference(item))"
                            ></span>

                            <input
                                type="text" placeholder="Opsional jika tidak ada selisih"
                                :name="`items[${index}][reason]`" x-model="item.reason"
                                class="focus-ring col-span-2 block w-full rounded-lg border border-line bg-surface px-3 py-2 text-sm text-ink placeholder:text-subtle focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand sm:col-span-1"
                            >

                            <button
                                type="button" @click="removeRow(index)" x-show="items.length > 1"
                                class="focus-ring flex h-9 w-9 items-center justify-center justify-self-end rounded-lg text-danger hover:bg-danger/10 sm:justify-self-auto"
                                aria-label="Hapus baris"
                            >
                                <x-icon name="trash" class="h-4 w-4" />
                            </button>
                        </div>
                    </template>

                    <button
                        type="button" @click="addRow()"
                        class="focus-ring inline-flex items-center gap-1.5 rounded-lg border border-dashed border-line px-3 py-2 text-sm font-medium text-subtle hover:border-brand hover:text-brand"
                    >
                        <x-icon name="plus" class="h-4 w-4" />
                        Tambah Bahan
                    </button>
                </div>

                <div>
                    <x-input-label for="notes" value="Catatan Umum" />
                    <textarea
                        id="notes" name="notes" rows="2"
                        class="focus-ring mt-1 block w-full rounded-lg border border-line bg-surface px-3 py-2 text-sm text-ink placeholder:text-subtle focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand"
                        placeholder="Opsional"
                    >{{ old('notes') }}</textarea>
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-line pt-4">
                    <a href="{{ route('warehouse.stock-opnames.index') }}">
                        <x-secondary-button type="button"><x-icon name="x-mark" class="h-4 w-4" />Batal</x-secondary-button>
                    </a>
                    <x-primary-button><x-icon name="clipboard-check" class="h-4 w-4" />Simpan Stock Opname</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
