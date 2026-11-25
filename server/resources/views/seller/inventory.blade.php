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

        {{-- Summary tiles (computed live from the table) --}}
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5 sm:gap-6">
            <x-seller.stat-card label="Total SKU" :value="count($sellerListings)" unit="items" />
            <x-seller.stat-card label="Total Units" :value="null" bind="totalUnits" unit="items" />
            <x-seller.stat-card label="Low Stock Alerts" :value="null" bind="lowCount" unit="items" tone="warning" />
            <x-seller.stat-card label="Out of Stock" :value="null" bind="outCount" unit="items" tone="danger" />
            <x-seller.stat-card label="Fully Stocked" :value="null" bind="inCount" unit="items" tone="green" />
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
                                    {{-- Stock is edited inline above; this opens the full listing editor. --}}
                                    <button type="button" @click="$dispatch('open-listing-modal', { mode: 'edit', id: {{ $listing['id'] }} })" class="text-sm font-bold text-brand hover:underline">Edit Details</button>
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
    </div>
</x-seller-layout>

