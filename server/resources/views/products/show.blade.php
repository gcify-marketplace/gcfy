@php
    // Seller-only management controls on the listing owner's own product.
    // TODO(security): this is render-only. The server must enforce role + ownership
    // on every edit, mark-as-sold, and delete request.
    $canUseDevOverride = \App\Models\User::devOverrideAllowed(auth()->user());
    $asSeller = $canUseDevOverride && request()->query('as') === 'seller';
    $sellerMode = auth()->check() && (session('mode') === 'seller' || $asSeller);
    $ownsListing = $viewerState === 'owner' || ($asSeller && (int) $product['id'] === 1);
    $canManageListing = $sellerMode && $ownsListing;
    // Real thumbnail sources for the gallery: repeat the product image once per thumbnail slot (fallback: placeholder).
    $thumbImages = empty($product['images']) ? [] : array_fill(0, count($product['thumbnails']), $product['image']);
    // Partner vendors (owner user_type = vendor, ProductPresenter::seller) have a vendor storefront;
    // student sellers have a personal profile.
    $sellerId = $seller['id'] ?? $product['seller_id'];
    $sellerProfileUrl = ($seller['status'] ?? null) === 'Partner Vendor' ? route('vendor.show', $sellerId) : route('profile.show', $sellerId);
    $maxStock = max(0, (int) ($product['stock'] ?? 0));
@endphp

