<x-main-layout>
    @php
        // Dummy directory payload: only the fields the cards need.
        $isGuestViewer = ($viewerRole ?? 'guest') === 'guest';
        $directoryVendors = collect($vendors)->map(fn ($v) => [
            'id' => $v['id'],
            'name' => $v['name'],
            'category' => $v['category'],
            'tags' => $v['tags'] ?? [],
            'rating' => $v['rating'],
            'review_count' => $v['review_count'],
            'logo' => $v['logo'],
            'address' => $v['meetup_address'],
            // Never ship phone numbers to guests/unverified viewers in the payload.
            'phone' => $isGuestViewer ? null : ($v['contacts'][0]['phone'] ?? ''),
        ])->values()->all();
        $categoryOptions = \App\Support\Mock\MockVendors::CATEGORY_OPTIONS;
        $tagOptions = \App\Support\Mock\MockVendors::TAG_OPTIONS;
        $viewerRoleView = $viewerRole ?? 'guest';
        $ownedVendorIdView = $ownedVendorId ?? null;
    @endphp

    <div x-data="vendorDirectory(@js($directoryVendors), @js($categoryOptions), @js($tagOptions), @js($viewerRoleView), @js($ownedVendorIdView))"
         data-owned-vendor="{{ $ownedVendorId ?? '' }}"
         class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 sm:py-8 space-y-8">

        {{-- Hero banner placeholder: image-only, no text (pending real asset) --}}
        {{-- TODO(manual): Vendors page banner - see docs/frontend-placeholders.md --}}
        <div class="h-40 sm:h-56 lg:h-72 w-full overflow-hidden rounded-3xl bg-gray-200">
            <img src="{{ asset('images/productList/productListBanner.jpg') }}"
                 alt="Gordon College marketplace banner"
                 class="h-full w-full object-cover"
                 loading="eager" fetchpriority="high" decoding="async">
        </div>

        {{-- Filter and Search --}}
        <div class="rounded-3xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-lg font-bold text-gray-900 sm:text-xl">Filter and Search</h2>
                <button type="button" @click="resetAll()"
                        class="text-sm font-bold text-brand hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand rounded">
                    Reset All
                </button>
            </div>

            <div class="mt-4 flex flex-col gap-3 sm:flex-row">
                <label class="relative flex-1">
                    <span class="sr-only">Search vendors</span>
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </span>
                    <input type="text" x-model="search"
                           placeholder="Search by Vendors Name, Location, Contact or Services Type"
                           class="h-12 w-full rounded-xl border border-gray-200 bg-gray-50 pl-10 pr-4 text-sm text-gray-900 outline-none transition focus:border-brand focus:bg-white focus:ring-2 focus:ring-brand/40">
                </label>

                <label class="sm:w-72">
                    <span class="sr-only">Filter by category</span>
                    <select x-model="categoryFilter"
                            class="h-12 w-full cursor-pointer appearance-none rounded-xl border border-gray-200 bg-gray-50 px-4 text-sm text-gray-900 outline-none transition focus:border-brand focus:bg-white focus:ring-2 focus:ring-brand/40">
                        <template x-for="cat in categoryOptions" :key="cat">
                            <option :value="cat" x-text="cat"></option>
                        </template>
                    </select>
                </label>
            </div>

            <div class="mt-4 border-t border-gray-100 pt-4">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500">Quick Tags</h3>
                <div class="mt-2 flex flex-wrap gap-2">
                    <template x-for="tag in tagOptions" :key="tag">
                        <button type="button" @click="activeTag = tag"
                                :aria-pressed="activeTag === tag"
                                :class="activeTag === tag ? 'border-brand bg-brand text-white' : 'border-gray-200 bg-white text-gray-600 hover:border-brand/50 hover:text-brand'"
                                class="rounded-full border px-4 py-1.5 text-xs font-medium transition duration-200 ease-out focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand"
                                x-text="tag"></button>
                    </template>
                </div>
            </div>
        </div>

        {{-- Vendor list --}}
        <div class="space-y-5">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <h2 class="text-2xl font-black tracking-tight text-gray-900">All Vendors</h2>
                <p class="text-sm font-medium text-gray-500" aria-live="polite">
                    <span x-text="filteredVendors.length"></span> <span x-text="filteredVendors.length === 1 ? 'vendor' : 'vendors'"></span> found
                </p>
            </div>

            <template x-if="filteredVendors.length === 0">
                <div class="rounded-3xl border border-dashed border-gray-300 bg-white px-6 py-16 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 9.172a4 4 0 015.656 0M9 10h12m-12 4h12"/></svg>
                    <h3 class="mt-3 text-sm font-bold text-gray-900">No vendors match your filters</h3>
                    <p class="mt-1 text-sm text-gray-500">Try a different search, category or tag.</p>
                    <button type="button" @click="resetAll()"
                            class="mt-4 rounded-lg bg-brand px-5 py-2 text-xs font-bold text-white transition hover:bg-brand/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">
                        Reset All
                    </button>
                </div>
            </template>

            <div class="grid grid-cols-1 gap-5 sm:gap-6 md:grid-cols-2 lg:grid-cols-3">
                <template x-for="vendor in filteredVendors" :key="vendor.id">
                    <a :href="`/vendor/${vendor.id}`"
                       x-transition:enter="reduce ? '' : 'transition ease-out duration-200'"
                       x-transition:enter-start="reduce ? '' : 'opacity-0 scale-95'"
                       x-transition:enter-end="reduce ? '' : 'opacity-100 scale-100'"
                       x-transition:leave="reduce ? '' : 'transition ease-in duration-150'"
                       x-transition:leave-start="reduce ? '' : 'opacity-100 scale-100'"
                       x-transition:leave-end="reduce ? '' : 'opacity-0 scale-95'"
                       class="group flex h-full flex-col overflow-hidden rounded-3xl border border-gray-200 bg-white shadow-sm transition duration-200 ease-out hover:-translate-y-1 hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">
                        <div class="flex flex-1 flex-col gap-4 p-5">
                            <div class="flex items-start gap-4">
                                <img :src="`/${vendor.logo}`" :alt="`${vendor.name} logo`"
                                     class="h-16 w-16 shrink-0 rounded-2xl border border-gray-100 object-cover"
                                     loading="lazy" decoding="async" width="64" height="64">
                                <div class="min-w-0 flex-1">
                                    <div class="mb-1 flex flex-wrap items-center gap-2">
                                        <span class="rounded-md bg-gray-100 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-gray-600" x-text="vendor.category"></span>
                                        <template x-if="ownedVendorId === vendor.id">
                                            <span class="rounded-md bg-brand/10 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-brand">Your store</span>
                                        </template>
                                    </div>
                                    <h3 class="truncate text-lg font-black text-gray-900" x-text="vendor.name"></h3>
                                    <p class="mt-0.5 text-xs text-gray-500">
                                        <span class="font-bold text-gray-700" x-text="Number(vendor.rating).toFixed(1)"></span> Rating
                                        (<span x-text="vendor.review_count"></span> Reviews)
                                    </p>
                                </div>
                            </div>

                            <div class="space-y-2 border-t border-gray-100 pt-4 text-xs text-gray-600">
                                <div class="flex items-start gap-3">
                                    <svg class="h-4 w-4 shrink-0 text-gray-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span class="line-clamp-2 break-words" x-text="vendor.address"></span>
                                </div>
                                <div class="flex items-center gap-3">
                                    {{-- Feather/Heroicons-style phone handset (matches the line-icon set) --}}
                                    <svg class="h-4 w-4 shrink-0 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 10.91a16 16 0 0 0 6 6l2.27-1.27a2 2 0 0 1 2.11.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                    <span x-text="displayPhone(vendor)"></span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between bg-brand px-5 py-3 text-white transition-colors duration-200 ease-out group-hover:bg-brand/90">
                            <span class="text-xs font-bold">Inspect the Vendor</span>
                            <span class="text-xs font-black transition-transform duration-200 ease-out group-hover:translate-x-1">&gt;&gt;&gt;</span>
                        </div>
                    </a>
                </template>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('vendorDirectory', (vendors, categoryOptions, tagOptions, viewerRole, ownedVendorId) => ({
                vendors,
                categoryOptions,
                tagOptions,
                viewerRole,
                ownedVendorId,
                search: '',
                debouncedSearch: '',
                // Filter default: dropdown starts on "All".
                categoryFilter: 'All',
                activeTag: 'All Items',
                reduce: window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches,
                _searchTimer: null,

                init() {
                    this.$watch('search', (value) => {
                        window.clearTimeout(this._searchTimer);
                        this._searchTimer = window.setTimeout(() => { this.debouncedSearch = value; }, 250);
                    });
                },

                get filteredVendors() {
                    const q = this.debouncedSearch.trim().toLowerCase();
                    return this.vendors.filter((v) => {
                        const matchesSearch = ! q
                            || v.name.toLowerCase().includes(q)
                            || v.address.toLowerCase().includes(q)
                            || v.category.toLowerCase().includes(q)
                            || (this.viewerRole !== 'guest' && (v.phone || '').toLowerCase().includes(q));
                        const matchesCategory = this.categoryFilter === 'All' || v.category === this.categoryFilter;
                        const matchesTag = this.activeTag === 'All Items' || (v.tags || []).includes(this.activeTag);

                        return matchesSearch && matchesCategory && matchesTag;
                    });
                },

                displayPhone(vendor) {
                    if (this.viewerRole === 'guest') return 'Log in to view contact';
                    return vendor.phone ? vendor.phone : 'No contact available';
                },

                resetAll() {
                    this.search = '';
                    this.debouncedSearch = '';
                    window.clearTimeout(this._searchTimer);
                    this.categoryFilter = 'All';
                    this.activeTag = 'All Items';
                },
            }));
        });
    </script>
</x-main-layout>
