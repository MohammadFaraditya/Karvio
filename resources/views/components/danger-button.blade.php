<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-[#DC4B33] border border-transparent rounded-lg font-medium text-sm text-white hover:bg-[#c03d27] active:bg-[#a93320] focus:outline-none focus:ring-2 focus:ring-[#DC4B33]/30 focus:ring-offset-1 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
