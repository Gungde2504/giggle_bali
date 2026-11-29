@php
    // Guard supaya old() tervalidasi tidak "bocor" ke modal plan lain saat
    // beberapa modal ada di satu halaman (lihat production/plans/index.blade.php).
    $editingThisPlan = ($inModal ?? false) && isset($plan) && old('_edit_plan_id') == $plan->id;
    $creatingThisPlan = ($inModal ?? false) && ! isset($plan) && old('_form') === 'create-plan';
    $useOld = $editingThisPlan || $creatingThisPlan || ! ($inModal ?? false);
    $fieldId = isset($plan) ? 'plan_' . $plan->id : 'plan_create';

    $vProductId = $useOld ? old('product_id', $plan->product_id ?? null) : ($plan->product_id ?? null);
    $vPlannedQuantity = $useOld ? old('planned_quantity', $plan->planned_quantity ?? '') : ($plan->planned_quantity ?? '');
    $vPlannedDate = $useOld ? old('planned_date', isset($plan) ? $plan->planned_date->format('Y-m-d') : '') : (isset($plan) ? $plan->planned_date->format('Y-m-d') : '');
    $vNotes = $useOld ? old('notes', $plan->notes ?? '') : ($plan->notes ?? '');
@endphp

<form method="POST" action="{{ $action }}" class="space-y-4">
    @csrf
    @if ($method === 'PUT')
        @method('PUT')
    @endif
    @if ($inModal ?? false)
        <input type="hidden" name="_form" value="{{ isset($plan) ? 'edit-plan' : 'create-plan' }}">
        @if (isset($plan))
            <input type="hidden" name="_edit_plan_id" value="{{ $plan->id }}">
        @endif
    @endif

    <div>
        <x-input-label for="product_id_{{ $fieldId }}" value="Produk" :required="true" />
        <div class="mt-1">
            <x-select-dropdown
                id="product_id_{{ $fieldId }}"
                name="product_id"
                :options="$products->map(fn ($p) => ['value' => $p->id, 'label' => $p->name])->all()"
                :selected="$vProductId"
                placeholder="Pilih produk"
                :required="true"
            />
        </div>
        @if ($useOld)
            <x-input-error :messages="$errors->get('product_id')" class="mt-2" />
        @endif
    </div>

    <div>
        <x-input-label for="planned_quantity_{{ $fieldId }}" value="Kuantitas Rencana" :required="true" />
        <x-text-input
            id="planned_quantity_{{ $fieldId }}"
            name="planned_quantity"
            type="number"
            step="0.01"
            min="0.01"
            class="mt-1"
            :value="$vPlannedQuantity"
            required
        />
        @if ($useOld)
            <x-input-error :messages="$errors->get('planned_quantity')" class="mt-2" />
        @endif
    </div>

    <div>
        <x-input-label for="planned_date_{{ $fieldId }}" value="Tanggal Rencana" :required="true" />
        <div class="mt-1">
            <x-date-picker
                id="planned_date_{{ $fieldId }}"
                name="planned_date"
                size="md"
                :value="$vPlannedDate ?: null"
                :required="true"
            />
        </div>
        @if ($useOld)
            <x-input-error :messages="$errors->get('planned_date')" class="mt-2" />
        @endif
    </div>

    <div>
        <x-input-label for="notes_{{ $fieldId }}" value="Catatan" />
        <textarea
            id="notes_{{ $fieldId }}"
            name="notes"
            rows="3"
            class="focus-ring mt-1 block w-full rounded-lg border border-line bg-surface px-3 py-2 text-sm text-ink placeholder:text-subtle focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand"
            placeholder="Opsional"
        >{{ $vNotes }}</textarea>
        @if ($useOld)
            <x-input-error :messages="$errors->get('notes')" class="mt-2" />
        @endif
    </div>

    <div class="flex items-center justify-end gap-2 border-t border-line pt-4">
        @if ($inModal ?? false)
            <x-secondary-button type="button" x-on:click="$dispatch('close')"><x-icon name="x-mark" class="h-4 w-4" />Batal</x-secondary-button>
        @else
            <a href="{{ route('production.plans.index') }}">
                <x-secondary-button type="button"><x-icon name="x-mark" class="h-4 w-4" />Batal</x-secondary-button>
            </a>
        @endif
        <x-primary-button><x-icon name="clipboard-check" class="h-4 w-4" />{{ $submitLabel }}</x-primary-button>
    </div>
</form>
