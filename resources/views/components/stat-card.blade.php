@props(['label', 'value', 'icon' => null, 'accent' => 'brand', 'trend' => null, 'trendDirection' => 'up'])

@php
    $accentClasses = match ($accent) {
        'accent' => 'bg-accent/10 text-accent',
        'success' => 'bg-success/10 text-success',
        'warning' => 'bg-warning/10 text-warning',
        'danger' => 'bg-danger/10 text-danger',
        default => 'bg-brand/10 text-brand',
    };
@endphp

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-line bg-surface p-5 shadow-card']) }}>
    <div class="flex items-start justify-between gap-4">
        <div class="min-w-0">
            <p class="truncate text-sm font-medium text-subtle">{{ $label }}</p>
            <p class="mt-2 text-2xl font-semibold text-ink">{{ $value }}</p>

            @if ($trend)
                <p class="mt-1.5 flex items-center gap-1 text-xs font-medium {{ $trendDirection === 'down' ? 'text-danger' : 'text-success' }}">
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
