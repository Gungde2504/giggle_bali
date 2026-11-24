@props(['variant' => 'empty', 'title' => null, 'description' => null])

@php
    [$icon, $iconClasses, $defaultTitle, $spin] = match ($variant) {
        'error' => ['exclamation-triangle', 'bg-danger/10 text-danger', 'Terjadi kesalahan', false],
        'loading' => ['arrow-path', 'bg-brand/10 text-brand', 'Memuat data...', true],
        default => ['inbox', 'bg-page text-subtle', 'Belum ada data', false],
    };
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center gap-3 px-6 py-12 text-center']) }} role="status">
    <span class="flex h-12 w-12 items-center justify-center rounded-full {{ $iconClasses }}">
        <x-icon :name="$icon" class="h-6 w-6 {{ $spin ? 'animate-spin' : '' }}" />
    </span>

    <div class="space-y-1">
        <p class="text-sm font-semibold text-ink">{{ $title ?? $defaultTitle }}</p>
        @if ($description)
            <p class="max-w-sm text-sm text-subtle">{{ $description }}</p>
        @endif
    </div>

    @if (trim($slot) !== '')
        <div class="mt-1">{{ $slot }}</div>
    @endif
</div>
