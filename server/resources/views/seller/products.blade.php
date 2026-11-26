<x-seller-layout>
    <x-slot name="title">Products</x-slot>

    @php
        // $sellerListings and $listingsById come from Seller\HubController (App\Support\SellerHub).
        $activeCount = count(array_filter($sellerListings, fn ($l) => $l['status'] === 'Active'));
        $totalCount = count($sellerListings);
        $archivedMap = array_fill_keys(collect($sellerListings)->pluck('id')->all(), false);
    @endphp

    <x-products.listing-form-modal mode="create" :can-manage-listing="true" :listings-by-id="$listingsById" />
    <x-ui.confirm-dialog
        event="open-archive-listing"
        title="Archive this listing?"
        message="It will be hidden from buyers but kept in your inventory."
        confirm-label="Archive"
    />

    <div
        x-data="{
            query: '',
            status: 'all',
            type: 'all',
            archived: @js($archivedMap),
            get archivedCount() { return Object.values(this.archived).filter(Boolean).length; },
            rows: @js(collect($sellerListings)->map(fn ($l) => ['id' => $l['id'], 'name' => $l['name'], 'category' => $l['category'], 'status' => $l['status']])->values()->all()),
            get visibleCount() { return this.rows.filter((row) => this.matches(row)).length; },
            matchesQuery(name, category) {
                const needle = this.query.trim().toLowerCase();
                if (!needle) return true;
                return String(name).toLowerCase().includes(needle) || String(category).toLowerCase().includes(needle);
            },
            matches(row) {
                const isArchived = !!this.archived[row.id];
                if (this.status === 'archived') {
                    if (!isArchived) return false;
                } else {
                    if (isArchived) return false;
                    if (this.status !== 'all' && String(row.status).toLowerCase() !== this.status) return false;
                }
                if (this.type !== 'all' && row.category !== this.type) return false;
                return this.matchesQuery(row.name, row.category);
            },
            archive(id) { if (id != null) { this.archived[id] = true; document.getElementById('archive-listing-' + id)?.submit(); } },
            restoreAll() { Object.keys(this.archived).forEach((id) => { this.archived[id] = false; }); this.$dispatch('toast', { message: 'Archived listings restored.' }); }
        }"
        class="space-y-6"
        x-on:open-archive-listing-confirmed.window="archive($event.detail && $event.detail.id)"
        x-init="@if (session('status')) $nextTick(() => $dispatch('toast', { message: @js(session('status')) })) @endif"
    >
        {{-- Header --}}
        <x-seller.page-header
            title="Products"
            subtitle="Manage your listings, track performance, and update product details."
        >
            <x-slot name="actions">
                <button type="button" @click="$dispatch('open-listing-modal', { mode: 'create' })" class="inline-flex items-center gap-2 rounded-xl bg-brand px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Add New Product
                </button>
            </x-slot>
        </x-seller.page-header>

        {{-- KPI tiles --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-6">
            <x-seller.stat-card label="Total Products" :value="$totalCount" />
            <x-seller.stat-card label="Active Listings" :value="$activeCount" />
        </div>

        {{-- Archive notice --}}
        <p x-show="archivedCount > 0" x-cloak class="flex items-center gap-3 rounded-xl border border-yellow-200 bg-yellow-50 px-4 py-3 text-sm font-medium text-yellow-800" role="status">
            <span x-text="archivedCount"></span>&nbsp;listing(s) archived — view them with the "Archived" filter.
            <button type="button" @click="restoreAll()" class="ml-auto rounded-lg border border-yellow-300 px-3 py-1 text-xs font-bold text-yellow-800 hover:bg-yellow-100">Restore all</button>
        </p>

        {{-- Toolbar --}}
        <x-seller.filter-bar>
            <x-seller.search-input model="query" placeholder="Search products..." aria-label="Search products" />
            <x-seller.select model="status" aria-label="Filter by status">
                <option value="all">All statuses</option>
                <option value="active">Active</option>
                <option value="sold">Sold</option>
                <option value="archived">Archived</option>
            </x-seller.select>
            <x-seller.select model="type" aria-label="Filter by type">
                <option value="all">All product types</option>
                @foreach(collect($sellerListings)->pluck('category')->unique()->values() as $category)
                    <option value="{{ $category }}">{{ $category }}</option>
                @endforeach
            </x-seller.select>
        </x-seller.filter-bar>

        {{-- Listings table --}}
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead class="border-b border-gray-100 bg-brand/5 text-gray-500">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-[11px] font-black uppercase tracking-wider">Product Content</th>
                            <th scope="col" class="px-6 py-4 text-[11px] font-black uppercase tracking-wider">Product Type</th>
                            <th scope="col" class="px-6 py-4 text-[11px] font-black uppercase tracking-wider">Status</th>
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
                                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl text-xs font-black {{ $avatar['tone'] }}">{{ $avatar['initials'] }}</span>
                                        <span class="min-w-0">
                                            <span class="block truncate text-sm font-bold text-gray-900">{{ $listing['name'] }}</span>
                                            <span class="block text-xs text-gray-500">Posted: {{ $listing['posted'] }}</span>
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $listing['category'] }}</td>
                                <td class="px-6 py-4">
                                    <span x-show="!archived[{{ $listing['id'] }}]"><x-ui.status-badge :status="$listing['status']" /></span>
                                    <span x-show="archived[{{ $listing['id'] }}]" x-cloak class="inline-flex rounded-full border border-gray-300 bg-gray-100 px-2 py-0.5 text-[10px] font-bold text-gray-600">Archived</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center gap-4">
                                        {{-- Edit opens the listing modal (saves via POST /listings/{id}); Archive submits the form below. --}}
                                        <form id="archive-listing-{{ $listing['id'] }}" method="POST" action="{{ route('listings.status', $listing['id']) }}" class="hidden">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="archived">
                                            <input type="hidden" name="return" value="back">
                                        </form>
                                        <button type="button" @click="$dispatch('open-listing-modal', { mode: 'edit', id: {{ $listing['id'] }} })" class="text-sm font-bold text-brand hover:underline">Edit</button>
                                        <button type="button" x-show="!archived[{{ $listing['id'] }}]" @click="$dispatch('open-archive-listing', { id: {{ $listing['id'] }} })" data-archive="{{ $listing['id'] }}" class="text-sm font-bold text-red-600 hover:underline">Archive</button>
                                        <button type="button" x-show="archived[{{ $listing['id'] }}]" x-cloak @click="archived[{{ $listing['id'] }}] = false" class="text-sm font-bold text-brand hover:underline">Restore</button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div x-show="visibleCount === 0" x-cloak class="p-5 text-center">
                <x-ui.empty-state title="No products match" message="Try a different search or clear the filters." icon="search" />
                <button type="button" @click="query = ''; status = 'all'; type = 'all'" class="mt-4 inline-flex items-center justify-center rounded-xl border border-brand px-4 py-2 text-xs font-bold text-brand transition hover:bg-brand hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">Clear filters</button>
            </div>
            <x-seller.pagination summary="Showing {{ $totalCount }} of {{ $totalCount }} products" :pages="[1]" :current="1" />
        </div>
    </div>
</x-seller-layout>

