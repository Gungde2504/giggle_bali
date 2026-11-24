<button {{ $attributes->merge(['type' => 'submit', 'class' => 'focus-ring inline-flex items-center justify-center gap-2 rounded-lg bg-brand px-4 py-2.5 text-sm font-semibold text-white shadow-glow-sm transition-shadow hover:shadow-glow-md disabled:cursor-not-allowed disabled:opacity-50']) }}>
    {{ $slot }}
</button>
