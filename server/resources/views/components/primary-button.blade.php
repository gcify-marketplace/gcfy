<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center min-h-[44px] px-6 py-3 text-base bg-brand border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:opacity-90 active:opacity-100 focus:outline-none focus:ring-2 focus:ring-brand focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>

