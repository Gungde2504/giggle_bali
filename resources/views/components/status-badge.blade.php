@props(['status' => 'neutral', 'label' => null])

@php
    // Role Admin/Kasir pakai aksen hijau untuk status "info" (gradient-admin),
    // bukan brand biru-ungu - konsisten dengan tombol/dropdown lain di role ini.
    $isAdminRole = auth()->user()?->role === \App\Enums\Role::AdminKasir;
    $infoClasses = $isAdminRole
        ? 'bg-gradient-admin shadow-glow-admin-sm'
        : 'bg-gradient-primary shadow-glow-sm';

    // Status "hasil" (berhasil/menunggu/gagal/aktif) pakai chip gradient solid +
    // ikon yang sama persis dengan tombol aksi (gradient-add/-warn/-danger) -
    // satu bahasa visual, bukan warna pastel generik. Makna juga tidak cuma
    // dibawa warna (ikon beda per status - prinsip color-not-only).
    // Status "meta" (simulasi/netral) sengaja dibuat redup & dashed border -
    // FR-16: transaksi simulasi tidak boleh terlihat seperti data aktual.
    [$classes, $icon, $pulse, $defaultLabel] = match ($status) {
        'success' => ['bg-gradient-add text-white shadow-[0_3px_10px_-2px_rgba(5,150,105,0.5)]', 'clipboard-check', false, 'Berhasil'],
        'warning' => ['bg-gradient-warn text-white shadow-[0_3px_10px_-2px_rgba(217,119,6,0.5)]', 'arrow-path', true, 'Menunggu'],
        'danger' => ['bg-gradient-danger text-white shadow-[0_3px_10px_-2px_rgba(220,38,38,0.5)]', 'x-mark', false, 'Gagal'],
        'info' => ["$infoClasses text-white", 'power', false, 'Aktif'],
        'simulation' => ['border border-dashed border-brand/40 bg-brand/5 text-brand', 'beaker', false, 'Dummy/Simulasi'],
        default => ['border border-line bg-page text-subtle', null, false, 'Netral'],
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-semibold tracking-tight transition-transform duration-150 hover:scale-105 $classes " . ($pulse ? 'motion-safe:animate-pulse' : '')]) }}>
    @if ($icon)
        <x-icon :name="$icon" class="h-3 w-3 shrink-0" />
    @else
        <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-current opacity-60" aria-hidden="true"></span>
    @endif
    {{ $label ?? $defaultLabel }}
</span>
