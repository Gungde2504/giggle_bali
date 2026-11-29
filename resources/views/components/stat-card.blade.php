@props([
    'label',
    'value' => null,
    'icon' => null,
    'accent' => 'brand',
    'trend' => null,
    'trendDirection' => 'up',
    'countTo' => null,
    'prefix' => '',
    'suffix' => '',
    'decimals' => 0,
    'sparkline' => null,
])

@php
    // Role Admin/Kasir pakai aksen hijau (gradient-admin), role lain tetap brand
    // biru-ungu - satu komponen bersama, warna menyesuaikan siapa yang login.
    $isAdminRole = auth()->user()?->role === \App\Enums\Role::AdminKasir;

    // Icon chip gradient primary dipakai untuk accent brand/accent (aksen utama);
    // status semantik (success/warning/danger) tetap warna solid, bukan gradient
    // (DESIGN_GUIDELINE §2 "Prinsip Gradient Primary & Animasi").
    $accentClasses = match ($accent) {
        'success' => 'bg-success/10 text-success',
        'warning' => 'bg-warning/10 text-warning',
        'danger' => 'bg-danger/10 text-danger',
        default => $isAdminRole ? 'bg-gradient-admin text-white shadow-glow-admin-sm' : 'bg-gradient-primary text-white shadow-glow-sm',
    };

    // Wash gradient halus di latar card, warnanya mengikuti accent yang sama
    // dengan icon chip supaya tetap satu bahasa visual per card.
    $washClasses = match ($accent) {
        'success' => 'from-success/[0.06]',
        'warning' => 'from-warning/[0.06]',
        'danger' => 'from-danger/[0.06]',
        default => $isAdminRole ? 'from-admin/[0.06]' : 'from-brand/[0.06]',
    };

    $sparklineColor = match ($accent) {
        'success' => '#16A34A',
        'warning' => '#D97706',
        'danger' => '#DC2626',
        default => $isAdminRole ? '#059669' : '#6366F1',
    };

    $trendClasses = $trendDirection === 'down'
        ? 'bg-danger/10 text-danger'
        : 'bg-success/10 text-success';

    // Sparkline murni SVG sisi server (bukan canvas/JS) supaya tetap tampil
    // tanpa JS dan tidak menambah dependency baru - lihat §PENTING animasi
    // vanilla JS di request redesign dashboard.
    $sparklinePoints = null;
    $sparklineAreaPoints = null;
    $sparklineId = null;

    if (is_array($sparkline) && count($sparkline) > 1) {
        $width = 100;
        $height = 32;
        $min = min($sparkline);
        $max = max($sparkline);
        $range = max($max - $min, 0.0001);
        $step = $width / (count($sparkline) - 1);

        $coords = [];
        foreach (array_values($sparkline) as $i => $v) {
            $x = round($i * $step, 2);
            $y = round($height - (($v - $min) / $range) * $height, 2);
            $coords[] = "{$x},{$y}";
        }

        $sparklinePoints = implode(' ', $coords);
        $sparklineAreaPoints = "0,{$height} {$sparklinePoints} {$width},{$height}";
        $sparklineId = 'spark-' . \Illuminate\Support\Str::random(8);
    }
@endphp

<div {{ $attributes->merge(['class' => "group relative overflow-hidden rounded-2xl border border-line bg-surface p-5 shadow-card transition-all duration-200 hover:shadow-modal motion-safe:hover:-translate-y-0.5"]) }}>
    {{-- Wash gradient dekoratif, aksen sama dengan icon chip --}}
    <div class="pointer-events-none absolute inset-0 bg-gradient-to-br {{ $washClasses }} to-transparent opacity-0 transition-opacity duration-200 group-hover:opacity-100" aria-hidden="true"></div>

    <div class="relative flex items-start justify-between gap-4">
        <div class="min-w-0">
            <p class="truncate text-sm font-medium text-subtle">{{ $label }}</p>

            @if ($countTo !== null)
                <p class="mt-2 text-2xl font-semibold tabular-nums text-ink" data-count-up data-count-to="{{ $countTo }}" data-prefix="{{ $prefix }}" data-suffix="{{ $suffix }}" data-decimals="{{ $decimals }}">{{ $prefix }}0{{ $suffix }}</p>
            @else
                <p class="mt-2 text-2xl font-semibold tabular-nums text-ink">{{ $value }}</p>
            @endif

            @if ($trend)
                <p class="mt-2 inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-xs font-medium {{ $trendClasses }}">
                    <span aria-hidden="true">{{ $trendDirection === 'down' ? '▼' : '▲' }}</span>
                    {{ $trend }}
                </p>
            @endif
        </div>

        @if ($icon)
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl transition-transform duration-200 group-hover:scale-105 {{ $accentClasses }}">
                <x-icon :name="$icon" class="h-5 w-5" />
            </span>
        @endif
    </div>

    @if ($sparklinePoints)
        <svg class="relative mt-3 h-8 w-full" viewBox="0 0 100 32" preserveAspectRatio="none" aria-hidden="true">
            <defs>
                <linearGradient id="{{ $sparklineId }}" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="{{ $sparklineColor }}" stop-opacity="0.35" />
                    <stop offset="100%" stop-color="{{ $sparklineColor }}" stop-opacity="0" />
                </linearGradient>
            </defs>
            <polygon points="{{ $sparklineAreaPoints }}" fill="url(#{{ $sparklineId }})" />
            <polyline points="{{ $sparklinePoints }}" fill="none" stroke="{{ $sparklineColor }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    @endif
</div>
