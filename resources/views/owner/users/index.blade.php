<x-app-layout title="Manajemen Pengguna" description="Kelola akun staf per role. Tidak ada pendaftaran mandiri — semua akun dibuat dari sini.">
    <div class="space-y-4">
        @if (session('status'))
            <div class="rounded-lg bg-success/10 px-4 py-3 text-sm font-medium text-success">{{ session('status') }}</div>
        @endif

        <div class="flex justify-end">
            <a href="{{ route('owner.users.create') }}">
                <x-primary-button type="button">
                    <x-icon name="plus" class="h-4 w-4" />
                    Tambah Pengguna
                </x-primary-button>
            </a>
        </div>

        <x-data-table
            :headers="['Nama', 'Email', 'Role', '']"
            :empty="$users->isEmpty()"
            empty-title="Belum ada pengguna"
            empty-description="Tambahkan akun staf agar bisa login ke sistem."
        >
            <x-slot name="emptyAction">
                <a href="{{ route('owner.users.create') }}">
                    <x-primary-button type="button">Tambah Pengguna</x-primary-button>
                </a>
            </x-slot>

            @foreach ($users as $user)
                <tr>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $user->name }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $user->email }}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <x-status-badge status="neutral" :label="$user->role->label()" />
                    </td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <div class="flex items-center justify-end gap-1">
                            <a
                                href="{{ route('owner.users.edit', $user) }}"
                                class="focus-ring rounded-lg p-1.5 text-subtle hover:bg-page hover:text-ink"
                                aria-label="Ubah {{ $user->name }}"
                                title="Ubah"
                            >
                                <x-icon name="pencil" class="h-4 w-4" />
                            </a>
                            @can('delete', $user)
                                <form method="POST" action="{{ route('owner.users.destroy', $user) }}" onsubmit="return confirm('Hapus pengguna {{ $user->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="focus-ring rounded-lg p-1.5 text-danger hover:bg-danger/10" aria-label="Hapus {{ $user->name }}" title="Hapus">
                                        <x-icon name="trash" class="h-4 w-4" />
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </td>
                </tr>
            @endforeach

            <x-slot name="pagination">
                {{ $users->links() }}
            </x-slot>
        </x-data-table>
    </div>
</x-app-layout>
