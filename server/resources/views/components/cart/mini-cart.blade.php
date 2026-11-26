{{--
    Navbar cart icon + mini-cart dropdown (logged-in users only).

    Shows the logged-in user's real cart (CartService). The server rejects guests and
    buying your own listing (CartService::add).

    Events:
      - window "cart-added" (detail: { id, item }) -> add/update the row, open the panel and highlight it
    Dismissal: toggle button, click outside, Escape, or the close button.
--}}
@props(['items' => null])

@php
    // Real cart lines for the logged-in user (carts + cart_items).
    $cartItems = collect($items ?? \App\Services\CartService::items(auth()->user()));
    $miniCartPayload = $cartItems->values()->all();
@endphp

<div
    x-data="miniCart(@js($miniCartPayload))"
    x-on:cart-added.window="highlight($event)"
    x-on:notifications-opened.window="open && close()"
    x-on:navbar-dropdown-opened.window="open && $event.detail !== $el && close()"
    class="relative"
>
    <button
        x-ref="cartBtn"
        type="button"
        :aria-label="count > 0 ? count + ' items in cart' : 'Cart'"
        aria-controls="mini-cart-panel"
        :aria-expanded="open"
        @click="toggle()"
        class="relative flex h-11 w-11 items-center justify-center rounded-full transition-colors hover:bg-white/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
    >
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
        <x-ui.badge x-show="count > 0" x-cloak x-text="badgeLabel" label="1" />
    </button>

    <div
        id="mini-cart-panel"
        role="dialog"
        aria-labelledby="mini-cart-title"
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-200 motion-reduce:transition-none"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150 motion-reduce:transition-none"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        @click.outside="!$refs.cartBtn.contains($event.target) && close()"
        @keydown.escape.window="close()"
        class="fixed inset-x-3 top-14 z-[60] mx-auto w-auto max-w-sm rounded-2xl border border-gray-200 bg-white text-gray-700 shadow-2xl sm:absolute sm:inset-x-auto sm:right-0 sm:mt-2 sm:w-96 sm:max-w-none"
    >
        <div class="flex max-h-[min(70dvh,28rem)] flex-col overflow-hidden">

            {{-- Header --}}
            <div class="flex items-center justify-between border-b border-gray-100 px-3 py-2.5">
                <div class="flex items-center gap-2">
                    <h2 id="mini-cart-title" class="text-sm font-bold text-gray-900">My Cart</h2>
                    <span class="text-xs font-medium text-gray-500" x-text="'(' + items.length + ')'"></span>
                </div>
                <button
                    x-ref="closeBtn"
                    type="button"
                    @click="close()"
                    aria-label="Close cart"
                    class="rounded-full p-1.5 text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Items --}}
            <template x-if="items.length === 0">
                <div class="flex flex-col items-center justify-center gap-3 px-6 py-10 text-center">
                    <svg class="h-10 w-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <p class="text-sm font-semibold text-gray-900">Your cart is empty</p>
                    <a href="{{ route('products.index') }}" class="rounded-lg bg-brand px-4 py-2 text-xs font-bold text-white transition-colors hover:bg-brand/90">Browse Products</a>
                </div>
            </template>

            <template x-if="items.length > 0">
                <div class="flex-1 divide-y divide-gray-100 overflow-y-auto">
                    <template x-for="item in recentItems" :key="item.id">
                        <div
                            data-mini-cart-item
                            class="flex items-center gap-3 px-3 py-2.5 transition-shadow"
                            :class="lastAdded === item.id ? 'bg-brand/5 ring-2 ring-inset ring-brand/40' : ''"
                        >
                            <img :src="item.image" :alt="item.name" width="44" height="44" loading="lazy" decoding="async" class="h-11 w-11 shrink-0 rounded-lg border border-gray-100 object-cover">
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-xs font-bold text-gray-900" x-text="item.name"></p>
                                <p class="truncate text-[10px] text-gray-500" x-text="item.shop"></p>
                                <p class="mt-0.5 text-[10px] font-medium text-gray-600"><span x-text="'Qty: ' + item.qty"></span></p>
                            </div>
                            <div class="flex shrink-0 flex-col items-end gap-1">
                                <span class="text-xs font-bold text-gray-900" x-text="'&#8369;' + Number(item.price).toLocaleString('en-PH', { minimumFractionDigits: 2 })"></span>
                                <button
                                    type="button"
                                    @click="removeItem(item.id)"
                                    :aria-label="'Remove ' + item.name + ' from cart'"
                                    class="rounded-full p-1 text-gray-400 transition-colors hover:bg-red-50 hover:text-red-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand"
                                >
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 0v-3a1 1 0 00-1-1H8a1 1 0 00-1 1v3m5 0h4"/></svg>
                                </button>
                            </div>
                        </div>
                    </template>
                    <div x-show="extraCount > 0" class="px-4 py-2 text-center text-[11px] font-medium text-gray-500">
                        <span x-text="'+' + extraCount + ' more item' + (extraCount === 1 ? '' : 's')"></span>
                    </div>
                </div>
            </template>

            {{-- Footer --}}
            <template x-if="items.length > 0">
                <div class="border-t border-gray-100 px-3 py-2.5">
                    <div class="flex items-center justify-between text-sm text-gray-600">
                        <span>Subtotal</span>
                        <span class="font-bold text-gray-900" x-text="'&#8369;' + subtotal.toLocaleString('en-PH', { minimumFractionDigits: 2 })"></span>
                    </div>
                    <a
                        href="{{ route('cart.index') }}"
                        class="mt-3 flex w-full items-center justify-center gap-2 rounded-xl bg-brand px-4 py-2 text-xs font-bold text-white transition-opacity hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2"
                    >
                        Open Full Cart
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </template>
        </div>
    </div>
</div>

