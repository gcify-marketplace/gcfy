@php
    // Seller-only management controls on the listing owner's own product.
    // TODO(security): this is render-only. The server must enforce role + ownership
    // on every edit, mark-as-sold, and delete request.
    $isLocal = app()->environment('local');
    $sellerMode = auth()->check() && (session('mode') === 'seller' || ($isLocal && request()->query('as') === 'seller'));
    $ownsListing = $viewerState === 'owner' || ($isLocal && request()->query('as') === 'seller' && (int) $product['id'] === 1);
    $canManageListing = $sellerMode && $ownsListing;
@endphp

<x-main-layout>
    <x-products.page-banner />
    <div class="max-w-7xl mx-auto px-4 py-8">
        {{-- Breadcrumb with Home and Product List links --}}
        <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
            <a href="{{ route('home') }}" class="hover:text-brand transition">Home</a>
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ route('products.index') }}" class="hover:text-brand transition">Marketplace</a>
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="font-medium text-gray-900">{{ $product['name'] }}</span>
        </nav>

        {{-- Product Overview --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden p-6" x-data="{ activeThumb: 0, qty: 1, images: @js(empty($product['images']) ? [] : array_fill(0, count($product['thumbnails']), $product['image'])) }">
            <div class="flex flex-col md:flex-row gap-8">
                <div class="w-full md:w-1/2 space-y-4">
                    @if (empty($product['images']))
                        <div class="aspect-square bg-gray-100 rounded-2xl flex items-center justify-center text-gray-400 text-sm">
                            No photo
                        </div>
                    @else
                        <div class="aspect-square bg-gray-100 rounded-2xl relative overflow-hidden group">
                            <img :src="images[activeThumb]"
                                 alt="{{ $product['name'] }}"
                                 loading="eager" decoding="async" fetchpriority="high"
                                 class="w-full h-full object-cover transition-opacity duration-300">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/5 transition-colors pointer-events-none"></div>
                        </div>
                        <div class="flex gap-3 overflow-x-auto pb-2 min-w-0 scrollbar-hide">
                            @foreach($product['thumbnails'] as $index => $thumb)
                                <button @click="activeThumb = {{ $index }}"
                                        :class="activeThumb === {{ $index }} ? 'border-brand border-2 shadow-sm' : 'border-gray-200 border hover:border-gray-300'"
                                        class="w-16 h-16 rounded-lg bg-gray-100 flex-shrink-0 overflow-hidden transition-all duration-200 relative">
                                    <div class="w-full h-full flex items-center justify-center">
                                        <span class="text-[8px] font-medium text-gray-400 uppercase">{{ $thumb }}</span>
                                    </div>
                                    <div x-show="activeThumb === {{ $index }}"
                                         class="absolute bottom-1 right-1 w-1 h-1 bg-brand rounded-full"></div>
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="w-full md:w-1/2 flex flex-col">
                    <h1 class="text-2xl font-bold text-gray-900 leading-tight mb-2">{{ $product['name'] }}</h1>
                    <div class="flex items-center gap-2 mb-4">
                        <span class="text-sm text-gray-500">Ratings: {{ $product['rating'] }}</span>
                        <x-ui.rating :value="$product['rating']" size="sm" />
                    </div>
                    <p class="text-gray-600 text-sm mb-6 leading-relaxed">{{ $product['description'] }}</p>
                    <div class="flex flex-wrap gap-2 mb-6">
                        <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs font-medium rounded-full border border-gray-200">{{ $product['tag'] }}</span>
                        <span class="px-2 py-1 bg-brand/10 text-brand text-xs font-bold rounded-full">{{ $product['availability'] }}</span>
                    </div>
                    <div class="mt-auto">
                        <div class="text-2xl font-bold text-gray-900 mb-4">Price: &#8369;{{ number_format($product['price'], 2) }}</div>
                        <div class="flex items-center gap-4 mb-6">
                            <span class="text-sm font-medium text-gray-700">Quantity:</span>
                            <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden">
                                <button @click="qty > 1 ? qty-- : null" class="px-3 py-1 bg-gray-50 hover:bg-gray-100 text-gray-600 border-r">-</button>
                                <span class="px-4 py-1 text-sm font-semibold w-12 text-center" x-text="qty"></span>
                                <button @click="qty++" class="px-3 py-1 bg-gray-50 hover:bg-gray-100 text-gray-600 border-l">+</button>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            @if ($canManageListing)
                                @include('components.products.cta-owner')
                            @elseif ($viewerState === 'guest')
                                @include('components.products.cta-guest')
                            @else
                                @include('components.products.cta-buyer')
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-8">
            {{-- Product Summary --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Product Summary</h2>
                <div class="space-y-3">
                    <div class="flex justify-between items-center py-2 border-b border-gray-50 last:border-0">
                        <span class="text-sm text-gray-500">Availability</span>
                        <span class="text-sm font-semibold text-gray-900">{{ $product['availability'] }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-50 last:border-0">
                        <span class="text-sm text-gray-500">Quantity Sold</span>
                        <span class="text-sm font-semibold text-gray-900">{{ $product['qty_sold'] }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-50 last:border-0">
                        <span class="text-sm text-gray-500">Product Rating</span>
                        <x-ui.rating :value="$product['rating']" size="sm" />
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-50 last:border-0">
                        <span class="text-sm text-gray-500">Rating Quantity</span>
                        <span class="text-sm font-semibold text-gray-900">{{ $product['rating_qty'] }}</span>
                    </div>
                </div>
            </div>

            {{-- Product Information --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Product Information</h2>
                <div class="space-y-3">
                    <div class="flex flex-col py-2 border-b border-gray-50 last:border-0">
                        <span class="text-xs text-gray-400 uppercase tracking-wider font-semibold">Product Name</span>
                        <span class="text-sm font-medium text-gray-900 mt-1">{{ $product['name'] }}</span>
                    </div>
                    <div class="flex flex-col py-2 border-b border-gray-50 last:border-0">
                        <span class="text-xs text-gray-400 uppercase tracking-wider font-semibold">Product Main Tag</span>
                        <span class="text-sm font-medium text-gray-900 mt-1">{{ $product['tag'] }}</span>
                    </div>
                    <div class="flex flex-col py-2 border-b border-gray-50 last:border-0">
                        <span class="text-xs text-gray-400 uppercase tracking-wider font-semibold">Product Price</span>
                        <span class="text-sm font-medium text-gray-900 mt-1">&#8369;{{ number_format($product['price'], 2) }}</span>
                    </div>
                    <div class="flex flex-col py-2 border-b border-gray-50 last:border-0">
                        <span class="text-xs text-gray-400 uppercase tracking-wider font-semibold">Product Description</span>
                        <span class="text-sm font-medium text-gray-900 mt-1">{{ $product['description'] }}</span>
                    </div>
                    <div class="flex flex-col py-2 border-b border-gray-50 last:border-0">
                        <span class="text-xs text-gray-400 uppercase tracking-wider font-semibold">Product Posted Date</span>
                        <span class="text-sm font-medium text-gray-900 mt-1">{{ $product['posted_date'] }}</span>
                    </div>
                </div>
            </div>
        </div>

        <x-products.meetup-location />

        {{-- Custom Seller Account Component to avoid external component issues --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mt-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-full bg-gray-200 flex-shrink-0 flex items-center justify-center text-[10px] text-gray-400">Avatar</div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">{{ $product['seller'] }}</h3>
                        <p class="text-sm text-gray-500">{{ $product['seller_title'] }}</p>
                        <div class="flex items-center gap-1 mt-1">
                            <span class="text-xs font-semibold text-gray-700">{{ $product['rating'] }}</span>
                            <x-ui.rating :value="$product['rating']" size="sm" />
                            <span class="text-xs text-gray-400 ml-1">({{ $product['seller_reviews'] }} Ratings)</span>
                        </div>
                    </div>
                </div>
                <a href="{{ route('profile.show', $seller['id'] ?? $product['seller_id']) }}" class="px-4 py-2 border border-gray-300 rounded-lg text-xs font-semibold text-gray-700 hover:bg-gray-50 transition">View Seller Profile</a>
            </div>
        </div>

        <x-products.reviews />

        <div class="mt-8">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Related products</h2>
            @if (empty($related))
                <x-ui.empty-state title="No related items" message="Nothing else in this category yet." />
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($related as $item)
                        <x-products.product-card :product="$item" />
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    @if ($canManageListing)
        <x-ui.confirm-dialog
            event="open-mark-sold"
            title="Mark this listing as sold?"
            message="Buyers will no longer be able to purchase it."
            confirm-label="Mark as sold"
        />
        <x-ui.confirm-dialog
            event="open-delete-listing"
            title="Delete this listing?"
            message="This can't be undone."
            confirm-label="Delete listing"
            :danger="true"
        />
        <x-products.listing-form-modal mode="edit" :listing="$product" :can-manage-listing="$canManageListing" />
    @endif
</x-main-layout>
