<x-app-layout title="Stock Opname" description="Penyesuaian stok hasil penghitungan fisik (tersimpan langsung tanpa approval).">
    <div class="space-y-4">
        @if (session('status'))
            <div class="rounded-lg bg-success/10 px-4 py-3 text-sm font-medium text-success">{{ session('status') }}</div>
        @endif

        <div class="flex flex-wrap items-center justify-between gap-3">
            <x-export-buttons
                :pdf-url="route('warehouse.stock-opnames.export.pdf')"
                :excel-url="route('warehouse.stock-opnames.export.excel')"
            />
            <x-primary-button type="button" x-data="" x-on:click="$dispatch('open-modal', 'create-opname')">
                <x-icon name="plus" class="h-4 w-4" />
                Catat Stock Opname
            </x-primary-button>
        </div>

        <x-data-table
            :headers="['Tanggal', 'Dilakukan Oleh', 'Jumlah Item', 'Item Selisih', 'Catatan']"
            :empty="$opnames->isEmpty()"
            empty-title="Belum ada stock opname"
            empty-description="Lakukan stock opname berkala untuk menyamakan stok sistem dengan fisik."
        >
            <x-slot name="emptyAction">
                <x-primary-button type="button" x-data="" x-on:click="$dispatch('open-modal', 'create-opname')">Catat Stock Opname</x-primary-button>
            </x-slot>

            @foreach ($opnames as $opname)
                @php $differingCount = $opname->items->filter(fn ($item) => (float) $item->difference !== 0.0)->count(); @endphp
                <tr>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $opname->opname_date->format('d/m/Y') }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $opname->performer->name ?? '-' }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $opname->items->count() }} item</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        @if ($differingCount > 0)
                            <x-status-badge status="warning" :label="$differingCount.' item berbeda'" />
                        @else
                            <x-status-badge status="success" label="Sesuai semua" />
                        @endif
                    </td>
                    <td class="px-4 py-3 text-subtle">{{ $opname->notes ?: '-' }}</td>
                </tr>
            @endforeach

            <x-slot name="pagination">
                {{ $opnames->links() }}
            </x-slot>
        </x-data-table>
    </div>

    <x-modal name="create-opname" max-width="2xl" :show="$errors->any()" focusable>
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
        >
            <form method="POST" action="{{ route('warehouse.stock-opnames.store') }}">
                @csrf

                <div class="flex items-start gap-4 border-b border-line p-6">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-primary text-white shadow-glow-sm">
                        <x-icon name="clipboard-check" class="h-5 w-5" />
                    </span>
                    <div class="min-w-0">
                        <h2 class="text-base font-semibold text-ink">Catat Stock Opname</h2>
                        <p class="mt-0.5 text-sm text-subtle">Bandingkan stok fisik dengan stok sistem. Alasan wajib diisi jika ada selisih.</p>
                    </div>
                    <button type="button" x-on:click="$dispatch('close')" class="focus-ring ml-auto shrink-0 rounded-lg p-1.5 text-subtle hover:bg-page hover:text-ink" aria-label="Tutup">
                        <x-icon name="x-mark" class="h-5 w-5" />
                    </button>
                </div>

                <div class="max-h-[65vh] space-y-4 overflow-y-auto p-6">
                    <div class="space-y-3">
                        <template x-for="(item, index) in items" :key="index">
                            <div class="space-y-3 rounded-xl border border-line p-3">
                                <div class="flex items-start gap-2">
                                    <div class="min-w-0 flex-1">
                                        <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-subtle">Bahan</label>
                                        <div class="relative" x-data="{ open: false }" x-on:keydown.escape.window="open = false">
                                            <input type="hidden" :name="`items[${index}][ingredient_id]`" :value="item.ingredient_id" required>
                                            <button
                                                type="button"
                                                @click="open = !open"
                                                class="focus-ring flex w-full items-center justify-between gap-2 rounded-lg border border-line bg-surface px-3 py-2 text-left text-sm transition-colors duration-150 hover:border-brand/30"
                                                :class="open ? 'border-brand ring-1 ring-brand' : ''"
                                            >
                                                <span class="truncate" :class="item.ingredient_id ? 'text-ink' : 'text-subtle'" x-text="ingredientOf(item.ingredient_id)?.name || 'Pilih bahan'"></span>
                                                <x-icon name="chevron-down" class="h-4 w-4 shrink-0 text-subtle transition-transform duration-200" x-bind:class="{ 'rotate-180': open }" />
                                            </button>
                                            <div
                                                x-show="open"
                                                x-cloak
                                                x-transition:enter="transition ease-out duration-150"
                                                x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                                                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                                x-transition:leave="transition ease-in duration-100"
                                                x-transition:leave-start="opacity-100 scale-100"
                                                x-transition:leave-end="opacity-0 scale-95"
                                                @click.outside="open = false"
                                                class="absolute left-0 right-0 z-30 mt-2 max-h-56 overflow-y-auto rounded-2xl border border-line bg-surface p-1.5 shadow-card"
                                            >
                                                <template x-for="ingredient in ingredients" :key="ingredient.id">
                                                    <button
                                                        type="button"
                                                        @click="item.ingredient_id = ingredient.id; open = false"
                                                        class="flex w-full items-center justify-between gap-2 rounded-xl px-3 py-2 text-left text-sm transition-colors duration-150 hover:bg-page"
                                                        :class="item.ingredient_id == ingredient.id ? 'bg-brand/10 font-medium text-brand' : 'text-ink'"
                                                    >
                                                        <span class="truncate" x-text="ingredient.name"></span>
                                                        <x-icon name="clipboard-check" class="h-4 w-4 shrink-0 text-brand" x-show="item.ingredient_id == ingredient.id" x-cloak />
                                                    </button>
                                                </template>
                                            </div>
                                        </div>
                                    </div>
                                    <button
                                        type="button" @click="removeRow(index)" x-show="items.length > 1"
                                        class="focus-ring mt-5 flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-danger hover:bg-danger/10"
                                        aria-label="Hapus baris"
                                    >
                                        <x-icon name="trash" class="h-4 w-4" />
                                    </button>
                                </div>

                                <div class="grid grid-cols-3 gap-2 sm:grid-cols-[6rem_6rem_5rem_1fr]">
                                    <div>
                                        <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-subtle">Stok Sistem</label>
                                        <input type="text" disabled :value="systemStock(item.ingredient_id) !== null ? systemStock(item.ingredient_id) + ' ' + unitFor(item.ingredient_id) : '-'" class="block w-full rounded-lg border border-line bg-page px-3 py-2 text-sm text-subtle">
                                    </div>
                                    <div>
                                        <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-subtle">Qty Fisik</label>
                                        <input
                                            type="number" step="0.001" min="0" placeholder="Qty"
                                            :name="`items[${index}][physical_quantity]`" x-model="item.physical_quantity" required
                                            class="focus-ring block w-full rounded-lg border border-line bg-surface px-3 py-2 text-sm text-ink placeholder:text-subtle focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand"
                                        >
                                    </div>
                                    <div>
                                        <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-subtle">Selisih</label>
                                        <span
                                            class="flex h-[38px] items-center text-sm font-medium"
                                            :class="difference(item) === null ? 'text-subtle' : (difference(item) === 0 ? 'text-subtle' : (difference(item) > 0 ? 'text-success' : 'text-danger'))"
                                            x-text="difference(item) === null ? '-' : (difference(item) > 0 ? '+' + difference(item) : difference(item))"
                                        ></span>
                                    </div>
                                    <div class="col-span-3 sm:col-span-1">
                                        <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-subtle">Alasan (jika selisih)</label>
                                        <input
                                            type="text" placeholder="Opsional jika tidak ada selisih"
                                            :name="`items[${index}][reason]`" x-model="item.reason"
                                            class="focus-ring block w-full rounded-lg border border-line bg-surface px-3 py-2 text-sm text-ink placeholder:text-subtle focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand"
                                        >
                                    </div>
                                </div>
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
                </div>

                <div class="flex items-center justify-end gap-2 rounded-b-2xl border-t border-line bg-page px-6 py-4">
                    <x-secondary-button type="button" x-on:click="$dispatch('close')"><x-icon name="x-mark" class="h-4 w-4" />Batal</x-secondary-button>
                    <x-primary-button><x-icon name="clipboard-check" class="h-4 w-4" />Simpan Stock Opname</x-primary-button>
                </div>
            </form>
        </div>
    </x-modal>
</x-app-layout>
