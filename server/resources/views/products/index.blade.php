<x-main-layout>
    <x-shop.page-banner />
    <div class="max-w-7xl mx-auto px-4 py-8"
         x-data="{
            filtersOpen: false,
            showScrollTop: false,
            sortOption: 'Most Recent',
            selectedCategory: 'All',
            currentPage: 1,
            products: [
                { id: 1, name: 'Buds 2 Pro TWS Bluetooth 5.4', description: 'Wireless Smart Earphone Touch Control Noise Reduction Wireless', tag: 'Tech Items', rating: 4.3, price: 120.00, seller: 'Daniel Nacionales', date: '2026-10-01' },
                { id: 2, name: 'Premium Hardbound Notebook', description: 'A5 size, 160gsm ivory paper, perfect for journaling and sketching.', tag: 'School Supplies', rating: 4.8, price: 45.00, seller: 'EduStore Hub', date: '2026-10-05' },
                { id: 3, name: 'Official School Blazer', description: 'Tailored fit, breathable fabric, available in all standard sizes.', tag: 'School Uniform', rating: 4.0, price: 850.00, seller: 'Uniform Center', date: '2026-09-20' },
                { id: 4, name: 'Advanced Organic Chemistry', description: 'Comprehensive textbook for undergraduate studies, 2024 edition.', tag: 'School Books', rating: 4.5, price: 1200.00, seller: 'Bookish Corner', date: '2026-10-10' },
                { id: 5, name: 'Mechanical Pencil Set', description: 'Set of 3 professional pencils with replacement lead refills.', tag: 'School Supplies', rating: 4.2, price: 25.00, seller: 'EduStore Hub', date: '2026-10-12' },
                { id: 6, name: 'Wireless Optical Mouse', description: 'Ergonomic design, 1600 DPI, compatible with Windows and MacOS.', tag: 'Tech Items', rating: 3.9, price: 350.00, seller: 'Gadget World', date: '2026-09-15' },
                { id: 7, name: 'White Laboratory Gown', description: 'High-quality cotton blend, knee-length, with two front pockets.', tag: 'School Uniform', rating: 4.7, price: 450.00, seller: 'Uniform Center', date: '2026-10-15' },
                { id: 8, name: 'Calculus Early Transcendentals', description: 'Standard engineering textbook, includes online access code.', tag: 'School Books', rating: 4.6, price: 1500.00, seller: 'Bookish Corner', date: '2026-08-01' },
                { id: 9, name: 'Portable Power Bank 10k', description: 'Fast charging, dual USB ports, slim design for portability.', tag: 'Tech Items', rating: 4.1, price: 600.00, seller: 'Gadget World', date: '2026-10-18' },
                { id: 10, name: 'Scientific Calculator FX-991', description: 'Advanced functions for engineering and science students.', tag: 'School Supplies', rating: 4.9, price: 1100.00, seller: 'EduStore Hub', date: '2026-10-19' },
                { id: 11, name: 'Ergonomic Laptop Stand', description: 'Adjustable aluminum stand to prevent neck strain.', tag: 'Tech Items', rating: 4.4, price: 750.00, seller: 'Gadget World', date: '2026-10-15' },
                { id: 12, name: 'Architectural Drafting Set', description: 'Complete set including T-square, triangles, and compass.', tag: 'School Supplies', rating: 4.6, price: 1800.00, seller: 'EduStore Hub', date: '2026-10-10' },
            ],
            init() {
                window.addEventListener('scroll', () => {
                    this.showScrollTop = window.pageYOffset > 400;
                });
            },
            scrollToTop() {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            },
            get filteredProducts() {
                let list = this.products.filter(p => this.selectedCategory === 'All' || p.tag === this.selectedCategory);
                if (this.sortOption === 'Price: Low to High') list.sort((a, b) => a.price - b.price);
                if (this.sortOption === 'Price: High to Low') list.sort((a, b) => b.price - a.price);
                if (this.sortOption === 'Rating') list.sort((a, b) => b.rating - a.rating);
                if (this.sortOption === 'Most Recent') list.sort((a, b) => new Date(b.date) - new Date(a.date));
                return list;
            },
            get paginatedProducts() {
                const start = (this.currentPage - 1) * 9;
                return this.filteredProducts.slice(start, start + 9);
            },
            get totalPages() {
                return Math.ceil(this.filteredProducts.length / 9);
            }
         }">

        {{-- Elevated Scroll to Top Button --}}
        <button @click="scrollToTop()"
                x-show="showScrollTop"
                x-cloak
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-50 translate-y-10"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-300"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-50 translate-y-10"
                class="fixed bottom-10 right-10 z-50 w-14 h-14 bg-[#008F4C] text-white rounded-full shadow-[0_10px_25px_-5px_rgba(0,0,0,0.3)] flex items-center justify-center hover:bg-[#00B2B2] hover:shadow-[#00B2B2]/40 hover:-translate-y-1 transition-all duration-300 active:scale-90 group"
                aria-label="Scroll to top">
            <div class="flex items-center justify-center transition-transform group-hover:-translate-y-1">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/>
                </svg>
            </div>
            <div class="absolute inset-0 rounded-full bg-brand opacity-0 group-hover:opacity-20 animate-ping pointer-events-none"></div>
        </button>

        <x-shop.category-cards />
        <div class="flex flex-col lg:flex-row gap-8 mt-12">
            <aside class="w-full lg:w-64 flex-shrink-0">
                {{-- Static filters --}}
                <x-shop.product-filters />
            </aside>
            <main class="flex-1">
                <x-shop.product-toolbar />
                <div class="grid grid-cols-1 tablet:grid-cols-2 lg:grid-cols-3 gap-6">
                    <template x-for="product in paginatedProducts" :key="product.id">
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col group hover:shadow-md transition">
                            <div class="relative aspect-square bg-gray-200 flex items-center justify-center overflow-hidden">
                                <span class="text-gray-400 text-sm">[Product Image]</span>
                                <button class="absolute bottom-3 right-3 w-10 h-10 bg-brand text-white rounded-full shadow-lg flex items-center justify-center hover:scale-110 transition transform">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                </button>
                            </div>
                            <div class="p-4 flex flex-col flex-1">
                                <div class="flex items-center gap-1 mb-2">
                                    <template x-for="i in 5">
                                        <svg class="w-3 h-3" :class="i <= Math.floor(product.rating) ? 'text-yellow-400' : 'text-gray-300'" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.462a1 1 0 00.95-.69l1.07-3.292z"/></svg>
                                        </template>
                                    </div>
                                    <a :href="'/products/' + product.id" class="block group">
                                        <h3 class="font-bold text-gray-900 group-hover:text-brand transition truncate" x-text="product.name"></h3>
                                        <p class="text-xs text-gray-500 mt-1 line-clamp-2" x-text="product.description"></p>
                                    </a>
                                    <div class="mt-3 flex items-center justify-between">
                                        <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-1 bg-brand/10 text-brand rounded" x-text="product.tag"></span>
                                        <span class="text-sm font-bold text-gray-900" x-text="'&#8369;' + product.price.toFixed(2)"></span>
                                    </div>
                                    <div class="my-4 border-t border-gray-100"></div>
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-gray-200 flex-shrink-0 overflow-hidden flex items-center justify-center text-[8px] text-gray-400">Avatar</div>
                                        <span class="text-xs font-medium text-gray-600 truncate" x-text="product.seller"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                {{-- Pagination Controls --}}
                <div class="mt-12 flex flex-col items-center gap-4">
                    <div class="flex items-center gap-4">
                        {{-- Previous Button --}}
                        <button @click="currentPage--"
                                x-show="currentPage > 1"
                                class="px-6 py-3 bg-white border border-gray-300 text-gray-700 rounded-xl font-semibold hover:bg-gray-50 transition-all active:scale-95 shadow-sm flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                            Previous
                        </button>

                        {{-- Next Button --}}
                        <button @click="currentPage++"
                                x-show="filteredProducts.length > (currentPage * 9)"
                                class="px-6 py-3 bg-brand text-white rounded-xl font-semibold hover:bg-brand-light transition-all active:scale-95 shadow-md flex items-center gap-2">
                            Next Products
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>

                    {{-- Page Indicator --}}
                    <div class="text-sm text-gray-500 font-medium">
                        Grid <span class="text-brand font-bold" x-text="currentPage"></span> of <span x-text="totalPages"></span>
                    </div>
                </div>
            </main>
        </div>
    </div>
</x-main-layout>