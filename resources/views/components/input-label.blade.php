@props(['value', 'required' => false])

<label {{ $attributes->merge(['class' => 'mb-1.5 block text-sm font-medium text-ink']) }}>
    {{ $value ?? $slot }}
    @if ($required)
        <span class="text-danger">*</span>
    @endif
</label>
