<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-[#0B3478] border border-transparent rounded-lg font-medium text-sm text-white hover:bg-[#082659] focus:bg-[#082659] active:bg-[#061D45] focus:outline-none focus:ring-2 focus:ring-[#0B3478]/30 focus:ring-offset-1 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
