@php
    $ingredientsForJs = $ingredients->map(fn ($ingredient) => [
        'id' => $ingredient->id,
        'name' => $ingredient->name,
        'unit_id' => $ingredient->unit_id,
        'unit' => $ingredient->unit->symbol ?? $ingredient->unit->name,
    ])->values()->all();

    $initialItemsForJs = old('items', $initialItems ?? [['ingredient_id' => '', 'unit_id' => '', 'quantity' => '']]);
@endphp

<div
    x-data="{
        items: @js($initialItemsForJs),
        ingredients: @js($ingredientsForJs),
        addRow() { this.items.push({ ingredient_id: '', unit_id: '', quantity: '' }) },
        removeRow(index) { this.items.splice(index, 1) },
        unitFor(ingredientId) {
            const found = this.ingredients.find(i => i.id == ingredientId)
            return found ? found.unit : ''
        },
        unitIdFor(ingredientId) {
            const found = this.ingredients.find(i => i.id == ingredientId)
            return found ? found.unit_id : ''
        },
    }"
>
    @if ($errors->any())
        <div class="mb-4 rounded-lg bg-danger/10 px-4 py-3 text-sm text-danger">
            <p class="font-medium">Periksa kembali isian resep:</p>
            <ul class="mt-1 list-inside list-disc space-y-0.5">
                @foreach ($errors->all() as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ $action }}" class="space-y-4">
        @csrf
        @if ($method === 'PUT')
            @method('PUT')
        @endif
        @if ($inModal ?? false)
            <input type="hidden" name="_product_id" value="{{ $product->id }}">
        @endif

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
                            type="button"
                            @click="removeRow(index)"
                            x-show="items.length > 1"
                            class="focus-ring mt-5 flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-danger hover:bg-danger/10"
                            aria-label="Hapus baris bahan"
                        >
                            <x-icon name="trash" class="h-4 w-4" />
                        </button>
                    </div>

                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-[1fr_7rem]">
                        <div>
                            <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-subtle">Kuantitas</label>
                            <input
                                type="number"
                                step="0.001"
                                min="0.001"
                                placeholder="Qty"
                                :name="`items[${index}][quantity]`"
                                x-model="item.quantity"
                                required
                                class="focus-ring block w-full rounded-lg border border-line bg-surface px-3 py-2 text-sm text-ink placeholder:text-subtle focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand"
                            >
                        </div>
                        <div>
                            <label class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-subtle">Satuan</label>
                            <input
                                type="text"
                                disabled
                                :value="unitFor(item.ingredient_id)"
                                placeholder="-"
                                class="block w-full rounded-lg border border-line bg-page px-3 py-2 text-sm text-subtle"
                            >
                            <input type="hidden" :name="`items[${index}][unit_id]`" :value="unitIdFor(item.ingredient_id)">
                        </div>
                    </div>
                </div>
            </template>

            <button
                type="button"
                @click="addRow()"
                class="focus-ring inline-flex items-center gap-1.5 rounded-lg border border-dashed border-line px-3 py-2 text-sm font-medium text-subtle hover:border-brand hover:text-brand"
            >
                <x-icon name="plus" class="h-4 w-4" />
                Tambah Bahan
            </button>
        </div>

        <p class="text-xs text-subtle">
            Satuan mengikuti satuan dasar bahan yang dipilih dan tidak bisa diubah manual (tidak ada konversi otomatis, PRD §8.12).
        </p>

        <div class="flex items-center justify-end gap-2 border-t border-line pt-4">
            @if ($inModal ?? false)
                <x-secondary-button type="button" x-on:click="$dispatch('close')"><x-icon name="x-mark" class="h-4 w-4" />Batal</x-secondary-button>
            @else
                <a href="{{ route('production.recipes.index') }}">
                    <x-secondary-button type="button"><x-icon name="x-mark" class="h-4 w-4" />Batal</x-secondary-button>
                </a>
            @endif
            <x-primary-button><x-icon name="clipboard-check" class="h-4 w-4" />{{ $submitLabel }}</x-primary-button>
        </div>
    </form>
</div>
