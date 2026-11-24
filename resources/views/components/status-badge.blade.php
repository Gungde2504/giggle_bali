@props(['status' => 'neutral', 'label' => null])

@php
    [$classes, $dot, $defaultLabel] = match ($status) {
        'success' => ['bg-success/10 text-success', 'bg-success', 'Berhasil'],
        'warning' => ['bg-warning/10 text-warning', 'bg-warning', 'Menunggu'],
        'danger' => ['bg-danger/10 text-danger', 'bg-danger', 'Gagal'],
        'info' => ['bg-brand/10 text-brand', 'bg-brand', 'Aktif'],
        'simulation' => ['bg-brand/10 text-brand', 'bg-brand', 'Dummy/Simulasi'],
        default => ['bg-slate-100 text-subtle', 'bg-subtle', 'Netral'],
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-medium $classes"]) }}>
    <span class="h-1.5 w-1.5 shrink-0 rounded-full {{ $dot }}" aria-hidden="true"></span>
    {{ $label ?? $defaultLabel }}
</span>
