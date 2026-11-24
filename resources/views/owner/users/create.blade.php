<x-app-layout title="Tambah Pengguna" description="Buat akun baru untuk staf. Tidak ada pendaftaran mandiri — semua akun dibuat dari sini.">
    <div class="mx-auto max-w-xl">
        <div class="rounded-2xl border border-line bg-surface p-6 shadow-card">
            @include('owner.users._form', [
                'action' => route('owner.users.store'),
                'method' => 'POST',
                'submitLabel' => 'Simpan',
            ])
        </div>
    </div>
</x-app-layout>
