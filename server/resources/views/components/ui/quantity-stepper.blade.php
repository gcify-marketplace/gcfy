{{--
    Quantity Stepper Component
    Usage: <x-ui.quantity-stepper x-model="item.qty" :max="10" />
    Bind this to an Alpine.js variable using x-model.
--}}
@props(['max' => null])

<div class="flex items-center border border-gray-300 rounded-lg overflow-hidden w-fit bg-white shadow-sm">
    {{-- Decrease button: decrements x-model value, minimum 1 --}}
    <button
        type="button"
        @click="$el.closest('[x-data]').__model_value > 1 ? $el.closest('[x-data]').__model_value-- : null"
        aria-label="Decrease quantity"
        class="px-3 py-2 bg-gray-50 hover:bg-gray-100 text-gray-600 border-r border-gray-300 transition-colors h-[44px] w-10 flex items-center justify-center"
    >
        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
    </button>

    {{-- Value display: reflects current x-model state --}}
    <span
        class="px-4 py-2 text-sm font-semibold w-12 text-center text-gray-900 h-[44px] flex items-center justify-center"
        x-text="$el.closest('[x-data]').__model_value"
    ></span>

    {{-- Increase button: increments x-model value, optional max limit --}}
    <button
        type="button"
        @click="$el.closest('[x-data]').__model_value++"
        aria-label="Increase quantity"
        class="px-3 py-2 bg-gray-50 hover:bg-gray-100 text-gray-600 border-l border-gray-300 transition-colors h-[44px] w-10 flex items-center justify-center"
    >
        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
    </button>
</div>
