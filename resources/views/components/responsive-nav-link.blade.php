@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-[#0B3478] text-start text-sm font-semibold text-[#0B3478] bg-[#EEF1F4] focus:outline-none transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-sm font-medium text-[#5A6B85] hover:text-[#0B3478] hover:bg-[#F7F9FA] hover:border-[#E2E8ED] focus:outline-none transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
