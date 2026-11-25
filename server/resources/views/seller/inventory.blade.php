<x-seller-layout>
    <x-slot name="title">Inventory Management</x-slot>

    @php
        // $sellerListings and $listingsById come from Seller\HubController (App\Support\SellerHub).
        $tags = collect($sellerListings)->pluck('tag')->unique()->values();
        $initialStocks = collect($sellerListings)->mapWithKeys(fn ($l) => [$l['id'] => (int) $l['stock']])->all();
    @endphp

    <x-products.listing-form-modal mode="create" :can-manage-listing="true" :listings-by-id="$listingsById" />

    <div
        x-data="{
            query: '',
            stockFilter: 'all',
            tag: 'all',
            stocks: @js($initialStocks),
            saved: @js($initialStocks),
            saving: null,
            changed(id) { return Number(this.stocks[id]) !== Number(this.saved[id]); },
            saveStock(id) {
                // PATCH /listings/{id}/stock (ListingController@updateStock checks that you own it)
                this.saving = id;
                fetch(@js(url('/listings')) + '/' + id + '/stock', {
                    method: 'PATCH',
                    headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': @js(csrf_token()) },
                    body: JSON.stringify({ stock: Number(this.stocks[id]) }),
                    credentials: 'same-origin',
                })
                    .then(async (response) => {
                        const body = await response.json().catch(() => ({}));
                        if (!response.ok) throw new Error(body.message || (body.errors && Object.values(body.errors)[0][0]) || 'Could not save the stock.');
                        this.saved[id] = body.stock;
                        this.stocks[id] = body.stock;
                        this.$dispatch('toast', { message: body.message });
                    })
                    .catch((error) => this.$dispatch('toast', { message: error.message }))
                    .finally(() => { this.saving = null; });
            },
            get totalUnits() { return Object.values(this.stocks).reduce((sum, n) => sum + Number(n || 0), 0); },
            get lowCount() { return Object.values(this.stocks).filter((n) => Number(n) > 0 && Number(n) < 5).length; },
            get outCount() { return Object.values(this.stocks).filter((n) => Number(n) === 0).length; },
            get inCount() { return Object.values(this.stocks).filter((n) => Number(n) >= 5).length; },
            rows: @js(collect($sellerListings)->map(fn ($l) => ['id' => $l['id'], 'name' => $l['name'], 'tag' => $l['tag']])->values()->all()),
            get visibleCount() { return this.rows.filter((row) => this.matches(row)).length; },
            matches(row) {
                const stock = Number(this.stocks[row.id] || 0);
                const needle = this.query.trim().toLowerCase();
                if (needle && !String(row.name).toLowerCase().includes(needle) && !String(row.tag).toLowerCase().includes(needle)) return false;
                if (this.tag !== 'all' && row.tag !== this.tag) return false;
                if (this.stockFilter === 'low') return stock > 0 && stock < 5;
                if (this.stockFilter === 'out') return stock === 0;
                if (this.stockFilter === 'in') return stock >= 5;
                return true;
            }
        }"
        class="space-y-6"
    >
        {{-- Header --}}
        <x-seller.page-header
            title="Inventory Management"
            subtitle="Track your stock levels and update product availability."
        />

        {{-- KPI tiles (computed live from the table) --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 sm:gap-6">
            <x-seller.stat-card label="Total Inventory" :value="null" bind="totalUnits" unit="items" />
            <x-seller.stat-card label="Low Stock Count" :value="null" bind="lowCount" unit="items" tone="warning" />
            <x-seller.stat-card label="Out of Stock" :value="null" bind="outCount" unit="items" tone="danger" />
        </div>

        {{-- Toolbar --}}
        <x-seller.filter-bar>
            <x-seller.search-input model="query" placeholder="Search products..." aria-label="Search products" />
            <x-seller.select model="stockFilter" aria-label="Filter by stock status">
                <option value="all">All stock statuses</option>
                <option value="in">In Stock (5+)</option>
                <option value="low">Low Stock (&lt; 5)</option>
                <option value="out">Out of Stock</option>
            </x-seller.select>
            <x-seller.select model="tag" aria-label="Filter by tag">
                <option value="all">All tags</option>
                @foreach($tags as $t)
                    <option value="{{ $t }}">{{ $t }}</option>
                @endforeach
            </x-seller.select>
        </x-seller.filter-bar>

        {{-- Inventory table --}}
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead class="border-b border-gray-100 bg-brand/5 text-gray-500">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-[11px] font-black uppercase tracking-wider">Product Name</th>
                            <th scope="col" class="px-6 py-4 text-[11px] font-black uppercase tracking-wider">Stock Count</th>
                            <th scope="col" class="px-6 py-4 text-right text-[11px] font-black uppercase tracking-wider">Product Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($sellerListings as $listing)
                            @php
                                $avatar = \App\Support\SellerHub::avatar($listing);
                            @endphp
                            <tr
                                x-show="matches(rows[{{ $loop->index }}])"
                                class="transition hover:bg-gray-50"
                            >
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-xs font-black {{ $avatar['tone'] }}">{{ $avatar['initials'] }}</span>
                                        <span class="min-w-0">
                                            <span class="block text-sm font-bold text-gray-900">{{ $listing['name'] }}</span>
                                            <span class="block text-xs text-gray-500">{{ $listing['category'] }}</span>
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col gap-1">
                                        <x-ui.quantity-stepper model="stocks[{{ $listing['id'] }}]" :min="0" />
                                        <span
                                            class="text-[11px] font-bold"
                                            :class="Number(stocks[{{ $listing['id'] }}]) === 0 ? 'text-red-600' : (Number(stocks[{{ $listing['id'] }}]) < 5 ? 'text-orange-600' : 'text-gray-400')"
                                            x-text="Number(stocks[{{ $listing['id'] }}]) === 0 ? 'Out of stock' : (Number(stocks[{{ $listing['id'] }}]) < 5 ? 'Low stock' : 'In stock')"
                                        ></span>
                                        <button type="button" x-show="changed({{ $listing['id'] }})" x-cloak @click="saveStock({{ $listing['id'] }})" :disabled="saving === {{ $listing['id'] }}"
                                                class="mt-1 inline-flex w-fit items-center rounded-lg bg-brand px-3 py-1 text-[11px] font-bold text-white transition hover:opacity-90 disabled:opacity-50">
                                            <span x-text="saving === {{ $listing['id'] }} ? 'Saving…' : 'Save stock'"></span>
                                        </button>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center gap-4">
                                        {{-- Both jobs open the editor for now; the full listing form owns stock and status. --}}
                                        <button type="button" @click="$dispatch('open-listing-modal', { mode: 'edit', id: {{ $listing['id'] }} })" class="text-sm font-bold text-brand hover:underline">Edit Stock Count</button>
                                        <button type="button" @click="$dispatch('open-listing-modal', { mode: 'edit', id: {{ $listing['id'] }} })" class="text-sm font-bold text-brand hover:underline">Edit Status</button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div x-show="visibleCount === 0" x-cloak class="p-5 text-center">
                <x-ui.empty-state title="No products match" message="Try a different search or clear the filters." icon="search" />
                <button type="button" @click="query = ''; stockFilter = 'all'; tag = 'all'" class="mt-4 inline-flex items-center justify-center rounded-xl border border-brand px-4 py-2 text-xs font-bold text-brand transition hover:bg-brand hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">Clear filters</button>
            </div>
            <x-seller.pagination summary="Showing {{ count($sellerListings) }} of {{ count($sellerListings) }} products" :pages="[1]" :current="1" />
        </div>

        {{-- Summary tiles --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 sm:gap-6">
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 flex items-center gap-4">
                <div class="p-3 rounded-2xl bg-blue-50 text-blue-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500">Total SKU</p>
                    <p class="text-lg font-bold text-gray-900">{{ count($sellerListings) }} Items</p>
                </div>
            </div>
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 flex items-center gap-4">
                <div class="p-3 rounded-2xl bg-red-50 text-red-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500">Low Stock Alerts</p>
                    <p class="text-lg font-bold text-gray-900"><span x-text="lowCount"></span> Items</p>
                </div>
            </div>
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 flex items-center gap-4">
                <div class="p-3 rounded-2xl bg-green-50 text-green-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500">Fully Stocked</p>
                    <p class="text-lg font-bold text-gray-900"><span x-text="inCount"></span> Items</p>
                </div>
            </div>
        </div>
    </div>
</x-seller-layout>

