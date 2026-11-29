<section>
    <header>
        <h2 class="text-base font-semibold text-danger">Hapus Akun</h2>
        <p class="mt-1 text-sm text-subtle">Setelah akun dihapus, semua data dan akses akan hilang permanen. Pastikan Anda yakin sebelum melanjutkan.</p>
    </header>

    <div class="mt-5">
        <x-danger-button
            x-data=""
            x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        >
            <x-icon name="trash" class="h-4 w-4" />
            Hapus Akun
        </x-danger-button>
    </div>

    <x-modal name="confirm-user-deletion" max-width="md" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}">
            @csrf
            @method('delete')

            <div class="flex items-start gap-4 border-b border-line p-6">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-danger text-white shadow-[0_3px_10px_-2px_rgba(220,38,38,0.5)]">
                    <x-icon name="exclamation-triangle" class="h-5 w-5" />
                </span>
                <div class="min-w-0">
                    <h2 class="text-base font-semibold text-ink">Hapus Akun Anda?</h2>
                    <p class="mt-0.5 text-sm text-subtle">Tindakan ini tidak bisa dibatalkan.</p>
                </div>
                <button type="button" x-on:click="$dispatch('close')" class="focus-ring ml-auto shrink-0 rounded-lg p-1.5 text-subtle hover:bg-page hover:text-ink" aria-label="Tutup">
                    <x-icon name="x-mark" class="h-5 w-5" />
                </button>
            </div>

            <div class="space-y-1 p-6">
                <p class="text-sm text-subtle">Semua data dan akses akan dihapus permanen. Masukkan password Anda untuk mengonfirmasi.</p>
                <x-input-label for="password" value="Password" class="sr-only" />
                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-2 w-full"
                    placeholder="Password"
                />
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="flex items-center justify-end gap-2 rounded-b-2xl border-t border-line bg-page px-6 py-4">
                <x-secondary-button type="button" x-on:click="$dispatch('close')"><x-icon name="x-mark" class="h-4 w-4" />Batal</x-secondary-button>
                <x-danger-button>Hapus Akun</x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
