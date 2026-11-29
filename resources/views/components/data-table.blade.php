@props(['headers' => [], 'empty' => false, 'emptyTitle' => null, 'emptyDescription' => null])

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-line bg-surface shadow-card']) }}>
    @isset($toolbar)
        <div class="flex flex-col gap-3 border-b border-line p-4 sm:flex-row sm:items-center sm:justify-between">
            {{ $toolbar }}
        </div>
    @endisset

    @if ($empty)
        <x-empty-state variant="empty" :title="$emptyTitle" :description="$emptyDescription">
            @isset($emptyAction)
                {{ $emptyAction }}
            @endisset
        </x-empty-state>
    @else
        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] text-left text-sm">
                <thead class="bg-page text-xs font-medium uppercase tracking-wide text-subtle">
                    <tr>
                        @foreach ($headers as $header)
                            @php
                                // Header boleh string biasa (rata kiri, default) atau array
                                // ['label' => ..., 'align' => 'left'|'center'|'right'] untuk
                                // kolom seperti "Aksi" yang isinya rata tengah/kanan.
                                $headerLabel = is_array($header) ? ($header['label'] ?? '') : $header;
                                $headerAlign = is_array($header) ? ($header['align'] ?? 'left') : 'left';
                                $headerAlignClass = match ($headerAlign) {
                                    'center' => 'text-center',
                                    'right' => 'text-right',
                                    default => 'text-left',
                                };
                            @endphp
                            <th scope="col" class="whitespace-nowrap px-4 py-3 {{ $headerAlignClass }}">{{ $headerLabel }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-line [&>tr]:transition-colors [&>tr]:duration-150 [&>tr:nth-child(even)]:bg-page/40 [&>tr:hover]:bg-brand/[0.05]">
                    {{ $slot }}
                </tbody>
            </table>
        </div>

        @isset($pagination)
            <div class="border-t border-line px-4 py-3">
                {{ $pagination }}
            </div>
        @endisset
    @endif
</div>
