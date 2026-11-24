<form method="POST" action="{{ $action }}" class="space-y-4">
    @csrf
    @if ($method === 'PUT')
        @method('PUT')
    @endif

    <div>
        <x-input-label for="product_id" value="Produk" :required="true" />
        <x-select-input id="product_id" name="product_id" class="mt-1" required>
            <option value="">Pilih produk</option>
            @foreach ($products as $product)
                <option value="{{ $product->id }}" @selected(old('product_id', $plan->product_id ?? '') == $product->id)>{{ $product->name }}</option>
            @endforeach
        </x-select-input>
        <x-input-error :messages="$errors->get('product_id')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="planned_quantity" value="Kuantitas Rencana" :required="true" />
        <x-text-input
            id="planned_quantity"
            name="planned_quantity"
            type="number"
            step="0.01"
            min="0.01"
            class="mt-1"
            :value="old('planned_quantity', $plan->planned_quantity ?? '')"
            required
        />
        <x-input-error :messages="$errors->get('planned_quantity')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="planned_date" value="Tanggal Rencana" :required="true" />
        <x-text-input
            id="planned_date"
            name="planned_date"
            type="date"
            class="mt-1"
            :value="old('planned_date', isset($plan) ? $plan->planned_date->format('Y-m-d') : '')"
            required
        />
        <x-input-error :messages="$errors->get('planned_date')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="notes" value="Catatan" />
        <textarea
            id="notes"
            name="notes"
            rows="3"
            class="focus-ring mt-1 block w-full rounded-lg border border-line bg-surface px-3 py-2 text-sm text-ink placeholder:text-subtle focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand"
            placeholder="Opsional"
        >{{ old('notes', $plan->notes ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('notes')" class="mt-2" />
    </div>

    <div class="flex items-center justify-end gap-2 border-t border-line pt-4">
        <a href="{{ route('production.plans.index') }}">
            <x-secondary-button type="button">Batal</x-secondary-button>
        </a>
        <x-primary-button>{{ $submitLabel }}</x-primary-button>
    </div>
</form>
