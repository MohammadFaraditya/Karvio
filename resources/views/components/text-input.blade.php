@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-[#E2E8ED] focus:border-[#0B3478] focus:ring-[#0B3478]/20 rounded-lg text-sm text-[#1A2B3C] placeholder:text-[#5A6B85]/60']) }}>
