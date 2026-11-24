<form method="POST" action="{{ $action }}" class="space-y-4">
    @csrf
    @if ($method === 'PUT')
        @method('PUT')
    @endif

    <div>
        <x-input-label for="name" value="Nama Pemasok" :required="true" />
        <x-text-input id="name" name="name" type="text" class="mt-1" :value="old('name', $supplier->name ?? '')" required autofocus />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="contact_person" value="Nama Kontak" />
        <x-text-input id="contact_person" name="contact_person" type="text" class="mt-1" :value="old('contact_person', $supplier->contact_person ?? '')" />
        <x-input-error :messages="$errors->get('contact_person')" class="mt-2" />
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <x-input-label for="phone" value="Telepon" />
            <x-text-input id="phone" name="phone" type="text" class="mt-1" :value="old('phone', $supplier->phone ?? '')" />
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" name="email" type="email" class="mt-1" :value="old('email', $supplier->email ?? '')" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
    </div>

    <div>
        <x-input-label for="address" value="Alamat" />
        <textarea
            id="address"
            name="address"
            rows="3"
            class="focus-ring mt-1 block w-full rounded-lg border border-line bg-surface px-3 py-2 text-sm text-ink placeholder:text-subtle focus:border-brand focus:outline-none focus:ring-1 focus:ring-brand"
        >{{ old('address', $supplier->address ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('address')" class="mt-2" />
    </div>

    <div class="flex items-center justify-end gap-2 border-t border-line pt-4">
        <a href="{{ route('warehouse.suppliers.index') }}">
            <x-secondary-button type="button">Batal</x-secondary-button>
        </a>
        <x-primary-button>{{ $submitLabel }}</x-primary-button>
    </div>
</form>