<x-main-layout>
    <div class="max-w-7xl mx-auto px-4 py-6">
        @if (session('error'))
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800" role="alert">{{ session('error') }}</div>
        @endif
        @if (session('status'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800" role="status">{{ session('status') }}</div>
        @endif
        {{-- Breadcrumb with Home and Product List links --}}
        <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
            <a href="{{ route('home') }}" class="hover:text-brand transition">Home</a>
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ route('products.index') }}" class="hover:text-brand transition">Marketplace</a>
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="font-medium text-gray-900">{{ $product['name'] }}</span>
        </nav>

        {{-- Product Overview --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden p-6" x-data="{ activeThumb: 0, maxStock: {{ $maxStock }}, qty: {{ $maxStock > 0 ? 1 : 0 }}, images: @js($thumbImages) }">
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
                        </div>
                        <div class="flex gap-3 overflow-x-auto pb-2 min-w-0 scrollbar-hide">
                            @foreach($product['thumbnails'] as $index => $thumb)
                                <button @click="activeThumb = {{ $index }}"
                                        :class="activeThumb === {{ $index }} ? 'border-brand border-2 shadow-sm' : 'border-gray-200 border hover:border-gray-300'"
                                        class="w-16 h-16 rounded-lg bg-gray-100 flex-shrink-0 overflow-hidden transition-all duration-200 motion-reduce:transition-none relative focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand"
                                        aria-label="View image {{ $index + 1 }}">
                                    <img src="{{ $thumbImages[$index] ?? '/images/placeholder.svg' }}"
                                         alt="{{ $product['name'] }} thumbnail {{ $index + 1 }}"
                                         loading="lazy" decoding="async"
                                         onerror="this.onerror=null;this.src='/images/placeholder.svg'"
                                         class="w-full h-full object-cover">
                                    <div x-show="activeThumb === {{ $index }}"
                                         class="absolute bottom-1 right-1 w-1.5 h-1.5 bg-brand rounded-full"></div>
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
                    <p class="text-3xl font-black text-brand mb-4">&#8369;{{ number_format($product['price'], 2) }}
                        @isset($product['original_price'])
                            <span class="ml-2 align-middle text-base font-semibold text-gray-400 line-through">&#8369;{{ number_format($product['original_price'], 2) }}</span>
                            <span class="ml-1 align-middle rounded-full bg-red-50 px-2 py-0.5 text-xs font-bold text-red-600">-{{ rtrim(rtrim(number_format($product['discount_percent'], 2), '0'), '.') }}%</span>
                        @endisset
                    </p>
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs font-medium rounded-full border border-gray-200">{{ $product['tag'] }}</span>
                        <span class="px-2 py-1 bg-brand/10 text-brand text-xs font-bold rounded-full">{{ $product['availability'] }}</span>
                    </div>
                    <p class="text-gray-600 text-sm mb-6 leading-relaxed">{{ $product['description'] }}</p>
                    <div class="mt-auto">
                        <div class="flex flex-wrap items-center gap-3 mb-6">
                            <span class="text-sm font-medium text-gray-700">Quantity:</span>
                            <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden {{ $maxStock === 0 ? 'opacity-60' : '' }}">
                                <button type="button"
                                        @click="qty > 1 ? qty-- : null"
                                        :disabled="qty <= 1 || maxStock === 0"
                                        aria-label="Decrease quantity"
                                        class="px-3 py-1 bg-gray-50 hover:bg-gray-100 text-gray-600 border-r transition disabled:opacity-40 disabled:cursor-not-allowed">-</button>
                                <span class="px-4 py-1 text-sm font-semibold w-12 text-center" x-text="qty"></span>
                                <button type="button"
                                        @click="qty < maxStock ? qty++ : null"
                                        :disabled="qty >= maxStock || maxStock === 0"
                                        aria-label="Increase quantity"
                                        class="px-3 py-1 bg-gray-50 hover:bg-gray-100 text-gray-600 border-l transition disabled:opacity-40 disabled:cursor-not-allowed">+</button>
                            </div>
                            <span class="text-xs font-medium {{ $maxStock > 0 ? 'text-gray-500' : 'text-red-600' }}">
                                {{ $maxStock > 0 ? $maxStock.' available' : 'Out of stock' }}
                            </span>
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

        {{-- Product Details (summary + information merged; name, price and description live in the buy box, not repeated here) --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mt-8">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Product Details</h2>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-4">
                <div class="flex justify-between sm:block border-b border-gray-50 pb-2">
                    <dt class="text-sm text-gray-500">Availability</dt>
                    <dd class="text-sm font-semibold text-gray-900">{{ $product['availability'] }}</dd>
                </div>
                <div class="flex justify-between sm:block border-b border-gray-50 pb-2">
                    <dt class="text-sm text-gray-500">Quantity Sold</dt>
                    <dd class="text-sm font-semibold text-gray-900">{{ $product['qty_sold'] }}</dd>
                </div>
                <div class="flex justify-between sm:block border-b border-gray-50 pb-2">
                    <dt class="text-sm text-gray-500">Product Rating</dt>
                    <dd class="flex items-center gap-2">
                        <x-ui.rating :value="$product['rating']" size="sm" />
                        <span class="text-sm font-semibold text-gray-900">{{ $product['rating_qty'] }}</span>
                    </dd>
                </div>
                <div class="flex justify-between sm:block border-b border-gray-50 pb-2">
                    <dt class="text-sm text-gray-500">Product Tag</dt>
                    <dd class="text-sm font-semibold text-gray-900">{{ $product['tag'] }}</dd>
                </div>
                <div class="flex justify-between sm:block border-b border-gray-50 pb-2 sm:col-span-2">
                    <dt class="text-sm text-gray-500">Posted</dt>
                    <dd class="text-sm font-semibold text-gray-900">{{ $product['posted_date'] }}</dd>
                </div>
            </dl>
        </div>

        <x-products.meetup-location />

        {{-- Seller card --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mt-8">
            <div class="flex items-center justify-between gap-4 flex-wrap">
                <div class="flex items-center gap-4 min-w-0">
                    @php
                        $sellerName = $product['seller'] ?? 'GCfy Seller';
                        $sellerInitials = collect(preg_split('/\s+/', trim($sellerName)))
                            ->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
                    @endphp
                    <div class="w-16 h-16 rounded-full bg-brand/10 text-brand flex-shrink-0 flex items-center justify-center text-lg font-bold" aria-hidden="true">{{ $sellerInitials }}</div>
                    <div class="min-w-0">
                        <h3 class="text-lg font-bold text-gray-900 truncate">{{ $sellerName }}</h3>
                        <p class="text-sm text-gray-500">{{ $product['seller_title'] }}</p>
                        <div class="flex items-center gap-1 mt-1">
                            <span class="text-xs font-semibold text-gray-700">{{ $product['rating'] }}</span>
                            <x-ui.rating :value="$product['rating']" size="sm" />
                            <span class="text-xs text-gray-400 ml-1">({{ $product['seller_reviews'] }} Ratings)</span>
                        </div>
                    </div>
                </div>
                <a href="{{ $sellerProfileUrl }}" class="inline-flex items-center min-h-[44px] px-5 border border-brand text-brand rounded-lg text-xs font-bold hover:bg-brand hover:text-white transition-colors duration-200 active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2">View Seller Profile</a>
            </div>
        </div>

        <x-products.reviews :summary="$reviewSummary" :reviews="$reviewList" :eligibility="$reviewEligibility" :product-id="$product['id']" />

        <div class="mt-8">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Related products</h2>
            @if (empty($related))
                <x-ui.empty-state title="No related items" message="Nothing else in this category yet." />
            @else
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                    @foreach ($related as $item)
                        <x-products.product-card :product="$item" />
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    @if ($canManageListing)
        {{-- Mark as sold / Delete (= archive): PATCH /listings/{id}/status (ListingController, owner only). --}}
        <form id="listing-mark-sold" method="POST" action="{{ route('listings.status', $product['id']) }}" class="hidden">@csrf @method('PATCH')<input type="hidden" name="status" value="sold"></form>
        <form id="listing-archive" method="POST" action="{{ route('listings.status', $product['id']) }}" class="hidden">@csrf @method('PATCH')<input type="hidden" name="status" value="archived"></form>
        <div x-data="{}"
             x-on:open-mark-sold-confirmed.window="document.getElementById('listing-mark-sold').submit()"
             x-on:open-delete-listing-confirmed.window="document.getElementById('listing-archive').submit()"
             class="contents">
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
        </div>
        <x-seller.toast />
        <x-products.listing-form-modal mode="edit" :listing="$product" :can-manage-listing="$canManageListing" />

        {{-- The two confirm dialogs above submit these (ListingController@updateStatus). "Delete" archives the
             listing: past orders still point to it (ON DELETE RESTRICT), so the row is kept. --}}
        @foreach (['open-mark-sold' => 'sold', 'open-delete-listing' => 'archived'] as $confirmEvent => $newStatus)
            <form method="POST" action="{{ route('listings.status', $product['id']) }}" class="hidden"
                  x-data x-on:{{ $confirmEvent }}-confirmed.window="$el.submit()">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="{{ $newStatus }}">
            </form>
        @endforeach
    @endif
</x-main-layout>
