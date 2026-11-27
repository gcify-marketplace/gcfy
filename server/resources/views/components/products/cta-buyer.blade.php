{{-- Add to Cart saves to the database (POST /cart/items). The server rejects guests (login required) and the listing owner (CartService::add). --}}
@php
    $soldOut = ((int) ($product['stock'] ?? 0)) < 1 || in_array($product['availability'] ?? 'In Stock', ['Sold', 'Out of Stock', 'Unavailable'], true);
@endphp
@if ($soldOut)
    <button
        type="button"
        disabled
        aria-disabled="true"
        class="w-full py-3 px-4 border-2 border-gray-200 text-gray-400 rounded-xl text-sm font-bold text-center cursor-not-allowed"
    >
        {{ ($product['availability'] ?? 'Sold') === 'Sold' ? 'Sold' : 'Out of stock' }}
    </button>
@else
    <button
        type="button"
        x-data="{ adding: false }"
        :disabled="adding"
        @click="adding = true; window.gcfyCart.add({{ (int) $product['id'] }}, Math.min(Math.max(1, qty), maxStock)).then((r) => $dispatch('cart-added', { id: r.item.id, item: r.item })).catch((e) => alert(e.message)).finally(() => adding = false)"
        class="w-full py-3 px-4 border-2 border-brand text-brand rounded-xl text-sm font-bold text-center hover:bg-brand hover:text-white transition-all duration-200 active:scale-95"
    >
        Add to Cart
    </button>
@endif
{{-- Buy Now: POST /buy-now/{id} adds the item and opens checkout with only this item selected. --}}
@unless ($soldOut)
<form method="POST" action="{{ route('buy-now', (int) $product['id']) }}" class="w-full" x-data="{ going: false }" @submit="going = true">
    @csrf
    <input type="hidden" name="quantity" :value="Math.min(Math.max(1, qty), maxStock)">
    <button type="submit" :disabled="going"
        class="w-full py-3 rounded-xl text-center bg-brand text-white font-bold hover:bg-brand/90 transition-all duration-200 shadow-sm hover:shadow-md active:scale-95 disabled:opacity-70">
        <span x-text="going ? 'Opening checkout…' : 'Buy Now'">Buy Now</span>
    </button>
</form>
@endunless
<button
    type="button"
    @click="window.dispatchEvent(new CustomEvent('open-chat', { detail: { store: {{ (int) ($product['store_id'] ?? 0) }}, product: {{ (int) $product['id'] }} } }))"
    class="w-full py-3 px-4 bg-gray-100 text-gray-700 rounded-xl text-sm font-semibold text-center hover:bg-gray-200 transition"
>
    Message Seller
</button>
<a href="#reviews" class="w-full py-3 rounded-xl border border-gray-300 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">Reviews</a>
{{-- Add to Cart saves (POST /cart/items); Message Seller opens the chat dock with this store (POST /messages/start). --}}
