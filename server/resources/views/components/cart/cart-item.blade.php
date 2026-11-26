{{--
    Cart Item Row Component
    Usage: <x-cart.cart-item :item="$item" />
    Note: Interactivity is handled by the parent x-data object in cart/index.blade.php
    TODO(backend): server-side stock checks; sellers cannot add their own listing; removing/qty changes must be authorized per user.
--}}
@props(['item'])

@php
    $sold = ($item['availability'] ?? 'available') !== 'available';
    $lowStock = ! $sold && isset($item['stock']) && $item['stock'] > 0 && $item['stock'] <= 3;
@endphp

<div
    x-show="!removed[{{ $item['id'] }}]"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="flex gap-3 p-4 bg-white border-b border-gray-100 last:border-0 {{ $sold ? 'opacity-60' : '' }}"
    @if($sold) aria-disabled="true" @endif
>
    {{-- Selection Checkbox --}}
    <div class="flex-shrink-0 self-center">
        <input
            type="checkbox"
            x-model="selected[{{ $item['id'] }}]"
            :disabled="{{ $sold ? 'true' : 'false' }}"
            class="w-5 h-5 rounded border-gray-300 text-brand focus:ring-brand {{ $sold ? 'cursor-not-allowed' : 'cursor-pointer' }}"
            aria-label="Select {{ $item['name'] }}"
        >
    </div>

    {{-- Product Image --}}
    <div class="flex-shrink-0 w-20 sm:w-24 aspect-square rounded-lg bg-gray-100 overflow-hidden border border-gray-100 self-center">
        @if($item['image'])
            <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" width="96" height="96" loading="lazy" decoding="async" class="w-full h-full object-cover">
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
                @if(! empty($item['variation']))
                    <p class="text-xs text-gray-500 truncate">{{ $item['variation'] }}</p>
                @endif
                <p class="text-sm font-bold text-gray-900 mt-0.5">&#8369;{{ number_format($item['price'], 2) }}</p>
            </div>
            <div class="flex items-center gap-1 flex-shrink-0">
                {{-- Wishlist Toggle --}}
                <button
                    type="button"
                    @click="window.gcfyApi.send('POST', '/wishlist/{{ $item['product_id'] ?? 0 }}').then((res) => { liked[{{ $item['id'] }}] = res.saved; $dispatch('toast', { message: res.message }); }).catch((e) => $dispatch('toast', { message: e.message }))"
                    :disabled="{{ $sold ? 'true' : 'false' }}"
                    :aria-label="liked[{{ $item['id'] }}] ? 'Remove from wishlist' : 'Add to wishlist'"
                    :aria-pressed="liked[{{ $item['id'] }}]"
                    class="p-2 rounded-full transition-colors {{ $sold ? 'text-gray-300 cursor-not-allowed' : 'hover:bg-gray-100 text-gray-400' }}"
                >
                    <svg class="w-5 h-5 transition-colors"
                         :class="liked[{{ $item['id'] }}] ? 'text-red-500' : 'text-gray-400'"
                         :fill="liked[{{ $item['id'] }}] ? 'currentColor' : 'none'"
                         stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                </button>

                {{-- Remove Button --}}
                <button
                    type="button"
                    @click="removeLine({{ $item['id'] }})"
                    aria-label="Remove {{ $item['name'] }}"
                    class="p-2 rounded-full hover:bg-red-50 text-gray-400 hover:text-red-500 transition-colors"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 0V5a1 1 0 011-1h2a1 1 0 011 1v2m0 0h4"/></svg>
                </button>
            </div>
        </div>

        <div class="flex items-end justify-between gap-3 mt-2">
            <div class="min-w-0 space-y-1">
                {{-- Delivery note (only for items that offer delivery) --}}
                @if($item['delivery'] ?? false)
                    {{-- TODO(manual): delivery rules undecided; show only for sellers who offer campus delivery. --}}
                    <p class="flex items-center gap-1 text-[11px] font-medium text-brand">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8a1 1 0 011-1h9a3 3 0 013 3v6m0 0a2 2 0 100 4 2 2 0 000-4m-9 0a2 2 0 100 4 2 2 0 000-4m13 3h1a2 2 0 002-2v-3a2 2 0 00-2-2h-3"/></svg>
                        Delivery available
                    </p>
                @endif

                {{-- Low stock / availability --}}
                @if ($sold)
                    <p class="text-[11px] font-semibold text-red-600">No longer available</p>
                @elseif ($lowStock)
                    <p class="text-[11px] font-semibold text-orange-600">Only {{ $item['stock'] }} left</p>
                @endif
            </div>

            {{-- Quantity Stepper --}}
            <div class="flex-shrink-0">
                @if ($sold)
                    <span class="inline-flex h-9 items-center rounded-lg border border-gray-200 px-3 text-xs font-semibold text-gray-400">Sold out</span>
                @else
                    <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden h-[36px] w-fit bg-white shadow-sm">
                        <button type="button" @click="decreaseQty({{ $item['id'] }})" class="px-2 py-1 bg-gray-50 hover:bg-gray-100 text-gray-600 border-r border-gray-300 transition-colors w-8 flex items-center justify-center" aria-label="Decrease quantity of {{ $item['name'] }}">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                        </button>
                        <span class="px-3 py-1 text-xs font-semibold w-10 text-center text-gray-900 flex items-center justify-center" x-text="qty[{{ $item['id'] }}]"></span>
                        <button type="button" @click="increaseQty({{ $item['id'] }}, {{ (int) $item['stock'] }})" class="px-2 py-1 bg-gray-50 hover:bg-gray-100 text-gray-600 border-l border-gray-300 transition-colors w-8 flex items-center justify-center disabled:opacity-40" aria-label="Increase quantity of {{ $item['name'] }}" :disabled="qty[{{ $item['id'] }}] >= {{ (int) $item['stock'] }}">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
