@props(['from', 'to'])

@php
    // Role Admin/Kasir pakai aksen hijau, role lain tetap brand biru-ungu -
    // konsisten dengan dropdown/select kustom lain.
    $isAdminRole = auth()->user()?->role === \App\Enums\Role::AdminKasir;
    $accentText = $isAdminRole ? 'text-admin' : 'text-brand';
    $accentBorderHover = $isAdminRole ? 'hover:border-admin/30' : 'hover:border-brand/30';
    $accentRingOpen = $isAdminRole ? 'border-admin ring-1 ring-admin' : 'border-brand ring-1 ring-brand';
    $accentSelectedBg = $isAdminRole ? 'bg-admin/10 text-admin' : 'bg-brand/10 text-brand';

    $today = \Illuminate\Support\Carbon::today();
    $presets = [
        ['label' => 'Hari Ini', 'from' => $today->format('Y-m-d'), 'to' => $today->format('Y-m-d')],
        ['label' => '7 Hari Terakhir', 'from' => $today->copy()->subDays(6)->format('Y-m-d'), 'to' => $today->format('Y-m-d')],
        ['label' => '30 Hari Terakhir', 'from' => $today->copy()->subDays(29)->format('Y-m-d'), 'to' => $today->format('Y-m-d')],
        ['label' => 'Bulan Ini', 'from' => $today->copy()->startOfMonth()->format('Y-m-d'), 'to' => $today->copy()->endOfMonth()->format('Y-m-d')],
    ];

    $fromKey = $from->format('Y-m-d');
    $toKey = $to->format('Y-m-d');
    $activePreset = collect($presets)->firstWhere(fn ($p) => $p['from'] === $fromKey && $p['to'] === $toKey);

    $baseUrl = url()->current();
@endphp

<div x-data="{ open: false }" x-on:keydown.escape.window="open = false" class="relative inline-block">
    <button
        type="button"
        @click="open = !open"
        class="focus-ring flex items-center gap-2 rounded-lg border border-line bg-surface px-3 py-2 text-sm text-ink shadow-dropdown transition-colors duration-150 {{ $accentBorderHover }}"
        :class="open ? '{{ $accentRingOpen }}' : ''"
        aria-haspopup="true"
        :aria-expanded="open.toString()"
    >
        <x-icon name="calendar" class="h-4 w-4 shrink-0 {{ $accentText }}" />
        <span class="font-medium">
            {{ $activePreset['label'] ?? ($from->format('d M Y') . ' – ' . $to->format('d M Y')) }}
        </span>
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
        class="absolute left-0 z-30 mt-2 w-72 origin-top-left rounded-2xl border border-line bg-surface shadow-dropdown"
    >
        <div class="overflow-hidden rounded-t-2xl p-1.5">
            @foreach ($presets as $preset)
                <a
                    href="{{ $baseUrl }}?from={{ $preset['from'] }}&to={{ $preset['to'] }}"
                    class="focus-ring flex items-center justify-between gap-2 rounded-xl px-3 py-2 text-sm transition-colors duration-150 {{ $activePreset && $activePreset['label'] === $preset['label'] ? "$accentSelectedBg font-medium" : 'text-ink hover:bg-page' }}"
                >
                    {{ $preset['label'] }}
                    @if ($activePreset && $activePreset['label'] === $preset['label'])
                        <x-icon name="clipboard-check" class="h-4 w-4 shrink-0 {{ $accentText }}" />
                    @endif
                </a>
            @endforeach
        </div>

        <div class="border-t border-line p-3">
            <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-subtle">Rentang Custom</p>
            <form method="GET" class="space-y-2">
                <div class="space-y-2">
                    <x-date-picker name="from" :value="$fromKey" label="Dari" />
                    <x-date-picker name="to" :value="$toKey" label="Sampai" />
                </div>
                <x-input-error :messages="$errors->get('from')" class="mt-1" />
                <x-input-error :messages="$errors->get('to')" class="mt-1" />
                <x-primary-button type="submit" class="w-full text-xs">Terapkan</x-primary-button>
            </form>
        </div>
    </div>
</div>
