<x-seller-layout>
    <x-slot name="title">Products</x-slot>

    @php
        $sellerListings = \App\Support\Mock\MockSellerListings::all();
        $activeCount = count(array_filter($sellerListings, fn ($l) => $l['status'] === 'Active'));
        $totalCount = count($sellerListings);
        $archivedMap = array_fill_keys(collect($sellerListings)->pluck('id')->all(), false);
        $listingsById = [];
        foreach ($sellerListings as $listing) {
            $listingsById[$listing['id']] = \App\Support\Mock\MockSellerListings::listingPayload($listing);
        }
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
            matchesQuery(name, category) {
                const needle = this.query.trim().toLowerCase();
                if (!needle) return true;
                return String(name).toLowerCase().includes(needle) || String(category).toLowerCase().includes(needle);
            },
            matches(row) {
                if (this.archived[row.id]) return false;
                if (this.status !== 'all' && String(row.status).toLowerCase() !== this.status) return false;
                if (this.type !== 'all' && row.category !== this.type) return false;
                return this.matchesQuery(row.name, row.category);
            },
            archive(id) { if (id != null) this.archived[id] = true; },
            restoreAll() { Object.keys(this.archived).forEach((id) => { this.archived[id] = false; }); }
        }"
        class="space-y-6"
        x-on:open-archive-listing-confirmed.window="archive($event.detail && $event.detail.id)"
    >
        {{-- Header --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-black tracking-tight text-gray-900">View your Product</h2>
                <p class="text-sm text-gray-500">Welcome back! Here is what's happening with your store today!</p>
            </div>
            <button type="button" @click="$dispatch('open-listing-modal', { mode: 'create' })" class="inline-flex w-fit items-center gap-2 rounded-xl bg-brand px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add New Product
            </button>
        </div>

        {{-- KPI tiles --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-6">
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Total Products</p>
                <p class="mt-1 text-4xl font-black tracking-tight text-gray-900">{{ $totalCount }}</p>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Active Listing</p>
                <p class="mt-1 text-4xl font-black tracking-tight text-gray-900">{{ $activeCount }}</p>
            </div>
        </div>

        {{-- Archive notice --}}
        <p x-show="archivedCount > 0" x-cloak class="flex items-center gap-3 rounded-xl border border-yellow-200 bg-yellow-50 px-4 py-3 text-sm font-medium text-yellow-800" role="status">
            <span x-text="archivedCount"></span>&nbsp;listing(s) archived on this page.
            <button type="button" @click="restoreAll()" class="ml-auto rounded-lg border border-yellow-300 px-3 py-1 text-xs font-bold text-yellow-800 hover:bg-yellow-100">Restore all</button>
        </p>

        {{-- Toolbar --}}
        <div class="flex flex-col gap-3 rounded-2xl border border-gray-200 bg-white p-4 shadow-sm md:flex-row md:items-center">
            <div class="relative flex-1">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </span>
                <input type="search" x-model="query" placeholder="Search products..." aria-label="Search products" class="h-11 w-full rounded-xl border border-gray-200 bg-gray-50 pl-9 pr-4 text-sm outline-none transition focus:border-brand focus:bg-white focus:ring-brand">
            </div>
            <select x-model="status" aria-label="Filter by status" class="h-11 rounded-xl border border-gray-200 bg-white px-4 text-sm text-gray-700 outline-none focus:border-brand focus:ring-brand">
                <option value="all">All statuses</option>
                <option value="active">Active</option>
                <option value="sold">Sold</option>
            </select>
            <select x-model="type" aria-label="Filter by type" class="h-11 rounded-xl border border-gray-200 bg-white px-4 text-sm text-gray-700 outline-none focus:border-brand focus:ring-brand">
                <option value="all">All product types</option>
                @foreach(collect($sellerListings)->pluck('category')->unique()->values() as $category)
                    <option value="{{ $category }}">{{ $category }}</option>
                @endforeach
            </select>
        </div>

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
                                $avatar = \App\Support\Mock\MockSellerListings::avatar($listing);
                            @endphp
                            <tr
                                x-show='matches({{ json_encode(['id' => $listing['id'], 'name' => $listing['name'], 'category' => $listing['category'], 'status' => $listing['status']]) }})'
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
                                <td class="px-6 py-4"><x-ui.status-badge :status="$listing['status']" /></td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center gap-4">
                                        {{-- TODO(backend): wire edit to the real update endpoint; archive is a stub confirmed via dialog. --}}
                                        <button type="button" @click="$dispatch('open-listing-modal', { mode: 'edit', id: {{ $listing['id'] }} })" class="text-sm font-bold text-brand hover:underline">Edit</button>
                                        <button type="button" @click="$dispatch('open-archive-listing', { id: {{ $listing['id'] }} })" data-archive="{{ $listing['id'] }}" class="text-sm font-bold text-red-600 hover:underline">Archive</button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{-- Pagination is static for the scaffold --}}
            <div class="flex flex-col items-center justify-between gap-3 border-t border-gray-100 px-4 py-3 sm:flex-row">
                <p class="text-xs font-medium text-gray-500">Showing {{ $totalCount }} of {{ $totalCount }} products</p>
                <nav class="flex items-center gap-2" aria-label="Pagination">
                    <span aria-disabled="true" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-300">Previous</span>
                    <span class="rounded-lg border border-brand bg-brand px-3 py-1.5 text-xs font-bold text-white" aria-current="page">1</span>
                    {{-- TODO(manual): wire real pagination when the backend returns paginated listings. --}}
                    <span aria-disabled="true" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-300">Next</span>
                </nav>
            </div>
        </div>
    </div>
</x-seller-layout>

