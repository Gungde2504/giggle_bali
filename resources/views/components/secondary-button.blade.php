<button {{ $attributes->merge(['type' => 'button', 'class' => 'focus-ring inline-flex items-center justify-center gap-2 rounded-lg border border-line bg-surface px-4 py-2.5 text-sm font-semibold text-ink transition-colors hover:bg-page disabled:cursor-not-allowed disabled:opacity-50']) }}>
    {{ $slot }}
</button>
