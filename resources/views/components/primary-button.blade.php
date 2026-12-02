<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#2e7d32] border border-transparent rounded-xl font-semibold text-sm text-white shadow-sm hover:bg-[#1b5e20] focus:bg-[#1b5e20] active:bg-[#1b5e20] focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2 disabled:opacity-50 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
