@php
    $vendorCategories = \App\Support\Mock\MockVendors::VENDOR_CATEGORIES;
    $productCategories = \App\Support\Mock\MockVendors::PRODUCT_CATEGORIES;
    $conditions = \App\Support\Mock\MockVendors::PRODUCT_CONDITIONS;
    $locations = \App\Support\Mock\MockVendors::VENDOR_LOCATIONS;
    $vendorsById = collect(\App\Support\Mock\MockVendors::all())
        ->mapWithKeys(fn ($v) => [(string) $v['id'] => ['name' => $v['name'], 'logo' => $v['logo']]])
        ->all();
@endphp

<x-main-layout>
    <div x-data="vendorProductsPage(@js($products), @js($vendorsById), @js($ownedVendorId), @js(auth()->check()), @js(auth()->id()))"
         data-owned-vendor="{{ $ownedVendorId ?? '' }}"
         class="mx-auto w-full max-w-7xl space-y-6 px-4 py-6 sm:px-6 sm:py-8">

        {{-- Hero banner placeholder (pending real asset); do not replace without team approval --}}
        <div class="h-40 w-full overflow-hidden rounded-3xl bg-gray-200 sm:h-56 lg:h-64">
            {{-- TODO(manual): Vendor Products banner - see docs/frontend-placeholders.md --}}
            <img src="{{ asset('images/productList/productListBanner.jpg') }}" alt="Vendor promotions banner"
                 class="h-full w-full object-cover" loading="eager" fetchpriority="high" decoding="async"
                 onerror="this.onerror=null; this.remove();">
        </div>

        {{-- Vendor category cards --}}
        <section aria-label="Vendor categories">
            <h2 class="mb-4 text-2xl font-black tracking-tight text-gray-900">Vendor Categories</h2>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:grid-cols-3 md:gap-6">
                @foreach($vendorCategories as $cat)
                    <button type="button"
                            @click="applyVendorCategory('{{ $cat['slug'] }}')"
                            :aria-pressed="activeVendorCategory === '{{ $cat['slug'] }}'"
                            :class="activeVendorCategory === '{{ $cat['slug'] }}' ? 'border-transparent ring-2 ring-brand ring-offset-2' : 'border-gray-200'"
                            class="group relative overflow-hidden rounded-2xl border bg-white text-left shadow-sm transition duration-200 ease-out hover:-translate-y-1 hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">
                        <div class="relative aspect-[16/9] overflow-hidden bg-gray-100">
                            <img src="{{ asset($cat['image']) }}" alt="{{ $cat['label'] }}" width="800" height="450"
                                 loading="lazy" decoding="async"
                                 class="h-full w-full object-cover transition-transform duration-200 ease-out group-hover:scale-105"
                                 onerror="this.onerror=null; this.remove();">
                        </div>
                        <div class="flex items-start justify-between gap-3 p-4 sm:p-5">
                            <span class="min-w-0">
                                <span class="block font-bold text-gray-900 transition-colors group-hover:text-brand">{{ $cat['label'] }}</span>
                                <span class="mt-1 block text-xs leading-relaxed text-gray-500">{{ $cat['subtitle'] }}</span>
                            </span>
                            <svg :class="activeVendorCategory === '{{ $cat['slug'] }}' ? 'translate-x-1 text-brand' : 'text-gray-400'"
                                 class="h-6 w-6 shrink-0 transition duration-200 ease-out group-hover:translate-x-1"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
                        </div>
                    </button>
                @endforeach
            </div>
        </section>

        {{-- Vendor Offers --}}
        <section id="vendor-offers" aria-label="Vendor offers" class="scroll-mt-24">
            <h2 class="mb-4 scroll-mt-24 text-2xl font-black tracking-tight text-gray-900">Vendor Offers</h2>

            {{-- Toolbar --}}
            <div class="mb-6 flex flex-col gap-3 sm:flex-row">
                <label class="relative flex-1">
                    <span class="sr-only">Search products</span>
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </span>
                    <input type="search" x-model.debounce.250ms="searchQuery" placeholder="Search printing, uniform, college merch or services"
                           class="h-12 w-full rounded-xl border border-gray-200 bg-white pl-10 pr-4 text-sm outline-none transition focus:border-brand focus:ring-2 focus:ring-brand/40">
                </label>
                <label class="sm:w-64">
                    <span class="sr-only">Sort results</span>
                    <select x-model="sortBy" class="h-12 w-full cursor-pointer appearance-none rounded-xl border border-gray-200 bg-white px-4 text-sm font-medium outline-none transition focus:border-brand focus:ring-2 focus:ring-brand/40">
                        <option value="popular">Sort: Most Popular</option>
                        <option value="newest">Sort: Newest</option>
                        <option value="rated">Sort: Top Rated</option>
                    </select>
                </label>
            </div>

            <div class="flex flex-col gap-6 lg:flex-row lg:gap-8">
                {{-- Sidebar: white rounded card --}}
                <aside class="w-full lg:w-64 lg:shrink-0">
                    <button type="button" data-filter-trigger @click="openFilterPanel()"
                            class="mb-4 flex w-full items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white py-3 text-sm font-bold text-gray-800 transition hover:bg-gray-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand lg:hidden">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.59a1 1 0 01-.29.7l-6.41 6.42a1 1 0 00-.3.7V19l-4 2v-7.17a1 1 0 00-.29-.7L3.3 7.3A1 1 0 013 6.6V4z"/></svg>
                        Filters
                        <span class="rounded-full bg-brand/10 px-2 py-0.5 text-[10px] font-black text-brand tabular-nums" x-text="activeFiltersCount" x-show="activeFiltersCount > 0" x-cloak></span>
                    </button>

                    <div :class="filterPanelOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
                         @keydown.escape.window="closeFilterPanel()"
                         class="fixed inset-y-0 left-0 z-50 flex w-72 max-w-[85vw] flex-col overflow-y-auto rounded-none border-r border-gray-200 bg-white p-5 shadow-2xl transition-transform duration-200 ease-out lg:static lg:z-auto lg:w-auto lg:translate-x-0 lg:rounded-2xl lg:border lg:p-5 lg:shadow-sm"
                         role="dialog" aria-modal="true" aria-label="Product filters"
                         :aria-hidden="panelInert.toString()" :inert="panelInert" x-ref="filterPanel">
                        <div class="mb-4 flex items-center justify-between lg:hidden">
                            <h3 class="font-bold text-gray-900">Filters</h3>
                            <button type="button" @click="closeFilterPanel()" aria-label="Close filters"
                                    class="rounded-lg p-2 text-gray-400 transition hover:text-gray-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <h3 class="text-[11px] font-black uppercase tracking-widest text-gray-500">Popular Categories</h3>

                        @php $groupChip = ['category' => 'M20 13a1 1 0 01-1 1H6a1 1 0 01-1-1V6a1 1 0 011-1h12a1 1 0 011 1v7z', 'condition' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'location' => 'M17 21a2 2 0 002-2V9a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2h10zM12 3v4']; @endphp

                        {{-- Category group --}}
                        <div x-data="{ open: true }" class="mt-4">
                            <button type="button" @click="open = !open" :aria-expanded="open.toString()"
                                    class="flex w-full items-center justify-between rounded-full border border-brand/40 bg-brand/5 px-4 py-2 text-sm font-bold text-brand transition hover:bg-brand/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">
                                <span class="flex items-center gap-2">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $groupChip['category'] }}"/></svg>
                                    <span>All Products</span>
                                </span>
                                <svg :class="open && 'rotate-180'" class="h-4 w-4 text-brand transition-transform duration-200 ease-out" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open" x-cloak class="mt-2 space-y-1 px-1">
                                @foreach($productCategories as $cat)
                                    @php $sel = "filters.category === " . var_export($cat, true); @endphp
                                    <button type="button" role="radio" :aria-checked="filters.category === {{ var_export($cat, true) }}" @click="setFilter('category', {{ var_export($cat, true) }})"
                                            :class="{{ $sel }} ? 'bg-brand/10 font-bold text-brand' : 'text-gray-600 hover:bg-gray-50'"
                                            class="flex w-full items-center gap-2 rounded-lg px-2 py-2 text-left text-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">
                                        <span class="flex h-4 w-4 shrink-0 items-center justify-center rounded-full border transition-colors {{ $cat === 'All Products' ? '' : '' }}"
                                              :class="{{ $sel }} ? 'border-brand' : 'border-gray-300'" aria-hidden="true">
                                            <span class="h-2 w-2 rounded-full bg-brand" x-show="{{ $sel }}" x-cloak></span>
                                        </span>
                                        <span>{{ $cat }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        {{-- Condition group --}}
                        <div x-data="{ open: false }" class="mt-3 border-t border-gray-100 pt-3">
                            <button type="button" @click="open = !open" :aria-expanded="open.toString()"
                                    class="flex w-full items-center justify-between rounded-full border border-brand/40 bg-brand/5 px-4 py-2 text-sm font-bold text-brand transition hover:bg-brand/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">
                                <span class="flex items-center gap-2">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $groupChip['condition'] }}"/></svg>
                                    <span>Product Condition</span>
                                </span>
                                <svg :class="open && 'rotate-180'" class="h-4 w-4 text-brand transition-transform duration-200 ease-out" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open" x-cloak class="mt-2 space-y-1 px-1">
                                @foreach($conditions as $cond)
                                    @php $sel = "filters.condition === " . var_export($cond, true); @endphp
                                    <button type="button" role="radio" :aria-checked="filters.condition === {{ var_export($cond, true) }}" @click="setFilter('condition', {{ var_export($cond, true) }})"
                                            :class="{{ $sel }} ? 'bg-brand/10 font-bold text-brand' : 'text-gray-600 hover:bg-gray-50'"
                                            class="flex w-full items-center gap-2 rounded-lg px-2 py-2 text-left text-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">
                                        <span class="flex h-4 w-4 shrink-0 items-center justify-center rounded-full border transition-colors" :class="{{ $sel }} ? 'border-brand' : 'border-gray-300'" aria-hidden="true">
                                            <span class="h-2 w-2 rounded-full bg-brand" x-show="{{ $sel }}" x-cloak></span>
                                        </span>
                                        <span>{{ $cond }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        {{-- Location group --}}
                        <div x-data="{ open: false }" class="mt-3 border-t border-gray-100 pt-3">
                            <button type="button" @click="open = !open" :aria-expanded="open.toString()"
                                    class="flex w-full items-center justify-between rounded-full border border-brand/40 bg-brand/5 px-4 py-2 text-sm font-bold text-brand transition hover:bg-brand/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">
                                <span class="flex items-center gap-2">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $groupChip['location'] }}"/></svg>
                                    <span>Vendors Location</span>
                                </span>
                                <svg :class="open && 'rotate-180'" class="h-4 w-4 text-brand transition-transform duration-200 ease-out" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open" x-cloak class="mt-2 space-y-1 px-1">
                                @foreach($locations as $loc)
                                    @php $sel = "filters.location === " . var_export($loc, true); @endphp
                                    <button type="button" role="radio" :aria-checked="filters.location === {{ var_export($loc, true) }}" @click="setFilter('location', {{ var_export($loc, true) }})"
                                            :class="{{ $sel }} ? 'bg-brand/10 font-bold text-brand' : 'text-gray-600 hover:bg-gray-50'"
                                            class="flex w-full items-center gap-2 rounded-lg px-2 py-2 text-left text-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">
                                        <span class="flex h-4 w-4 shrink-0 items-center justify-center rounded-full border transition-colors" :class="{{ $sel }} ? 'border-brand' : 'border-gray-300'" aria-hidden="true">
                                            <span class="h-2 w-2 rounded-full bg-brand" x-show="{{ $sel }}" x-cloak></span>
                                        </span>
                                        <span>{{ $loc }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        {{-- Apply for Vendor card --}}
                        <div class="mt-6 rounded-xl border border-green-100 bg-green-50 p-4">
                            <p class="mb-3 text-center text-[11px] font-medium text-green-700">Verified shop owners and official services partners only.</p>
                            @if($viewerRole === 'vendor')
                                <p class="py-2 text-center text-xs font-bold italic text-green-600">You are already a verified vendor.</p>
                            @else
                                <button type="button" @click="applyNotice = 'Vendor application is coming soon.'"
                                        class="flex w-full items-center justify-center rounded-lg bg-green-600 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-green-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-green-600">
                                    APPLY FOR VENDOR
                                </button>
                                <p x-show="applyNotice" x-cloak x-text="applyNotice" role="status" class="mt-2 text-center text-[10px] font-medium text-green-700"></p>
                            @endif
                        </div>
                    </div>
                    <div x-show="filterPanelOpen" x-cloak @click="closeFilterPanel()" class="fixed inset-0 z-40 bg-black/30 lg:hidden" aria-hidden="true"></div>
                </aside>

                {{-- Products --}}
                <div class="min-w-0 flex-1">
                    {{-- Result bar: Clear Filters only when anything differs from defaults --}}
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                        <p class="text-sm text-gray-500" aria-live="polite">Showing <span class="font-bold text-gray-900 tabular-nums" x-text="filteredProducts.length"></span> products</p>
                        <button type="button" @click="clearFilters()" x-show="clearFiltersVisible" x-cloak
                                class="text-xs font-bold text-brand transition hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand rounded">Clear Filters</button>
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 sm:gap-6 xl:grid-cols-3">
                        <template x-for="product in filteredProducts" :key="product.id">
                            <article class="group relative flex h-full flex-col overflow-hidden rounded-xl border border-gray-200 bg-white transition duration-200 ease-out hover:-translate-y-1 hover:shadow-md focus-within:ring-2 focus-within:ring-brand">
                                <div class="relative aspect-[4/3] w-full overflow-hidden bg-gray-100">
                                    <img :src="product.image" :alt="product.name" width="640" height="480" loading="lazy" decoding="async"
                                         class="absolute inset-0 h-full w-full object-cover transition-transform duration-200 ease-out group-hover:scale-105"
                                         onerror="this.onerror=null; this.remove();">
                                    <div class="absolute right-3 top-3">
                                        <span :class="product.status === 'Live Stocks' ? 'bg-red-500' : (product.status === 'Reserved' ? 'bg-yellow-500' : 'bg-gray-500')"
                                              class="rounded-full px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white shadow-sm"
                                              x-text="product.status"></span>
                                    </div>
                                    <span x-show="ownedVendorId === product.vendor_id" x-cloak
                                          class="absolute left-0 top-3 rounded-r-lg bg-brand px-2 py-0.5 text-[9px] font-bold uppercase tracking-tighter text-white shadow-sm">Your listing</span>
                                </div>

                                <div class="flex flex-1 flex-col gap-2 p-4">
                                    {{-- Rating row: partial-fill stars --}}
                                    <div class="flex items-center gap-1.5" :title="'Rated ' + product.rating + ' out of 5'">
                                        <span class="relative inline-flex text-gray-300" aria-hidden="true">
                                            <span class="flex gap-0.5">
                                                @for($i = 0; $i < 5; $i++)
                                                    <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.462a1 1 0 00.95-.69l1.07-3.292z"/></svg>
                                                @endfor
                                            </span>
                                            <span class="absolute inset-y-0 left-0 overflow-hidden" :style="'width: ' + (Math.min(100, Math.max(0, (product.rating / 5) * 100))) + '%'">
                                                <span class="flex gap-0.5 text-yellow-400">
                                                    @for($i = 0; $i < 5; $i++)
                                                        <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.462a1 1 0 00.95-.69l1.07-3.292z"/></svg>
                                                    @endfor
                                                </span>
                                            </span>
                                        </span>
                                        <span class="text-[11px] font-semibold text-gray-600 tabular-nums" x-text="product.rating.toFixed(1)"></span>
                                        <span class="text-[11px] text-gray-500" x-text="'(' + product.reviews + ')'"></span>
                                    </div>

                                    <a :href="'/products/' + product.id" class="rounded transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand hover:text-brand">
                                        <h3 class="line-clamp-1 font-bold text-gray-900" x-text="product.name"></h3>
                                    </a>
                                    <p class="line-clamp-2 min-h-[2.5rem] text-xs leading-relaxed text-gray-500" x-text="product.description"></p>

                                    <div class="mt-1">
                                        <span class="rounded bg-gray-100 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-gray-600" x-text="product.tag"></span>
                                    </div>

                                    <div class="mt-auto flex items-center justify-between gap-2 border-t border-gray-100 pt-3">
                                        <a :href="'/vendor/' + product.vendor_id" :title="vendorName(product.vendor_id)" class="flex min-w-0 flex-1 items-center gap-2 rounded transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand hover:text-brand">
                                            <img :src="vendorLogo(product.vendor_id)" :alt="vendorName(product.vendor_id) + ' logo'" loading="lazy" decoding="async" class="h-6 w-6 shrink-0 rounded-full border border-gray-100 object-cover" width="24" height="24" onerror="this.onerror=null; this.remove();">
                                            <span class="min-w-0 flex-1 truncate text-xs font-medium text-gray-600" x-text="vendorName(product.vendor_id)"></span>
                                        </a>
                                        <button type="button" @click.stop="saveProduct(product.id)"
                                                :class="isSaved(product.id) ? 'text-red-500' : 'text-gray-400 hover:text-red-400'"
                                                class="shrink-0 rounded-full p-1.5 transition-colors hover:bg-gray-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand"
                                                :aria-pressed="isSaved(product.id)" :aria-label="isSaved(product.id) ? 'Remove from wishlist' : 'Save to wishlist'" :title="isSaved(product.id) ? 'Remove from wishlist' : 'Save to wishlist'">
                                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                                        </button>
                                    </div>
                                </div>
                            </article>
                        </template>

                        <template x-if="filteredProducts.length === 0">
                            <div class="col-span-full py-16 text-center">
                                <svg class="mx-auto h-10 w-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <h3 class="mt-3 text-lg font-bold text-gray-900">No products match your filters</h3>
                                <p class="mt-1 text-sm text-gray-500">Try adjusting your search or clearing filters.</p>
                                <button type="button" @click="clearFilters()" class="mt-4 rounded-xl bg-brand px-6 py-2 text-sm font-bold text-white transition hover:bg-brand/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">Clear Filters</button>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </section>

        {{-- Toast --}}
        <p x-show="notice" x-cloak x-text="notice" role="status" class="fixed bottom-20 left-1/2 z-50 -translate-x-1/2 rounded-xl bg-gray-900 px-4 py-2 text-xs font-medium text-white shadow-lg"></p>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('vendorProductsPage', (products, vendorsById, ownedVendorId, isAuthenticated, userId) => ({
                products,
                vendorsById,
                ownedVendorId,
                isAuthenticated,
                userId,
                searchQuery: '',
                sortBy: 'popular',
                activeVendorCategory: null,
                filters: { category: 'All Products', condition: null, location: null },
                filterPanelOpen: false,
                applyNotice: '',
                notice: '',
                _lastTrigger: null,
                _noticeTimer: null,
                isLg: true,

                get wishlistKey() {
                    return 'gcfy_saved_vendor_products_' + (this.userId ?? 'guest');
                },

                init() {
                    this.savedProducts = new Set(JSON.parse(window.localStorage?.getItem(this.wishlistKey) || '[]'));
                    const lg = window.matchMedia('(min-width: 1024px)');
                    this.isLg = lg.matches;
                    lg.addEventListener?.('change', (e) => { this.isLg = e.matches; this.filterPanelOpen = false; });
                    this.$watch('filterPanelOpen', (v) => {
                        document.documentElement.style.overflow = v ? 'hidden' : '';
                        if (! v && this._lastTrigger) { this._lastTrigger.focus(); this._lastTrigger = null; }
                    });
                },

                get panelInert() {
                    return ! this.isLg && ! this.filterPanelOpen;
                },

                get activeFiltersCount() {
                    return (this.searchQuery ? 1 : 0)
                        + (this.activeVendorCategory ? 1 : 0)
                        + (this.filters.category !== 'All Products' ? 1 : 0)
                        + (this.filters.condition ? 1 : 0)
                        + (this.filters.location ? 1 : 0)
                        + (this.sortBy !== 'popular' ? 1 : 0);
                },

                get clearFiltersVisible() {
                    return this.activeFiltersCount > 0;
                },

                get filteredProducts() {
                    const q = this.searchQuery.trim().toLowerCase();
                    const byCreated = (a, b) => (String(b.created).localeCompare(String(a.created))) || (b.id - a.id);
                    const result = this.products
                        .filter((p) => {
                            const vendor = this.vendorsById[String(p.vendor_id)] || {};
                            const matchSearch = ! q
                                || [p.name, p.description, p.tag, p.category, vendor.name, p.location].some((v) =>
                                    v && String(v).toLowerCase().includes(q));

                            const matchVenCat = ! this.activeVendorCategory || this.vendorCategoryMatches(p, this.activeVendorCategory);
                            const matchCat = this.filters.category === 'All Products' || p.category === this.filters.category;
                            const matchCond = ! this.filters.condition || p.condition === this.filters.condition;
                            const matchLoc = ! this.filters.location || p.location === this.filters.location;

                            if (this.filters.condition && p.condition === null) return false;

                            return matchSearch && matchVenCat && matchCat && matchCond && matchLoc;
                        });

                    if (this.sortBy === 'popular') return [...result].sort((a, b) => (b.reviews || 0) - (a.reviews || 0) || (b.rating || 0) - (a.rating || 0) || (b.id - a.id));
                    if (this.sortBy === 'rated') return [...result].sort((a, b) => (b.rating || 0) - (a.rating || 0) || (b.reviews || 0) - (a.reviews || 0) || (b.id - a.id));
                    if (this.sortBy === 'newest') return [...result].sort(byCreated);
                    return result;
                },

                vendorName(id) { return (this.vendorsById[String(id)] || {}).name || ''; },
                vendorLogo(id) { const v = this.vendorsById[String(id)] || {}; return v.logo ? '/' + String(v.logo).replace(/^\/+/, '') : '/images/placeholder.svg'; },

                vendorCategoryMatches(p, slug) {
                    const map = {
                        printing: ['Printing & Document', 'Digital Services'],
                        uniform: ['Uniform', 'School Uniform'],
                        tech: ['Tech Repair', 'Tech Gear', 'Tech Products'],
                    };
                    const targets = map[slug] || [];
                    return targets.some((t) => (p.tag && p.tag.includes(t)) || (p.category && p.category.includes(t)));
                },

                setFilter(key, value) {
                    if (this.filters[key] === value) {
                        this.filters[key] = key === 'category' ? 'All Products' : null;
                    } else {
                        this.filters[key] = value;
                    }
                },

                applyVendorCategory(slug) {
                    this.activeVendorCategory = this.activeVendorCategory === slug ? null : slug;
                    window.setTimeout(() => {
                        document.getElementById('vendor-offers')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }, 120);
                },

                clearFilters() {
                    this.searchQuery = '';
                    this.sortBy = 'popular';
                    this.activeVendorCategory = null;
                    this.filters = { category: 'All Products', condition: null, location: null };
                },

                openFilterPanel() {
                    this._lastTrigger = document.activeElement;
                    this.filterPanelOpen = true;
                    this.$nextTick(() => { this.$refs.filterPanel?.querySelector('button')?.focus(); });
                },

                closeFilterPanel() {
                    this.filterPanelOpen = false;
                },

                isSaved(id) { return this.savedProducts.has(id); },

                saveProduct(id) {
                    if (! this.isAuthenticated) {
                        const target = window.location.pathname + window.location.search;
                        window.location.href = '/login?redirect=' + encodeURIComponent(target);
                        return;
                    }
                    if (this.savedProducts.has(id)) this.savedProducts.delete(id);
                    else this.savedProducts.add(id);
                    window.localStorage?.setItem(this.wishlistKey, JSON.stringify([...this.savedProducts]));
                    this.notice = this.savedProducts.has(id) ? 'Saved to your wishlist.' : 'Removed from your wishlist.';
                    window.clearTimeout(this._noticeTimer);
                    this._noticeTimer = window.setTimeout(() => { this.notice = ''; }, 1800);
                },
            }));
        });
    </script>
</x-main-layout>
