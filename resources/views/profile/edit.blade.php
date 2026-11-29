@php
    // Role Admin/Kasir pakai aksen hijau, role lain tetap brand biru-ungu -
    // konsisten dengan sidebar/topbar/tombol lain.
    $isAdminRole = $user->role === \App\Enums\Role::AdminKasir;
    $accentGradient = $isAdminRole ? 'bg-gradient-admin' : 'bg-gradient-primary';
    $accentGlow = $isAdminRole ? 'shadow-glow-admin-sm' : 'shadow-glow-sm';
@endphp

<x-app-layout title="Profil Saya" description="Kelola informasi akun dan keamanan Anda.">
    <div class="mx-auto max-w-5xl space-y-6">
        {{-- Kartu identitas: avatar full rounded + ringkasan akun --}}
        <div class="rounded-3xl border border-line bg-surface p-6 shadow-card sm:p-8">
            <div class="flex flex-col items-center gap-4 text-center sm:flex-row sm:text-left">
                <span class="flex h-20 w-20 shrink-0 items-center justify-center rounded-full {{ $accentGradient }} text-2xl font-bold text-white {{ $accentGlow }} ring-4 ring-page">
                    {{ Illuminate\Support\Str::of($user->name ?? '?')->substr(0, 1)->upper() }}
                </span>
                <div class="min-w-0">
                    <h2 class="truncate text-xl font-semibold text-ink">{{ $user->name }}</h2>
                    <p class="truncate text-sm text-subtle">{{ $user->email }}</p>
                    <div class="mt-2 inline-flex">
                        <x-status-badge status="neutral" :label="$user->role?->label() ?? 'Pengguna'" />
                    </div>
                </div>
            </div>
        </div>

        {{-- Satu kartu pengaturan akun (edit profil, ubah password, hapus akun) -
             disusun berdampingan (kolom) di layar lebar supaya tidak perlu scroll
             panjang ke bawah, baru ditumpuk vertikal kalau layarnya sempit. --}}
        <div class="grid grid-cols-1 divide-y divide-line overflow-hidden rounded-3xl border border-line bg-surface shadow-card lg:grid-cols-3 lg:divide-x lg:divide-y-0">
            <div class="p-6">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="p-6">
                @include('profile.partials.update-password-form')
            </div>

            <div class="bg-danger/[0.03] p-6">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
