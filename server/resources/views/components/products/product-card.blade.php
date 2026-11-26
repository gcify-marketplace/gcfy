@props(['product'])
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col group hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
    {{-- Image --}}
    <div class="relative aspect-square bg-gray-100 flex items-center justify-center overflow-hidden">
        @if(!empty($product['image']))
            <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" loading="lazy" decoding="async" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
        @else
            <img src="{{ asset('images/placeholder.svg') }}" alt="" class="w-1/2 opacity-40" aria-hidden="true">
        @endif

        {{-- Quick add: POST /cart/items (guests are sent to log in; owners see the server's message). --}}
        <button type="button" aria-label="Add {{ $product['name'] }} to cart" title="Add to cart"
            x-data="{ adding: false }" :disabled="adding"
            @click="@guest window.location.href = @js(route('login').'?redirect='.urlencode(route('products.show', $product['id']))) @else adding = true; window.gcfyCart.add({{ (int) $product['id'] }}).then((r) => $dispatch('cart-added', { id: r.item.id, item: r.item })).catch((e) => alert(e.message)).finally(() => adding = false) @endguest"
            class="absolute bottom-3 right-3 w-10 h-10 bg-brand text-white rounded-full shadow-lg flex items-center justify-center hover:scale-110 active:scale-95 transition transform">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        </button>
    </div>

    <div class="p-4 flex flex-col flex-1">
        {{-- Star Rating --}}
        <div class="flex items-center gap-1 mb-2">
            @for($i = 0; $i < 5; $i++)
                <svg class="w-3 h-3 {{ $i < ($product['rating'] ?? 0) ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.462a1 1 0 00.95-.69l1.07-3.292z"/></svg>
            @endfor
        </div>

        {{-- Product Info --}}
        <a href="{{ route('products.show', ['id' => $product['id']]) }}" class="block group">
            <h3 class="font-bold text-gray-900 group-hover:text-brand transition truncate">{{ $product['name'] }}</h3>
            <p class="text-xs text-gray-500 mt-1 line-clamp-2">{{ $product['description'] }}</p>
        </a>

        <div class="mt-3 flex items-center justify-between">
            <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-1 bg-brand/10 text-brand rounded">
                {{ $product['tag'] }}
            </span>
            <span class="text-sm font-bold text-gray-900">&#8369;{{ number_format($product['price'], 2) }}</span>
        </div>

        {{-- Divider --}}
        <div class="my-4 border-t border-gray-100"></div>

        {{-- Seller Info --}}
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-gray-200 flex-shrink-0 overflow-hidden">
                <span class="text-[10px] font-bold text-gray-500 flex items-center justify-center h-full" aria-hidden="true">{{ mb_strtoupper(mb_substr($product['seller'] ?? '?', 0, 1)) }}</span>
            </div>
            <span class="text-xs font-medium text-gray-600 truncate">{{ $product['seller'] }}</span>
        </div>
    </div>
</div>
