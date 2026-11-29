@props(['name', 'value' => null, 'label' => null, 'size' => 'sm', 'required' => false, 'id' => null])

@php
    // Role Admin/Kasir pakai aksen hijau, role lain tetap brand biru-ungu -
    // konsisten dengan dropdown/select kustom lain.
    $isAdminRole = auth()->user()?->role === \App\Enums\Role::AdminKasir;
    $accentGradient = $isAdminRole ? 'bg-gradient-admin' : 'bg-gradient-primary';
    $accentRing = $isAdminRole ? 'ring-admin' : 'ring-brand';
    $accentText = $isAdminRole ? 'text-admin' : 'text-brand';
    $accentBorderHover = $isAdminRole ? 'hover:border-admin/30' : 'hover:border-brand/30';
    $accentRingOpen = $isAdminRole ? 'border-admin ring-1 ring-admin' : 'border-brand ring-1 ring-brand';

    // size="md" dipakai saat date-picker jadi field form biasa (disandingkan
    // dengan x-text-input/x-select-dropdown lain yang pakai bg-surface+text-sm);
    // size="sm" (default) tetap gaya ringkas untuk filter laporan.
    $triggerSizeClass = $size === 'md' ? 'bg-surface px-3 py-2 text-sm' : 'bg-page px-3 py-1.5 text-xs';
@endphp

<div
    x-data="datePicker({{ \Illuminate\Support\Js::from($value) }})"
    x-on:keydown.escape.window="open = false"
    class="relative"
>
    <input type="hidden" name="{{ $name }}" x-model="selected" @if($required) required @endif>

    @if ($label)
        <label class="mb-1 block text-xs text-subtle">{{ $label }}</label>
    @endif

    <button
        type="button"
        @if($id) id="{{ $id }}" @endif
        @click="
            if (! open) {
                const rect = $el.getBoundingClientRect();
                const panelHeight = 360;
                dropUp = (window.innerHeight - rect.bottom) < panelHeight && rect.top > (window.innerHeight - rect.bottom);
            }
            open = ! open
        "
        class="focus-ring flex w-full items-center gap-2 rounded-lg border border-line text-left text-ink transition-colors duration-150 {{ $triggerSizeClass }} {{ $accentBorderHover }}"
        :class="open ? '{{ $accentRingOpen }}' : ''"
        aria-haspopup="true"
        :aria-expanded="open.toString()"
    >
        <x-icon name="calendar" class="{{ $size === 'md' ? 'h-4 w-4' : 'h-3.5 w-3.5' }} shrink-0 text-subtle" />
        <span x-text="formatSelected()" class="truncate"></span>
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
        class="absolute left-0 z-40 w-72 overflow-hidden rounded-2xl border border-line bg-surface p-3 shadow-dropdown"
        :class="dropUp ? 'bottom-full mb-2 origin-bottom-left' : 'top-full mt-2 origin-top-left'"
    >
        {{-- Header: navigasi bulan --}}
        <div class="mb-2 flex items-center justify-between">
            <button
                type="button"
                @click="prevMonth()"
                class="focus-ring flex h-7 w-7 items-center justify-center rounded-lg text-subtle transition-colors hover:bg-page hover:text-ink"
                aria-label="Bulan sebelumnya"
            >
                <x-icon name="chevron-left" class="h-4 w-4" />
            </button>
            <span class="text-sm font-semibold text-ink" x-text="monthLabel"></span>
            <button
                type="button"
                @click="nextMonth()"
                class="focus-ring flex h-7 w-7 items-center justify-center rounded-lg text-subtle transition-colors hover:bg-page hover:text-ink"
                aria-label="Bulan berikutnya"
            >
                <x-icon name="chevron-right" class="h-4 w-4" />
            </button>
        </div>

        {{-- Label hari --}}
        <div class="grid grid-cols-7 gap-1 text-center text-[11px] font-medium uppercase tracking-wide text-subtle/70">
            <template x-for="d in weekDays" :key="d">
                <span x-text="d"></span>
            </template>
        </div>

        {{-- Grid tanggal --}}
        <div class="mt-1 grid grid-cols-7 gap-1">
            <template x-for="(cell, idx) in days" :key="idx">
                <button
                    type="button"
                    :disabled="!cell.dateStr"
                    @click="select(cell.dateStr)"
                    class="flex h-8 w-8 items-center justify-center rounded-lg text-sm transition-colors duration-150 disabled:cursor-default"
                    :class="{
                        'text-line': !cell.dateStr,
                        'text-ink hover:bg-page': cell.dateStr && selected !== cell.dateStr,
                        '{{ $accentGradient }} text-white font-semibold shadow-glow-sm': cell.dateStr && selected === cell.dateStr,
                        'ring-1 {{ $accentRing }}': cell.dateStr && isToday(cell.dateStr) && selected !== cell.dateStr,
                    }"
                    x-text="cell.day"
                ></button>
            </template>
        </div>

        {{-- Aksi cepat --}}
        <div class="mt-2 flex items-center justify-between border-t border-line pt-2">
            <button type="button" @click="clear()" class="focus-ring rounded px-1.5 py-1 text-xs font-medium text-subtle hover:text-ink">
                Hapus
            </button>
            <button type="button" @click="goToday()" class="focus-ring rounded px-1.5 py-1 text-xs font-semibold {{ $accentText }}">
                Hari Ini
            </button>
        </div>
    </div>
</div>
