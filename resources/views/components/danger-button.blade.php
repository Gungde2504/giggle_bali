<button {{ $attributes->merge(['type' => 'submit', 'class' => 'focus-ring inline-flex items-center justify-center gap-2 rounded-xl bg-danger py-2.5 pl-4 pr-5 text-sm font-semibold tracking-tight text-white shadow-[0_8px_24px_rgba(220,38,38,0.20)] transition-all duration-150 hover:bg-danger/90 hover:shadow-[0_10px_30px_rgba(220,38,38,0.30)] active:scale-[0.97] disabled:cursor-not-allowed disabled:opacity-50 disabled:active:scale-100 [&>svg:first-child]:-ml-0.5 [&>svg:first-child]:h-4 [&>svg:first-child]:w-4 [&>svg:first-child]:shrink-0']) }}>
    {{ $slot }}
</button>
