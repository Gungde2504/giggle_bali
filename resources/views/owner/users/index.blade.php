<x-app-layout title="Manajemen Pengguna" description="Kelola akun staf per role. Tidak ada pendaftaran mandiri — semua akun dibuat dari sini.">
    <div class="space-y-4">
        @if (session('status'))
            <div class="rounded-lg bg-success/10 px-4 py-3 text-sm font-medium text-success">{{ session('status') }}</div>
        @endif

        <div class="flex justify-end">
            <x-primary-button type="button" x-data="" x-on:click="$dispatch('open-modal', 'create-user')">
                <x-icon name="plus" class="h-4 w-4" />
                Tambah Pengguna
            </x-primary-button>
        </div>

        <x-data-table
            :headers="['Nama', 'Email', 'Role', ['label' => 'Aksi', 'align' => 'center']]"
            :empty="$users->isEmpty()"
            empty-title="Belum ada pengguna"
            empty-description="Tambahkan akun staf agar bisa login ke sistem."
        >
            <x-slot name="emptyAction">
                <x-primary-button type="button" x-data="" x-on:click="$dispatch('open-modal', 'create-user')">Tambah Pengguna</x-primary-button>
            </x-slot>

            @foreach ($users as $user)
                <tr>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $user->name }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $user->email }}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <x-status-badge status="neutral" :label="$user->role->label()" />
                    </td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <div class="flex items-center justify-center gap-2">
                            <button
                                type="button"
                                x-data=""
                                x-on:click="$dispatch('open-modal', 'edit-user-{{ $user->id }}')"
                                class="focus-ring flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-edit text-white shadow-[0_4px_12px_-3px_rgba(37,99,235,0.45)] transition-all duration-150 hover:scale-105 hover:shadow-[0_6px_16px_-3px_rgba(37,99,235,0.55)] active:scale-95"
                                aria-label="Ubah {{ $user->name }}"
                                title="Ubah"
                            >
                                <x-icon name="pencil" class="h-4 w-4" />
                            </button>
                            @can('delete', $user)
                                <form method="POST" action="{{ route('owner.users.destroy', $user) }}" onsubmit="return confirm('Hapus pengguna {{ $user->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="focus-ring flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-danger text-white shadow-[0_4px_12px_-3px_rgba(220,38,38,0.4)] transition-all duration-150 hover:scale-105 active:scale-95"
                                        aria-label="Hapus {{ $user->name }}"
                                        title="Hapus"
                                    >
                                        <x-icon name="trash" class="h-4 w-4" />
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </td>
                </tr>

                {{-- Modal ubah per baris - lihat catatan _form/_edit_user_id di modal Tambah
                     untuk auto-buka modal yang tepat saat validasi gagal. --}}
                <x-modal :name="'edit-user-' . $user->id" max-width="md" :show="old('_form') === 'edit-user' && (int) old('_edit_user_id') === $user->id" focusable>
                    <form method="POST" action="{{ route('owner.users.update', $user) }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="_form" value="edit-user">
                        <input type="hidden" name="_edit_user_id" value="{{ $user->id }}">

                        <div class="flex items-start gap-4 border-b border-line p-6">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-edit text-white shadow-[0_4px_12px_-3px_rgba(37,99,235,0.45)]">
                                <x-icon name="pencil" class="h-5 w-5" />
                            </span>
                            <div class="min-w-0">
                                <h2 class="truncate text-base font-semibold text-ink">Ubah Pengguna</h2>
                                <p class="mt-0.5 truncate text-sm text-subtle">{{ $user->name }}</p>
                            </div>
                            <button type="button" x-on:click="$dispatch('close')" class="focus-ring ml-auto shrink-0 rounded-lg p-1.5 text-subtle hover:bg-page hover:text-ink" aria-label="Tutup">
                                <x-icon name="x-mark" class="h-5 w-5" />
                            </button>
                        </div>

                        @php
                            $editingThis = old('_edit_user_id') == $user->id;
                        @endphp

                        <div class="space-y-4 p-6">
                            <div>
                                <x-input-label for="edit_name_{{ $user->id }}" value="Nama" :required="true" />
                                <x-text-input id="edit_name_{{ $user->id }}" name="name" type="text" class="mt-1" :value="$editingThis ? old('name') : $user->name" required />
                                @if ($editingThis)
                                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                @endif
                            </div>

                            <div>
                                <x-input-label for="edit_email_{{ $user->id }}" value="Email" :required="true" />
                                <x-text-input id="edit_email_{{ $user->id }}" name="email" type="email" class="mt-1" :value="$editingThis ? old('email') : $user->email" required />
                                @if ($editingThis)
                                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                @endif
                            </div>

                            <div>
                                <x-input-label value="Role" :required="true" />
                                <div class="mt-1">
                                    <x-select-dropdown
                                        name="role"
                                        :options="collect($roles)->map(fn ($role) => ['value' => $role->value, 'label' => $role->label()])->all()"
                                        :selected="$editingThis ? old('role') : $user->role->value"
                                        placeholder="Pilih role"
                                        :required="true"
                                    />
                                </div>
                                @if ($editingThis)
                                    <x-input-error :messages="$errors->get('role')" class="mt-2" />
                                @endif
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <x-input-label for="edit_password_{{ $user->id }}" value="Password Baru (opsional)" />
                                    <x-text-input id="edit_password_{{ $user->id }}" name="password" type="password" class="mt-1" />
                                    @if ($editingThis)
                                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                    @endif
                                </div>
                                <div>
                                    <x-input-label for="edit_password_confirmation_{{ $user->id }}" value="Konfirmasi Password Baru" />
                                    <x-text-input id="edit_password_confirmation_{{ $user->id }}" name="password_confirmation" type="password" class="mt-1" />
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-2 rounded-b-2xl border-t border-line bg-page px-6 py-4">
                            <x-secondary-button type="button" x-on:click="$dispatch('close')"><x-icon name="x-mark" class="h-4 w-4" />Batal</x-secondary-button>
                            <x-primary-button><x-icon name="clipboard-check" class="h-4 w-4" />Simpan</x-primary-button>
                        </div>
                    </form>
                </x-modal>
            @endforeach

            <x-slot name="pagination">
                {{ $users->links() }}
            </x-slot>
        </x-data-table>
    </div>

    {{-- Modal tambah pengguna - pop up, bukan navigasi ke halaman terpisah. --}}
    <x-modal name="create-user" max-width="md" :show="old('_form') === 'create-user'" focusable>
        <form method="POST" action="{{ route('owner.users.store') }}">
            @csrf
            <input type="hidden" name="_form" value="create-user">

            <div class="flex items-start gap-4 border-b border-line p-6">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-primary text-white shadow-glow-sm">
                    <x-icon name="plus" class="h-5 w-5" />
                </span>
                <div class="min-w-0">
                    <h2 class="text-base font-semibold text-ink">Tambah Pengguna</h2>
                    <p class="mt-0.5 text-sm text-subtle">Buat akun baru untuk staf.</p>
                </div>
                <button type="button" x-on:click="$dispatch('close')" class="focus-ring ml-auto shrink-0 rounded-lg p-1.5 text-subtle hover:bg-page hover:text-ink" aria-label="Tutup">
                    <x-icon name="x-mark" class="h-5 w-5" />
                </button>
            </div>

            <div class="space-y-4 p-6">
                <div>
                    <x-input-label for="create_name" value="Nama" :required="true" />
                    <x-text-input id="create_name" name="name" type="text" class="mt-1" :value="old('_form') === 'create-user' ? old('name') : null" required />
                    @if (old('_form') === 'create-user')
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    @endif
                </div>

                <div>
                    <x-input-label for="create_email" value="Email" :required="true" />
                    <x-text-input id="create_email" name="email" type="email" class="mt-1" :value="old('_form') === 'create-user' ? old('email') : null" required />
                    @if (old('_form') === 'create-user')
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    @endif
                </div>

                <div>
                    <x-input-label value="Role" :required="true" />
                    <div class="mt-1">
                        <x-select-dropdown
                            name="role"
                            :options="collect($roles)->map(fn ($role) => ['value' => $role->value, 'label' => $role->label()])->all()"
                            :selected="old('_form') === 'create-user' ? old('role') : null"
                            placeholder="Pilih role"
                            :required="true"
                        />
                    </div>
                    @if (old('_form') === 'create-user')
                        <x-input-error :messages="$errors->get('role')" class="mt-2" />
                    @endif
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <x-input-label for="create_password" value="Password" :required="true" />
                        <x-text-input id="create_password" name="password" type="password" class="mt-1" required />
                        @if (old('_form') === 'create-user')
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        @endif
                    </div>
                    <div>
                        <x-input-label for="create_password_confirmation" value="Konfirmasi Password" :required="true" />
                        <x-text-input id="create_password_confirmation" name="password_confirmation" type="password" class="mt-1" required />
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 rounded-b-2xl border-t border-line bg-page px-6 py-4">
                <x-secondary-button type="button" x-on:click="$dispatch('close')"><x-icon name="x-mark" class="h-4 w-4" />Batal</x-secondary-button>
                <x-primary-button><x-icon name="clipboard-check" class="h-4 w-4" />Simpan</x-primary-button>
            </div>
        </form>
    </x-modal>
</x-app-layout>
