<x-main-layout>
    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="mb-6">
            <p class="text-xs font-semibold uppercase tracking-wider text-brand">Platform Administration</p>
            <h1 class="text-2xl font-bold text-gray-900">Catalog and meet-up spots</h1>
            <p class="text-sm text-gray-500">Categories sellers can pick, the campus safe zones buyers meet at, and moderation of any listing.</p>
            <div class="mt-3">@include('admin.partials.nav', ['active' => 'catalog'])</div>
        </div>

        @if (session('status'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ $errors->first() }}</div>
        @endif

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            {{-- Categories --}}
            <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-bold text-gray-900">Categories</h2>
                <form method="POST" action="{{ route('admin.categories.store') }}" class="mt-3 flex flex-wrap gap-2">
                    @csrf
                    <input name="name" required maxlength="100" placeholder="New category" aria-label="New category name" class="min-w-0 flex-1 rounded-lg border-gray-300 text-sm">
                    <select name="kind" aria-label="Kind" class="rounded-lg border-gray-300 text-sm">
                        @foreach ($kinds as $kind)<option value="{{ $kind }}">{{ ucfirst($kind) }}</option>@endforeach
                    </select>
                    <button class="rounded-lg bg-brand px-3 py-2 text-xs font-semibold text-white hover:opacity-90">Add</button>
                </form>
                <ul class="mt-4 divide-y divide-gray-100">
                    @foreach ($categories as $category)
                        <li class="py-2" x-data="{ edit: false }">
                            <div class="flex items-center justify-between gap-2 text-sm" x-show="!edit">
                                <span class="font-medium text-gray-900">{{ $category->name }} <span class="text-xs text-gray-400">{{ $category->kind }} · {{ $category->products_count }} listings</span></span>
                                <button type="button" @click="edit = true" class="text-xs font-semibold text-brand hover:underline">Rename</button>
                            </div>
                            <form x-show="edit" x-cloak method="POST" action="{{ route('admin.categories.update', $category) }}" class="flex flex-wrap gap-2">
                                @csrf
                                @method('PATCH')
                                <input name="name" value="{{ $category->name }}" required maxlength="100" aria-label="Category name" class="min-w-0 flex-1 rounded-lg border-gray-300 text-sm">
                                <select name="kind" aria-label="Kind" class="rounded-lg border-gray-300 text-sm">
                                    @foreach ($kinds as $kind)<option value="{{ $kind }}" @selected($category->kind === $kind)>{{ ucfirst($kind) }}</option>@endforeach
                                </select>
                                <button class="rounded-lg bg-brand px-3 py-1.5 text-xs font-semibold text-white">Save</button>
                                <button type="button" @click="edit = false" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-600">Cancel</button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            </section>

            {{-- Safe zones --}}
            <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-bold text-gray-900">Campus safe zones</h2>
                <p class="text-xs text-gray-500">Every order is handed over at one of these. Hidden zones disappear from checkout; old orders keep them.</p>
                <form method="POST" action="{{ route('admin.zones.store') }}" class="mt-3 flex flex-wrap gap-2">
                    @csrf
                    <select name="campus_id" aria-label="Campus" class="rounded-lg border-gray-300 text-sm">
                        @foreach ($campuses as $campus)<option value="{{ $campus->campus_id }}">{{ $campus->name }}</option>@endforeach
                    </select>
                    <input name="name" required maxlength="120" placeholder="e.g. Library entrance" aria-label="Safe zone name" class="min-w-0 flex-1 rounded-lg border-gray-300 text-sm">
                    <button class="rounded-lg bg-brand px-3 py-2 text-xs font-semibold text-white hover:opacity-90">Add</button>
                </form>
                <ul class="mt-4 divide-y divide-gray-100">
                    @foreach ($zones as $zone)
                        <li class="flex items-center justify-between gap-2 py-2 text-sm">
                            <span class="{{ $zone->is_active ? 'text-gray-900' : 'text-gray-400 line-through' }}">{{ $zone->name }} <span class="text-xs text-gray-400 no-underline">{{ $zone->campus?->name }} · {{ $zone->meetups_count }} meet-ups</span></span>
                            <form method="POST" action="{{ route('admin.zones.toggle', $zone) }}">
                                @csrf
                                @method('PATCH')
                                <button class="rounded-lg border border-gray-200 px-3 py-1 text-xs font-semibold text-gray-600 hover:bg-gray-50">{{ $zone->is_active ? 'Hide' : 'Show' }}</button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            </section>
        </div>

        {{-- Listing moderation --}}
        <section class="mt-6 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-base font-bold text-gray-900">Listings</h2>
                <form method="GET" class="flex gap-2">
                    <input type="search" name="q" value="{{ $search }}" placeholder="Search listing or store" aria-label="Search listings" class="rounded-lg border-gray-300 text-sm">
                    <button class="rounded-lg border border-gray-200 px-3 py-2 text-xs font-semibold text-gray-600">Search</button>
                </form>
            </div>
            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                        <tr><th class="px-3 py-2">Listing</th><th class="px-3 py-2">Store</th><th class="px-3 py-2">Price</th><th class="px-3 py-2">Stock</th><th class="px-3 py-2">Status</th><th class="px-3 py-2 text-right">Moderation</th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($listings as $product)
                            <tr class="align-top">
                                <td class="px-3 py-2"><a href="{{ route('products.show', $product->product_id) }}" class="font-medium text-gray-900 hover:text-brand">{{ $product->name }}</a><span class="block text-xs text-gray-400">{{ $product->category?->name }}</span></td>
                                <td class="px-3 py-2 text-gray-600">{{ $product->store?->store_name }}</td>
                                <td class="px-3 py-2 text-gray-900">₱{{ number_format((float) $product->price, 2) }}</td>
                                <td class="px-3 py-2 text-gray-600">{{ $product->stock_count }}</td>
                                <td class="px-3 py-2"><span class="rounded-full px-2 py-0.5 text-xs font-semibold capitalize {{ $product->status === 'active' ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-600' }}">{{ $product->status }}</span></td>
                                <td class="px-3 py-2 text-right">
                                    <form method="POST" action="{{ route('admin.listings.moderate', $product) }}" class="ml-auto flex max-w-xs justify-end gap-2">
                                        @csrf
                                        @method('PATCH')
                                        @if ($product->status === 'archived')
                                            <input type="hidden" name="status" value="active">
                                            <button class="rounded-lg border border-gray-200 px-3 py-1 text-xs font-semibold text-gray-600 hover:bg-gray-50">Restore</button>
                                        @else
                                            <input type="hidden" name="status" value="archived">
                                            <input name="reason" maxlength="200" placeholder="Reason (sent to owner)" aria-label="Reason" class="w-40 rounded-lg border-gray-300 text-xs">
                                            <button class="rounded-lg bg-red-600 px-3 py-1 text-xs font-semibold text-white hover:opacity-90">Hide</button>
                                        @endif
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-3 py-6 text-center text-gray-500">No listings found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $listings->links() }}</div>
        </section>
    </div>
</x-main-layout>
