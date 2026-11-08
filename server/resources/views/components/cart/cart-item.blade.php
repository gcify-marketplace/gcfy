{{--
    Cart Item Row Component
    Usage: <x-cart.cart-item :item="$item" />
    Note: Interactivity is handled by the parent x-data object in cart.blade.php
--}}
@props(['item'])

<div
    x-show="!removed[{{ $item['id'] }}]"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 scale-100"
    x-transition:leave-end="opacity-0 scale-95"
    class="flex items-center gap-4 p-4 bg-white border-b border-gray-100 last:border-0"
>
    {{-- Selection Checkbox --}}
    <div class="flex-shrink-0">
        <input
            type="checkbox"
            x-model="selected[{{ $item['id'] }}]"
            class="w-5 h-5 rounded border-gray-300 text-brand focus:ring-brand cursor-pointer"
            aria-label="Select item"
        >
    </div>

    {{-- Product Image --}}
    <div class="flex-shrink-0 w-20 sm:w-24 aspect-square rounded-lg bg-gray-100 overflow-hidden border border-gray-100">
        @if($item['image'])
            <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
        @else
            <div class="w-full h-full flex items-center justify-center text-gray-300">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
        @endif
    </div>

    {{-- Product Details --}}
    <div class="flex-1 min-w-0">
        <div class="flex items-start justify-between gap-2">
            <div class="min-w-0">
                <h4 class="text-sm font-bold text-gray-900 truncate" title="{{ $item['name'] }}">
                    {{ $item['name'] }}
                </h4>
                <p class="text-xs text-gray-500 truncate">{{ $item['variation'] }}</p>
            </div>
            <span class="text-sm font-bold text-gray-900">
                ₱{{ number_format($item['price'], 2) }}
            </span>
        </div>

        <div class="flex items-center justify-between mt-2 gap-2">
            {{-- Shop Chip --}}
            <span class="px-2 py-0.5 bg-brand/10 text-brand text-[10px] font-bold rounded-full truncate max-w-[120px]">
                {{ $item['shop'] }}
            </span>

            {{-- Actions & Stepper --}}
            <div class="flex items-center gap-3">
                {{-- Wishlist Toggle --}}
                <button
                    @click="liked[{{ $item['id'] }}] = !liked[{{ $item['id'] }}]"
                    aria-label="Add to wishlist"
                    class="p-2 rounded-full hover:bg-gray-100 transition-colors"
                >
                    <svg class="w-5 h-5 transition-colors {{ $item['id'] == 1 ? 'text-red-500' : 'text-gray-400' }}"
                         :class="liked[{{ $item['id'] }}] ? 'text-red-500' : 'text-gray-400'"
                         fill="{{ $item['id'] == 1 ? 'currentColor' : 'none' }}"
                         :fill="liked[{{ $item['id'] }}] ? 'currentColor' : 'none'"
                         stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                </button>

                {{-- Remove Button --}}
                <button
                    @click="removed[{{ $item['id'] }}] = true"
                    aria-label="Remove item"
                    class="p-2 rounded-full hover:bg-red-50 text-gray-400 hover:text-red-500 transition-colors"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 0v-3a1 1 0 00-1-1H// ... truncated for brevity
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Quantity Stepper - Positioned right on sm+ --}}
    <div class="flex-shrink-0 sm:ml-4">
        {{-- We pass a computed property or a direct reference to the parent Alpine state --}}
        <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden w-fit bg-white shadow-sm h-[36px]">
            <button type="button" @click="qty[{{ $item['id'] }}] > 1 ? qty[{{ $item['id'] }}]-- : null" class="px-2 py-1 bg-gray-50 hover:bg-gray-100 text-gray-600 border-r border-gray-300 transition-colors w-8 flex items-center justify-center">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
            </button>
            <span class="px-3 py-1 text-xs font-semibold w-10 text-center text-gray-900 flex items-center justify-center" x-text="qty[{{ $item['id'] }}]"></span>
            <button type="button" @click="qty[{{ $item['id'] }}]++" class="px-2 py-1 bg-gray-50 hover:bg-gray-100 text-gray-600 border-l border-gray-300 transition-colors w-8 flex items-center justify-center">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            </button>
        </div>
    </div>
</div>
