<x-main-layout>
    <x-products.page-banner />
    <div class="max-w-7xl mx-auto px-4 pt-5 pb-8"
         x-data="{
            filtersOpen: false,
            sortOption: 'Most Recent',
            selectedCategory: @js($selectedCategory ?? 'All'),
            selectedConditions: [],
            selectedLocations: [],
            searchQuery: '',
            currentPage: 1,
            products: @js($products),
            init() {
                this.$watch('selectedCategory', () => { this.currentPage = 1; });
                this.$watch('sortOption', () => { this.currentPage = 1; });
                this.$watch('searchQuery', () => { this.currentPage = 1; });
                if (this.selectedCategory !== 'All') {
                    this.$nextTick(() => {
                        const element = document.getElementById('product-grid');
                        if (element) {
                            const offset = 160;
                            const elementPosition = element.getBoundingClientRect().top;
                            const offsetPosition = elementPosition - offset;

                            window.scrollTo({
                                top: offsetPosition,
                                behavior: 'smooth'
                            });
                        }
                    });
                }
            },
            toggleCondition(code) {
                const idx = this.selectedConditions.indexOf(code);
                if (idx === -1) this.selectedConditions.push(code);
                else this.selectedConditions.splice(idx, 1);
                this.currentPage = 1;
            },
            toggleLocation(location) {
                const idx = this.selectedLocations.indexOf(location);
                if (idx === -1) this.selectedLocations.push(location);
                else this.selectedLocations.splice(idx, 1);
                this.currentPage = 1;
            },
            clearFilters() {
                this.selectedCategory = 'All';
                this.selectedConditions = [];
                this.selectedLocations = [];
                this.searchQuery = '';
                this.currentPage = 1;
            },
            get hasActiveFilters() {
                return this.selectedCategory !== 'All'
                    || this.selectedConditions.length > 0
                    || this.selectedLocations.length > 0
                    || this.searchQuery.trim() !== '';
            },
            get filteredProducts() {
                const q = this.searchQuery.trim().toLowerCase();
                let list = this.products.filter(p => {
                    if (this.selectedCategory !== 'All' && p.tag !== this.selectedCategory && p.category !== this.selectedCategory) return false;
                    if (this.selectedConditions.length > 0 && !this.selectedConditions.includes(p.condition_code)) return false;
                    if (this.selectedLocations.length > 0 && !this.selectedLocations.includes(p.location)) return false;
                    if (q && !String(p.name || '').toLowerCase().includes(q) && !String(p.description || '').toLowerCase().includes(q) && !String(p.seller || '').toLowerCase().includes(q)) return false;
                    return true;
                });
                if (this.sortOption === 'Price: Low to High') list.sort((a, b) => a.price - b.price);
                if (this.sortOption === 'Price: High to Low') list.sort((a, b) => b.price - a.price);
                if (this.sortOption === 'Rating') list.sort((a, b) => b.rating - a.rating);
                if (this.sortOption === 'Most Recent') list.sort((a, b) => new Date(b.date) - new Date(a.date));
                return list;
            },
            get paginatedProducts() {
                const start = (this.currentPage - 1) * 12;
                return this.filteredProducts.slice(start, start + 12);
            },
            get totalPages() {
                return Math.max(1, Math.ceil(this.filteredProducts.length / 12));
            }
         }">

        <div id="categories-section">
            <x-products.category-cards />
        </div>

        <div class="flex flex-col lg:flex-row gap-8 mt-8">
            <aside class="w-full lg:w-64 flex-shrink-0">
                <x-products.product-filters />
            </aside>
            <main class="flex-1 min-w-0">
                @if ($search ?? '')
                    {{-- Header search (?q=), filtered on the server by ProductController@index. --}}
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-2 rounded-xl border border-gray-100 bg-white px-4 py-3 text-sm">
                        <p class="text-gray-600">{{ count($products) }} {{ \Illuminate\Support\Str::plural('result', count($products)) }} for <span class="font-bold text-gray-900">“{{ $search }}”</span></p>
                        <a href="{{ route('products.index') }}" class="text-xs font-bold text-brand hover:underline">Clear search</a>
                    </div>
                @endif
                @if (empty($products))
                    <x-ui.empty-state :title="($search ?? '') ? 'No matches' : 'No listings yet'" :message="($search ?? '') ? 'Try another word, a course code, or a store name.' : 'Check back later for new items.'" />
                @else
                    <x-products.product-toolbar />
                <div id="product-grid" class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-4 lg:gap-5">
                    <template x-for="product in paginatedProducts" :key="product.id">
                        <div class="min-w-0 bg-white rounded-xl sm:rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col group hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
                            <a :href="'/products/' + product.id" class="block aspect-[4/3] bg-gray-100 overflow-hidden">
                                <img :src="product.image" :alt="product.name" loading="lazy" decoding="async" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            </a>
                            <div class="p-2.5 sm:p-3.5 flex flex-col flex-1 min-w-0">
                                <div class="flex items-center gap-0.5 mb-1.5">
                                    <template x-for="i in 5">
                                        <svg class="w-3 h-3" :class="i <= Math.floor(product.rating) ? 'text-yellow-400' : 'text-gray-300'" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.462a1 1 0 00.95-.69l1.07-3.292z"/></svg>
                                    </template>
                                </div>
                                <a :href="'/products/' + product.id" class="block min-w-0">
                                    <h3 class="text-xs sm:text-sm font-bold text-gray-900 group-hover:text-brand transition truncate" x-text="product.name"></h3>
                                    <p class="hidden sm:block text-xs text-gray-500 mt-1 line-clamp-1" x-text="product.description"></p>
                                </a>
                                <div class="mt-2 sm:mt-2.5 flex flex-wrap items-center justify-between gap-1">
                                    <span class="max-w-full truncate text-[9px] sm:text-[10px] font-bold uppercase tracking-wider px-1.5 py-0.5 bg-brand/10 text-brand rounded" x-text="product.tag"></span>
                                    <div class="flex items-baseline gap-1.5 whitespace-nowrap">
                                        <span class="text-xs sm:text-sm font-bold" :class="product.discount_percent ? 'text-brand' : 'text-gray-900'" x-text="'&#8369;' + Number(product.price).toFixed(2)"></span>
                                        <template x-if="product.original_price">
                                            <span class="text-[10px] sm:text-xs text-gray-400 line-through" x-text="'&#8369;' + Number(product.original_price).toFixed(2)"></span>
                                        </template>
                                    </div>
                                </div>
                                <div class="my-2.5 border-t border-gray-100"></div>
                                <div class="mt-auto flex items-center gap-2 min-w-0">
                                    {{-- Seller picture (product.seller_avatar from ProductPresenter / App\Support\Avatar), initial as fallback. --}}
                                    <div class="relative w-6 h-6 sm:w-7 sm:h-7 rounded-full bg-gray-200 flex-shrink-0 overflow-hidden flex items-center justify-center text-[10px] font-semibold text-gray-600">
                                        <span aria-hidden="true" x-text="(product.seller || '?').charAt(0).toUpperCase()"></span>
                                        <template x-if="product.seller_avatar">
                                            <img :src="product.seller_avatar" alt="" loading="lazy" class="absolute inset-0 h-full w-full object-cover" onerror="this.remove()">
                                        </template>
                                    </div>
                                    <span class="text-[11px] sm:text-xs font-medium text-gray-600 truncate" x-text="product.seller"></span>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <div x-show="filteredProducts.length === 0" x-cloak class="rounded-2xl border border-gray-100 bg-white p-10 text-center shadow-sm">
                    <p class="text-base font-bold text-gray-900">No matching products</p>
                    <p class="mt-1 text-sm text-gray-500">Try adjusting or clearing your active filters.</p>
                    <button type="button" @click="clearFilters()" class="mt-4 inline-flex items-center justify-center rounded-xl bg-brand px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-brand/90">
                        Clear filters
                    </button>
                </div>

                <div x-show="filteredProducts.length > 0" class="mt-10 flex flex-col items-center gap-4">
                    <div class="flex items-center gap-4">
                        <button @click="currentPage--"
                                x-show="currentPage > 1"
                                x-cloak
                                class="px-6 py-3 bg-white border border-gray-300 text-gray-700 rounded-xl font-semibold hover:bg-gray-50 transition-all active:scale-95 shadow-sm flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                            Previous
                        </button>

                        <button @click="currentPage++"
                                x-show="filteredProducts.length > (currentPage * 12)"
                                x-cloak
                                class="px-6 py-3 bg-brand text-white rounded-xl font-semibold hover:bg-brand/90 transition-all active:scale-95 shadow-md flex items-center gap-2">
                            Next Products
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>

                    <div class="text-sm text-gray-500 font-medium">
                        Grid <span class="text-brand font-bold" x-text="currentPage"></span> of <span x-text="totalPages"></span>
                    </div>
                </div>
                @endif
            </main>
        </div>
    </div>
</x-main-layout>
