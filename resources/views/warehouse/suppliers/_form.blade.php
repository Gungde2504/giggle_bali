@php
    $editingThisSupplier = ($inModal ?? false) && isset($supplier) && old('_edit_supplier_id') == $supplier->id;
    $creatingThisSupplier = ($inModal ?? false) && ! isset($supplier) && old('_form') === 'create-supplier';
    $useOld = $editingThisSupplier || $creatingThisSupplier || ! ($inModal ?? false);
    $fieldId = isset($supplier) ? 'supplier_' . $supplier->id : 'supplier_create';

    $vName = $useOld ? old('name', $supplier->name ?? '') : ($supplier->name ?? '');
    $vContactPerson = $useOld ? old('contact_person', $supplier->contact_person ?? '') : ($supplier->contact_person ?? '');
    $vPhone = $useOld ? old('phone', $supplier->phone ?? '') : ($supplier->phone ?? '');
    $vEmail = $useOld ? old('email', $supplier->email ?? '') : ($supplier->email ?? '');
    $vAddress = $useOld ? old('address', $supplier->address ?? '') : ($supplier->address ?? '');
@endphp

<form method="POST" action="{{ $action }}" class="space-y-4">
    @csrf
    @if ($method === 'PUT')
        @method('PUT')
    @endif
    @if ($inModal ?? false)
        <input type="hidden" name="_form" value="{{ isset($supplier) ? 'edit-supplier' : 'create-supplier' }}">
        @if (isset($supplier))
            <input type="hidden" name="_edit_supplier_id" value="{{ $supplier->id }}">
        @endif
    @endif

    <div>
        <x-input-label for="name_{{ $fieldId }}" value="Nama Pemasok" :required="true" />
        <x-text-input id="name_{{ $fieldId }}" name="name" type="text" class="mt-1" :value="$vName" required autofocus />
        @if ($useOld)
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        @endif
    </div>

    <div>
        <x-input-label for="contact_person_{{ $fieldId }}" value="Nama Kontak" />
        <x-text-input id="contact_person_{{ $fieldId }}" name="contact_person" type="text" class="mt-1" :value="$vContactPerson" />
        @if ($useOld)
            <x-input-error :messages="$errors->get('contact_person')" class="mt-2" />
        @endif
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <x-input-label for="phone_{{ $fieldId }}" value="Telepon" />
            <x-text-input id="phone_{{ $fieldId }}" name="phone" type="text" class="mt-1" :value="$vPhone" />
            @if ($useOld)
                <x-input-error :messages="$errors->get('phone')" class="mt-2" />
            @endif
        </div>
        <div>
            <x-input-label for="email_{{ $fieldId }}" value="Email" />
            <x-text-input id="email_{{ $fieldId }}" name="email" type="email" class="mt-1" :value="$vEmail" />
            @if ($useOld)
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            @endif
        </div>
    </div>

    <div>
        <x-input-label for="address_{{ $fieldId }}" value="Alamat" />
        <textarea
            id="address_{{ $fieldId }}"
            name="address"
            rows="3"
            class="focus-ring mt-1 block w-full rounded-lg border border-line bg-surface px-3 py-2 text-sm text-ink placeholder:text-subtle focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand"
        >{{ $vAddress }}</textarea>
        @if ($useOld)
            <x-input-error :messages="$errors->get('address')" class="mt-2" />
        @endif
    </div>

    <div class="flex items-center justify-end gap-2 border-t border-line pt-4">
        @if ($inModal ?? false)
            <x-secondary-button type="button" x-on:click="$dispatch('close')"><x-icon name="x-mark" class="h-4 w-4" />Batal</x-secondary-button>
        @else
            <a href="{{ route('warehouse.suppliers.index') }}">
                <x-secondary-button type="button"><x-icon name="x-mark" class="h-4 w-4" />Batal</x-secondary-button>
            </a>
        @endif
        <x-primary-button><x-icon name="clipboard-check" class="h-4 w-4" />{{ $submitLabel }}</x-primary-button>
    </div>
</form>
