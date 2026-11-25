{{--
    Cart Suggestion Card
    Usage: <x-cart.suggestion-card id="9" :image="$p['image']" :name="$p['name']" :price="$p['price']" :href="'/products/'.$p['id']" cta="add" />
    cta: 'add' (POST /cart/items, then reload the cart) | 'view' (link to the product page)
--}}
@props(['image' => null, 'name' => null, 'price' => null, 'cta' => 'add', 'href' => null, 'id' => null])

<div class="bg-white rounded-xl border border-gray-100 p-3 shadow-sm hover:shadow-md transition-all duration-200 group">
    <div class="aspect-square rounded-lg bg-gray-100 overflow-hidden mb-3 relative">
        @if($image)
            <img src="{{ $image }}" alt="{{ $name }}" width="200" height="200" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
        @else
            <div class="w-full h-full flex items-center justify-center text-gray-300">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
        @endif
    </div>

    <div class="space-y-1">
        <p class="text-xs font-semibold text-gray-900 truncate" title="{{ $name }}">
            {{ $name }}
        </p>
        <p class="text-xs font-bold text-brand">
            &#8369;{{ number_format($price, 2) }}
        </p>
    </div>

    @if ($cta === 'view')
        <a href="{{ $href ?? '#' }}" class="mt-3 block w-full py-2 text-center border border-brand text-brand rounded-lg text-[10px] font-bold uppercase tracking-wider hover:bg-brand hover:text-white transition-colors duration-200">
            View
        </a>
    @else
        {{-- Saves to the cart (POST /cart/items); the page reloads so the new line shows in the list. --}}
        <button
            type="button"
            x-data="{ adding: false }"
            :disabled="adding"
            @click="adding = true; window.gcfyCart.add({{ (int) $id }}).then((r) => { $dispatch('cart-added', { id: r.item.id, item: r.item }); window.location.reload(); }).catch((e) => { adding = false; $dispatch('toast', { message: e.message }); })"
            class="mt-3 w-full py-2 bg-brand/10 text-brand rounded-lg text-[10px] font-bold uppercase tracking-wider hover:bg-brand hover:text-white transition-colors duration-200"
        >
            Add to Cart
        </button>
    @endif
</div>
