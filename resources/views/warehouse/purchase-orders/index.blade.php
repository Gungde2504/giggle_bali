<x-app-layout title="Pembelian" description="Pesanan pembelian (PO) bahan baku ke pemasok.">
    <div class="space-y-4">
        @if (session('status'))
            <div class="rounded-lg bg-success/10 px-4 py-3 text-sm font-medium text-success">{{ session('status') }}</div>
        @endif

        <div class="flex flex-wrap items-center justify-end gap-2">
            <x-export-buttons excel-url="{{ route('warehouse.purchase-orders.export.excel') }}" />
            <x-primary-button type="button" x-data="" x-on:click="$dispatch('open-modal', 'create-po')">
                <x-icon name="plus" class="h-4 w-4" />
                Buat PO
            </x-primary-button>
        </div>

        <x-data-table
            :headers="['No. PO', 'Pemasok', 'Tanggal', 'Jumlah Item', 'Total', 'Status', ['label' => 'Aksi', 'align' => 'center']]"
            :empty="$purchaseOrders->isEmpty()"
            empty-title="Belum ada PO"
            empty-description="Buat pesanan pembelian untuk menambah stok bahan baku."
        >
            <x-slot name="emptyAction">
                <x-primary-button type="button" x-data="" x-on:click="$dispatch('open-modal', 'create-po')">Buat PO</x-primary-button>
            </x-slot>

            @foreach ($purchaseOrders as $po)
                @php
                    $statusVariant = match ($po->status->value) {
                        'draft' => 'neutral',
                        'ordered' => 'info',
                        'partially_received' => 'warning',
                        'received' => 'success',
                        'cancelled' => 'danger',
                    };
                    $pendingItems = $po->items->filter(fn ($item) => $item->quantity_received < $item->quantity_ordered);
                @endphp
                <tr>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $po->po_number }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $po->supplier->name }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $po->order_date->format('d/m/Y') }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $po->items->count() }} item</td>
                    <td class="whitespace-nowrap px-4 py-3 text-ink">Rp {{ number_format($po->items->sum('subtotal'), 0, ',', '.') }}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <x-status-badge :status="$statusVariant" :label="$po->status->label()" />
                    </td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <div class="flex items-center justify-center gap-2">
                            <a
                                href="{{ route('warehouse.purchase-orders.show', $po) }}"
                                class="focus-ring flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-primary text-white shadow-glow-sm transition-all duration-150 hover:scale-105 active:scale-95"
                                aria-label="Detail PO {{ $po->po_number }}"
                                title="Detail"
                            >
                                <x-icon name="eye" class="h-4 w-4" />
                            </a>
                            @if ($po->status->value === 'draft')
                                <form method="POST" action="{{ route('warehouse.purchase-orders.mark-ordered', $po) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button
                                        type="submit"
                                        class="focus-ring flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-edit text-white shadow-[0_4px_12px_-3px_rgba(37,99,235,0.45)] transition-all duration-150 hover:scale-105 active:scale-95"
                                        aria-label="Pesan PO {{ $po->po_number }} ke pemasok"
                                        title="Pesan ke Pemasok"
                                    >
                                        <x-icon name="truck" class="h-4 w-4" />
                                    </button>
                                </form>
                            @endif
                            @if ($pendingItems->isNotEmpty())
                                <button
                                    type="button"
                                    x-data=""
                                    x-on:click="$dispatch('open-modal', 'receive-po-{{ $po->id }}')"
                                    class="focus-ring flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-add text-white shadow-[0_4px_12px_-3px_rgba(5,150,105,0.4)] transition-all duration-150 hover:scale-105 active:scale-95"
                                    aria-label="Terima barang PO {{ $po->po_number }}"
                                    title="Terima Barang"
                                >
                                    <x-icon name="clipboard-check" class="h-4 w-4" />
                                </button>
                            @endif
                        </div>
                    </td>
                </tr>

                @if ($pendingItems->isNotEmpty())
                    <x-modal :name="'receive-po-' . $po->id" max-width="lg" :show="old('_receive_po_id') == $po->id" focusable>
                        <form method="POST" action="{{ route('warehouse.goods-receipts.store', $po) }}">
                            @csrf
                            <input type="hidden" name="_receive_po_id" value="{{ $po->id }}">

                            <div class="flex items-start gap-4 border-b border-line p-6">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-add text-white shadow-[0_4px_12px_-3px_rgba(5,150,105,0.4)]">
                                    <x-icon name="clipboard-check" class="h-5 w-5" />
                                </span>
                                <div class="min-w-0">
                                    <h2 class="truncate text-base font-semibold text-ink">Terima Barang</h2>
                                    <p class="mt-0.5 truncate text-sm text-subtle">{{ $po->po_number }} — {{ $po->supplier->name }}</p>
                                </div>
                                <button type="button" x-on:click="$dispatch('close')" class="focus-ring ml-auto shrink-0 rounded-lg p-1.5 text-subtle hover:bg-page hover:text-ink" aria-label="Tutup">
                                    <x-icon name="x-mark" class="h-5 w-5" />
                                </button>
                            </div>

                            <div class="space-y-3 p-6">
                                <div class="hidden gap-2 px-1 text-xs font-medium uppercase tracking-wide text-subtle sm:grid sm:grid-cols-[1fr_7rem_8rem]">
                                    <span>Bahan</span>
                                    <span>Sisa Pesan</span>
                                    <span>Diterima Sekarang</span>
                                </div>

                                @foreach ($pendingItems as $item)
                                    @php $remaining = $item->quantity_ordered - $item->quantity_received; @endphp
                                    <div class="grid grid-cols-1 gap-2 rounded-lg border border-line p-3 sm:grid-cols-[1fr_7rem_8rem] sm:items-center sm:border-0 sm:p-0">
                                        <input type="hidden" name="items[{{ $loop->index }}][purchase_order_item_id]" value="{{ $item->id }}">
                                        <span class="text-sm font-medium text-ink">{{ $item->ingredient->name }}</span>
                                        <span class="text-sm text-subtle">{{ number_format($remaining, 3, ',', '.') }}</span>
                                        <x-text-input
                                            type="number" step="0.001" min="0.001" :max="$remaining"
                                            name="items[{{ $loop->index }}][quantity_received]"
                                            :value="old('_receive_po_id') == $po->id ? old('items.'.$loop->index.'.quantity_received', $remaining) : $remaining"
                                            required
                                        />
                                    </div>
                                @endforeach

                                @if (old('_receive_po_id') == $po->id)
                                    <x-input-error :messages="$errors->get('items')" class="mt-2" />
                                @endif
                            </div>

                            <div class="flex items-center justify-end gap-2 rounded-b-2xl border-t border-line bg-page px-6 py-4">
                                <x-secondary-button type="button" x-on:click="$dispatch('close')"><x-icon name="x-mark" class="h-4 w-4" />Batal</x-secondary-button>
                                <x-primary-button>Catat Penerimaan</x-primary-button>
                            </div>
                        </form>
                    </x-modal>
                @endif
            @endforeach

            <x-slot name="pagination">
                {{ $purchaseOrders->links() }}
            </x-slot>
        </x-data-table>
    </div>

    {{-- Modal buat PO - form dinamis (baris bahan bisa ditambah/kurangi). --}}
    <x-modal name="create-po" max-width="xl" :show="$errors->any() && old('_receive_po_id') === null" focusable>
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
        >
            <form method="POST" action="{{ route('warehouse.purchase-orders.store') }}">
                @csrf

                <div class="flex items-start gap-4 border-b border-line p-6">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-primary text-white shadow-glow-sm">
                        <x-icon name="shopping-bag" class="h-5 w-5" />
                    </span>
                    <div class="min-w-0">
                        <h2 class="text-base font-semibold text-ink">Buat PO</h2>
                        <p class="mt-0.5 text-sm text-subtle">Pesanan pembelian dibuat sebagai draft, lalu dipesan ke pemasok secara terpisah.</p>
                    </div>
                    <button type="button" x-on:click="$dispatch('close')" class="focus-ring ml-auto shrink-0 rounded-lg p-1.5 text-subtle hover:bg-page hover:text-ink" aria-label="Tutup">
                        <x-icon name="x-mark" class="h-5 w-5" />
                    </button>
                </div>

                <div class="max-h-[65vh] space-y-4 overflow-y-auto p-6">
                    <div>
                        <x-input-label for="supplier_id" value="Pemasok" :required="true" />
                        <div class="mt-1">
                            <x-select-dropdown
                                id="supplier_id"
                                name="supplier_id"
                                :options="$suppliers->map(fn ($s) => ['value' => $s->id, 'label' => $s->name])->all()"
                                :selected="old('supplier_id')"
                                placeholder="Pilih pemasok"
                                :required="true"
                            />
                        </div>
                        <x-input-error :messages="$errors->get('supplier_id')" class="mt-2" />
                    </div>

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
                                                <span class="truncate" :class="item.ingredient_id ? 'text-ink' : 'text-subtle'" x-text="(ingredients.find(i => i.id == item.ingredient_id) || {}).name || 'Pilih bahan'"></span>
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

                                <div class="grid grid-cols-3 gap-2">
                                    <div>
                                        <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-subtle">Satuan</label>
                                        <input type="text" disabled :value="unitFor(item.ingredient_id)" placeholder="-" class="block w-full rounded-lg border border-line bg-page px-3 py-2 text-sm text-subtle">
                                    </div>
                                    <div>
                                        <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-subtle">Qty Pesan</label>
                                        <input
                                            type="number" step="0.001" min="0.001" placeholder="Qty"
                                            :name="`items[${index}][quantity_ordered]`" x-model="item.quantity_ordered" required
                                            class="focus-ring block w-full rounded-lg border border-line bg-surface px-3 py-2 text-sm text-ink placeholder:text-subtle focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand"
                                        >
                                    </div>
                                    <div>
                                        <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-subtle">Harga Satuan</label>
                                        <input
                                            type="number" step="1" min="0" placeholder="Rp"
                                            :name="`items[${index}][unit_price]`" x-model="item.unit_price" required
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
                </div>

                <div class="flex items-center justify-end gap-2 rounded-b-2xl border-t border-line bg-page px-6 py-4">
                    <x-secondary-button type="button" x-on:click="$dispatch('close')"><x-icon name="x-mark" class="h-4 w-4" />Batal</x-secondary-button>
                    <x-primary-button><x-icon name="clipboard-check" class="h-4 w-4" />Simpan sebagai Draft</x-primary-button>
                </div>
            </form>
        </div>
    </x-modal>
</x-app-layout>
