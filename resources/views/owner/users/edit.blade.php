<x-app-layout title="Ubah Pengguna" :description="'Perbarui data akun ' . $user->name . '.'">
    <div class="mx-auto max-w-xl">
        <div class="rounded-2xl border border-line bg-surface p-6 shadow-card">
            @include('owner.users._form', [
                'action' => route('owner.users.update', $user),
                'method' => 'PUT',
                'submitLabel' => 'Simpan',
            ])
        </div>
    </div>
</x-app-layout>
