{{-- Tampilan sementara (fungsional, belum mengikuti DESIGN_GUIDELINE penuh). Dipercantik di Tahap 5 Frontend. --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Pengguna') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status'))
                <div class="bg-green-50 text-green-700 text-sm p-4 rounded-md">
                    {{ session('status') }}
                </div>
            @endif

            <div class="flex justify-end">
                <a href="{{ route('owner.users.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 text-white text-sm rounded-md">
                    {{ __('Tambah Pengguna') }}
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead>
                        <tr class="text-left text-gray-500">
                            <th class="px-6 py-3">{{ __('Nama') }}</th>
                            <th class="px-6 py-3">{{ __('Email') }}</th>
                            <th class="px-6 py-3">{{ __('Role') }}</th>
                            <th class="px-6 py-3">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($users as $user)
                            <tr>
                                <td class="px-6 py-4">{{ $user->name }}</td>
                                <td class="px-6 py-4">{{ $user->email }}</td>
                                <td class="px-6 py-4">{{ $user->role->label() }}</td>
                                <td class="px-6 py-4 space-x-2">
                                    <a href="{{ route('owner.users.edit', $user) }}" class="text-indigo-600">{{ __('Ubah') }}</a>
                                    @can('delete', $user)
                                        <form action="{{ route('owner.users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('Hapus pengguna ini?') }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600">{{ __('Hapus') }}</button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-6 text-center text-gray-500">
                                    {{ __('Belum ada pengguna.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $users->links() }}
        </div>
    </div>
</x-app-layout>
