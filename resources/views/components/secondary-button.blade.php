<button {{ $attributes->merge(['type' => 'button', 'class' => 'focus-ring inline-flex items-center justify-center gap-2 rounded-xl border border-line bg-surface px-5 py-2.5 text-sm font-semibold tracking-tight text-ink shadow-card transition-all duration-150 hover:border-brand/30 hover:bg-page hover:shadow-glow-sm active:scale-[0.97] disabled:cursor-not-allowed disabled:opacity-50 disabled:active:scale-100 [&>svg:first-child]:-ml-0.5 [&>svg:first-child]:h-4 [&>svg:first-child]:w-4']) }}>
    {{ $slot }}
</button>
