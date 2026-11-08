<x-seller-layout>
    <x-slot name="title">Inventory Management</x-slot>

    @php
        $sellerListings = \App\Support\Mock\MockSellerListings::all();
        $tags = collect($sellerListings)->pluck('tag')->unique()->values();
        $initialStocks = collect($sellerListings)->mapWithKeys(fn ($l) => [$l['id'] => (int) $l['stock']])->all();
        $listingsById = [];
        foreach ($sellerListings as $listing) {
            $listingsById[$listing['id']] = \App\Support\Mock\MockSellerListings::listingPayload($listing);
        }
    @endphp

    <x-products.listing-form-modal mode="create" :can-manage-listing="true" :listings-by-id="$listingsById" />

    <div
        x-data="{
            query: '',
            stockFilter: 'all',
            tag: 'all',
            stocks: @js($initialStocks),
            get totalUnits() { return Object.values(this.stocks).reduce((sum, n) => sum + Number(n || 0), 0); },
            get lowCount() { return Object.values(this.stocks).filter((n) => Number(n) > 0 && Number(n) < 5).length; },
            get outCount() { return Object.values(this.stocks).filter((n) => Number(n) === 0).length; },
            get inCount() { return Object.values(this.stocks).filter((n) => Number(n) >= 5).length; },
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
        <div>
            <h2 class="text-2xl font-black tracking-tight text-gray-900">Inventory Management</h2>
            <p class="text-sm text-gray-500">Track your stock levels and update product availability.</p>
        </div>

        {{-- KPI tiles (computed live from the table) --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 sm:gap-6">
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Total Inventory</p>
                <p class="mt-1 text-3xl font-black tracking-tight text-gray-900"><span x-text="totalUnits"></span> <span class="text-base font-bold text-gray-500">items</span></p>
            </div>
            <div class="rounded-2xl border border-orange-200 bg-orange-50 p-5 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-wider text-orange-700">Low Stock Count</p>
                <p class="mt-1 text-3xl font-black tracking-tight text-orange-700"><span x-text="lowCount"></span> <span class="text-base font-bold">items</span></p>
            </div>
            <div class="rounded-2xl border border-red-200 bg-red-50 p-5 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-wider text-red-700">Out of Stock</p>
                <p class="mt-1 text-3xl font-black tracking-tight text-red-700"><span x-text="outCount"></span> <span class="text-base font-bold">items</span></p>
            </div>
        </div>

        {{-- Toolbar --}}
        <div class="flex flex-col gap-3 rounded-2xl border border-gray-200 bg-white p-4 shadow-sm md:flex-row md:items-center">
            <div class="relative flex-1">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </span>
                <input type="search" x-model="query" placeholder="Search products..." aria-label="Search products" class="h-11 w-full rounded-xl border border-gray-200 bg-gray-50 pl-9 pr-4 text-sm outline-none transition focus:border-brand focus:bg-white focus:ring-brand">
            </div>
            <select x-model="stockFilter" aria-label="Filter by stock status" class="h-11 rounded-xl border border-gray-200 bg-white px-4 text-sm text-gray-700 outline-none focus:border-brand focus:ring-brand">
                <option value="all">All stock statuses</option>
                <option value="in">In Stock (5+)</option>
                <option value="low">Low Stock (&lt; 5)</option>
                <option value="out">Out of Stock</option>
            </select>
            <select x-model="tag" aria-label="Filter by tag" class="h-11 rounded-xl border border-gray-200 bg-white px-4 text-sm text-gray-700 outline-none focus:border-brand focus:ring-brand">
                <option value="all">All tags</option>
                @foreach($tags as $t)
                    <option value="{{ $t }}">{{ $t }}</option>
                @endforeach
            </select>
        </div>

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
                                $avatar = \App\Support\Mock\MockSellerListings::avatar($listing);
                                $rowPayload = ['id' => $listing['id'], 'name' => $listing['name'], 'tag' => $listing['tag']];
                            @endphp
                            <tr
                                x-show='matches({{ json_encode($rowPayload) }})'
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
                                        {{-- TODO(backend): quantity changes are local-only stubs; PUT per line once the endpoint exists. --}}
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
            <div class="flex flex-col items-center justify-between gap-3 border-t border-gray-100 px-4 py-3 sm:flex-row">
                <p class="text-xs font-medium text-gray-500">Showing {{ count($sellerListings) }} of {{ count($sellerListings) }} products</p>
                <nav class="flex items-center gap-2" aria-label="Pagination">
                    <span aria-disabled="true" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-300">Previous</span>
                    <span class="rounded-lg border border-brand bg-brand px-3 py-1.5 text-xs font-bold text-white" aria-current="page">1</span>
                    {{-- TODO(manual): wire real pagination when the backend returns paginated inventory. --}}
                    <span aria-disabled="true" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-300">Next</span>
                </nav>
            </div>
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

