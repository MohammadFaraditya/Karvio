<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-white border border-[#E2E8ED] rounded-lg font-medium text-sm text-[#0B3478] hover:bg-[#EEF1F4] focus:outline-none focus:ring-2 focus:ring-[#0B3478]/20 disabled:opacity-50 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
