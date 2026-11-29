<form method="POST" action="{{ $action }}" class="space-y-4">
    @csrf
    @if ($method === 'PUT')
        @method('PUT')
    @endif

    <div>
        <x-input-label for="name" value="Nama" :required="true" />
        <x-text-input id="name" name="name" type="text" class="mt-1" :value="old('name', $user->name ?? '')" required autofocus />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="email" value="Email" :required="true" />
        <x-text-input id="email" name="email" type="email" class="mt-1" :value="old('email', $user->email ?? '')" required />
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="role" value="Role" :required="true" />
        <x-select-input id="role" name="role" class="mt-1" required>
            <option value="" disabled @selected(old('role', $user->role->value ?? '') === '')>Pilih role</option>
            @foreach ($roles as $role)
                <option value="{{ $role->value }}" @selected(old('role', $user->role->value ?? '') === $role->value)>
                    {{ $role->label() }}
                </option>
            @endforeach
        </x-select-input>
        <x-input-error :messages="$errors->get('role')" class="mt-2" />
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <x-input-label for="password" :value="isset($user) ? 'Password Baru (opsional)' : 'Password'" :required="! isset($user)" />
            <x-text-input id="password" name="password" type="password" class="mt-1" :required="! isset($user)" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="password_confirmation" :value="isset($user) ? 'Konfirmasi Password Baru' : 'Konfirmasi Password'" :required="! isset($user)" />
            <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1" :required="! isset($user)" />
        </div>
    </div>

    <div class="flex items-center justify-end gap-2 border-t border-line pt-4">
        <a href="{{ route('owner.users.index') }}">
            <x-secondary-button type="button"><x-icon name="x-mark" class="h-4 w-4" />Batal</x-secondary-button>
        </a>
        <x-primary-button><x-icon name="clipboard-check" class="h-4 w-4" />{{ $submitLabel }}</x-primary-button>
    </div>
</form>
