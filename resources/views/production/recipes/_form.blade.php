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

        <div class="space-y-3">
            <div class="hidden gap-2 px-1 text-xs font-medium uppercase tracking-wide text-subtle sm:grid sm:grid-cols-[1fr_7rem_5rem_2.5rem]">
                <span>Bahan</span>
                <span>Kuantitas</span>
                <span>Satuan</span>
                <span></span>
            </div>

            <template x-for="(item, index) in items" :key="index">
                <div class="grid grid-cols-1 gap-2 rounded-lg border border-line p-3 sm:grid-cols-[1fr_7rem_5rem_2.5rem] sm:items-center sm:border-0 sm:p-0">
                    <select
                        :name="`items[${index}][ingredient_id]`"
                        x-model="item.ingredient_id"
                        required
                        class="focus-ring block w-full rounded-lg border border-line bg-surface px-3 py-2 text-sm text-ink focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand"
                    >
                        <option value="">Pilih bahan</option>
                        <template x-for="ingredient in ingredients" :key="ingredient.id">
                            <option :value="ingredient.id" x-text="ingredient.name"></option>
                        </template>
                    </select>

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

                    <div class="flex items-center">
                        <input
                            type="text"
                            disabled
                            :value="unitFor(item.ingredient_id)"
                            placeholder="-"
                            class="block w-full rounded-lg border border-line bg-page px-3 py-2 text-sm text-subtle"
                        >
                        <input type="hidden" :name="`items[${index}][unit_id]`" :value="unitIdFor(item.ingredient_id)">
                    </div>

                    <button
                        type="button"
                        @click="removeRow(index)"
                        x-show="items.length > 1"
                        class="focus-ring flex h-9 w-9 items-center justify-center justify-self-end rounded-lg text-danger hover:bg-danger/10 sm:justify-self-auto"
                        aria-label="Hapus baris bahan"
                    >
                        <x-icon name="trash" class="h-4 w-4" />
                    </button>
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
            <a href="{{ route('production.recipes.index') }}">
                <x-secondary-button type="button">Batal</x-secondary-button>
            </a>
            <x-primary-button>{{ $submitLabel }}</x-primary-button>
        </div>
    </form>
</div>
