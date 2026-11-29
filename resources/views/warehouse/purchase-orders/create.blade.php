<x-app-layout title="Buat PO" description="Pesanan pembelian dibuat sebagai draft, lalu dipesan ke pemasok secara terpisah.">
    <div class="mx-auto max-w-3xl">
        <div
            x-data="{
                items: @js(old('items', [['ingredient_id' => '', 'quantity_ordered' => '', 'unit_price' => '']])),
                ingredients: @js($ingredients->map(fn ($i) => ['id' => $i->id, 'name' => $i->name, 'unit' => $i->unit->symbol ?? $i->unit->name])->values()->all()),
                addRow() { this.items.push({ ingredient_id: '', quantity_ordered: '', unit_price: '' }) },
                removeRow(index) { this.items.splice(index, 1) },
                unitFor(id) { const f = this.ingredients.find(i => i.id == id); return f ? f.unit : '' },
                subtotal(item) { return (parseFloat(item.quantity_ordered) || 0) * (parseFloat(item.unit_price) || 0) },
                total() { return this.items.reduce((sum, item) => sum + this.subtotal(item), 0) },
                formatRp(n) { return 'Rp ' + n.toLocaleString('id-ID', { maximumFractionDigits: 0 }) },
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

            <form method="POST" action="{{ route('warehouse.purchase-orders.store') }}" class="space-y-4">
                @csrf

                <div>
                    <x-input-label for="supplier_id" value="Pemasok" :required="true" />
                    <x-select-input id="supplier_id" name="supplier_id" class="mt-1" required>
                        <option value="">Pilih pemasok</option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" @selected(old('supplier_id') == $supplier->id)>{{ $supplier->name }}</option>
                        @endforeach
                    </x-select-input>
                    <x-input-error :messages="$errors->get('supplier_id')" class="mt-2" />
                </div>

                <div class="space-y-3">
                    <div class="hidden gap-2 px-1 text-xs font-medium uppercase tracking-wide text-subtle sm:grid sm:grid-cols-[1fr_6rem_8rem_8rem_2.5rem]">
                        <span>Bahan</span>
                        <span>Satuan</span>
                        <span>Qty Pesan</span>
                        <span>Harga Satuan</span>
                        <span></span>
                    </div>

                    <template x-for="(item, index) in items" :key="index">
                        <div class="grid grid-cols-2 gap-2 rounded-lg border border-line p-3 sm:grid-cols-[1fr_6rem_8rem_8rem_2.5rem] sm:items-center sm:border-0 sm:p-0">
                            <select
                                :name="`items[${index}][ingredient_id]`"
                                x-model="item.ingredient_id"
                                required
                                class="focus-ring col-span-2 block w-full rounded-lg border border-line bg-surface px-3 py-2 text-sm text-ink focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand sm:col-span-1"
                            >
                                <option value="">Pilih bahan</option>
                                <template x-for="ingredient in ingredients" :key="ingredient.id">
                                    <option :value="ingredient.id" x-text="ingredient.name"></option>
                                </template>
                            </select>

                            <input type="text" disabled :value="unitFor(item.ingredient_id)" placeholder="-" class="block w-full rounded-lg border border-line bg-page px-3 py-2 text-sm text-subtle">

                            <input
                                type="number" step="0.001" min="0.001" placeholder="Qty"
                                :name="`items[${index}][quantity_ordered]`" x-model="item.quantity_ordered" required
                                class="focus-ring block w-full rounded-lg border border-line bg-surface px-3 py-2 text-sm text-ink placeholder:text-subtle focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand"
                            >

                            <input
                                type="number" step="1" min="0" placeholder="Rp"
                                :name="`items[${index}][unit_price]`" x-model="item.unit_price" required
                                class="focus-ring block w-full rounded-lg border border-line bg-surface px-3 py-2 text-sm text-ink placeholder:text-subtle focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand"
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

                <div class="flex items-center justify-end border-t border-line pt-4 text-sm">
                    <span class="text-subtle">Perkiraan Total:&nbsp;</span>
                    <span class="font-semibold text-ink" x-text="formatRp(total())"></span>
                </div>

                <div>
                    <x-input-label for="notes" value="Catatan" />
                    <textarea
                        id="notes" name="notes" rows="2"
                        class="focus-ring mt-1 block w-full rounded-lg border border-line bg-surface px-3 py-2 text-sm text-ink placeholder:text-subtle focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand"
                        placeholder="Opsional"
                    >{{ old('notes') }}</textarea>
                    <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-line pt-4">
                    <a href="{{ route('warehouse.purchase-orders.index') }}">
                        <x-secondary-button type="button"><x-icon name="x-mark" class="h-4 w-4" />Batal</x-secondary-button>
                    </a>
                    <x-primary-button><x-icon name="clipboard-check" class="h-4 w-4" />Simpan sebagai Draft</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
