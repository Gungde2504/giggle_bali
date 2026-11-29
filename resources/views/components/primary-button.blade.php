@php
    // Flat (bukan gradient), bentuk rounded-xl (bukan pill) supaya tidak full rounded.
    $toneClass = 'bg-brand hover:bg-brand-strong';
    $glowClass = 'shadow-glow-sm hover:shadow-glow-md active:shadow-glow-sm';
@endphp

<button {{ $attributes->merge(['class' => "focus-ring inline-flex items-center justify-center gap-2 rounded-xl $toneClass py-2.5 pl-4 pr-5 text-sm font-semibold tracking-tight text-white $glowClass transition-all duration-150 active:scale-[0.97] disabled:cursor-not-allowed disabled:opacity-50 disabled:active:scale-100 [&>svg:first-child]:-ml-0.5 [&>svg:first-child]:h-4 [&>svg:first-child]:w-4 [&>svg:first-child]:shrink-0", 'type' => 'submit']) }}>
    {{ $slot }}
</button>
