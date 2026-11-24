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
])

@php
    // Icon chip gradient primary dipakai untuk accent brand/accent (aksen utama);
    // status semantik (success/warning/danger) tetap warna solid, bukan gradient
    // (DESIGN_GUIDELINE §2 "Prinsip Gradient Primary & Animasi").
    $accentClasses = match ($accent) {
        'success' => 'bg-success/10 text-success',
        'warning' => 'bg-warning/10 text-warning',
        'danger' => 'bg-danger/10 text-danger',
        default => 'bg-gradient-primary text-white shadow-glow-sm',
    };

    $trendClasses = $trendDirection === 'down'
        ? 'bg-danger/10 text-danger'
        : 'bg-success/10 text-success';
@endphp

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-line bg-surface p-5 shadow-card transition-shadow duration-200 hover:shadow-glow-sm']) }}>
    <div class="flex items-start justify-between gap-4">
        <div class="min-w-0">
            <p class="truncate text-sm font-medium text-subtle">{{ $label }}</p>

            @if ($countTo !== null)
                <p class="mt-2 text-2xl font-semibold text-ink" data-count-up data-count-to="{{ $countTo }}" data-prefix="{{ $prefix }}" data-suffix="{{ $suffix }}" data-decimals="{{ $decimals }}">{{ $prefix }}0{{ $suffix }}</p>
            @else
                <p class="mt-2 text-2xl font-semibold text-ink">{{ $value }}</p>
            @endif

            @if ($trend)
                <p class="mt-2 inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-xs font-medium {{ $trendClasses }}">
                    <span aria-hidden="true">{{ $trendDirection === 'down' ? '▼' : '▲' }}</span>
                    {{ $trend }}
                </p>
            @endif
        </div>

        @if ($icon)
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $accentClasses }}">
                <x-icon :name="$icon" class="h-5 w-5" />
            </span>
        @endif
    </div>
</div>
