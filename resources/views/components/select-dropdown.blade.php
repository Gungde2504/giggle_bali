@props([
    'id' => null,
    'name',
    'options' => [], // array of ['value' => ..., 'label' => ...]
    'selected' => null,
    'placeholder' => 'Pilih...',
    'required' => false,
    // Ekspresi Alpine mentah (string, mengacu ke scope x-data luar) - dipakai saat
    // dropdown ini perlu dinonaktifkan & dikeluarkan dari submit form kondisional,
    // mis. toggle "Bahan Baku" / "Produk Jadi" pada form Waste.
    'disabledWhen' => null,
])

@php
    // Role Admin/Kasir pakai aksen hijau, role lain tetap brand biru-ungu -
    // konsisten dengan dropdown profil & tombol aksi lain.
    $isAdminRole = auth()->user()?->role === \App\Enums\Role::AdminKasir;
    $accentBorderHover = $isAdminRole ? 'hover:border-admin/30' : 'hover:border-brand/30';
    $accentRingOpen = $isAdminRole ? 'border-admin ring-1 ring-admin' : 'border-brand ring-1 ring-brand';
    $accentSelectedBg = $isAdminRole ? 'bg-admin/10 text-admin' : 'bg-brand/10 text-brand';
    $accentCheck = $isAdminRole ? 'text-admin' : 'text-admin';
    $accentCheck = $isAdminRole ? 'text-admin' : 'text-brand';

    $selectedLabel = collect($options)->firstWhere('value', (string) $selected)['label'] ?? null;
@endphp

<div
    x-data="{ open: false, selected: @js($selected !== null ? (string) $selected : null), selectedLabel: @js($selectedLabel) }"
    x-on:keydown.escape.window="open = false"
    class="relative"
>
    {{-- value diisi juga sisi server (bukan cuma via x-model) supaya tetap benar
         sebelum Alpine hydrate, konsisten dengan prinsip progressive enhancement
         yang dipakai di resources/js/lib/motion.js. --}}
    <input
        type="hidden" name="{{ $name }}" value="{{ $selected }}" x-model="selected"
        @if($required) required @endif
        @if($disabledWhen) x-bind:disabled="{{ $disabledWhen }}" @endif
    >

    <button
        type="button"
        @if($id) id="{{ $id }}" @endif
        @click="open = !open"
        @if($disabledWhen) x-bind:disabled="{{ $disabledWhen }}" @endif
        class="focus-ring flex w-full items-center justify-between gap-2 rounded-lg border border-line bg-surface px-3 py-2 text-left text-sm text-ink transition-colors duration-150 disabled:cursor-not-allowed disabled:opacity-50 {{ $accentBorderHover }}"
        :class="open ? '{{ $accentRingOpen }}' : ''"
        aria-haspopup="listbox"
        :aria-expanded="open.toString()"
    >
        <span x-text="selectedLabel || {{ Illuminate\Support\Js::from($placeholder) }}" :class="selectedLabel ? 'text-ink' : 'text-subtle'" class="truncate"></span>
        <x-icon name="chevron-down" class="h-4 w-4 shrink-0 text-subtle transition-transform duration-200" x-bind:class="{ 'rotate-180': open }" />
    </button>

    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        @click.outside="open = false"
        role="listbox"
        class="absolute left-0 right-0 z-30 mt-2 max-h-60 origin-top overflow-y-auto rounded-2xl border border-line bg-surface p-1.5 shadow-dropdown"
    >
        @foreach ($options as $option)
            <button
                type="button"
                role="option"
                @click="selected = {{ Illuminate\Support\Js::from((string) $option['value']) }}; selectedLabel = {{ Illuminate\Support\Js::from($option['label']) }}; open = false"
                class="focus-ring flex w-full items-center justify-between gap-2 rounded-xl px-3 py-2 text-left text-sm transition-colors duration-150 hover:bg-page"
                :class="selected === {{ Illuminate\Support\Js::from((string) $option['value']) }} ? '{{ $accentSelectedBg }} font-medium' : 'text-ink'"
                :aria-selected="(selected === {{ Illuminate\Support\Js::from((string) $option['value']) }}).toString()"
            >
                <span class="truncate">{{ $option['label'] }}</span>
                <x-icon name="clipboard-check" class="h-4 w-4 shrink-0 {{ $accentCheck }}" x-show="selected === {{ Illuminate\Support\Js::from((string) $option['value']) }}" x-cloak />
            </button>
        @endforeach
    </div>
</div>
