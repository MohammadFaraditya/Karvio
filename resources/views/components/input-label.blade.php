@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-xs uppercase tracking-wider text-[#5A6B85] mb-1']) }}>
    {{ $value ?? $slot }}
</label>
