<x-admin.layout
    active="catalog"
    title="Catalog and meet-up spots"
    subtitle="Categories sellers can pick, the campus safe zones buyers meet at, and moderation of any listing."
>
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        {{-- Categories --}}
        <section class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
            <h2 class="text-base font-bold text-gray-900">Categories</h2>
            <form method="POST" action="{{ route('admin.categories.store') }}" class="mt-3 flex flex-wrap gap-2">
                @csrf
                <input name="name" required maxlength="100" placeholder="New category" aria-label="New category name" class="min-w-0 flex-1 rounded-lg border-gray-300 text-sm shadow-sm focus:border-brand focus:ring-brand">
                <select name="kind" aria-label="Kind" class="rounded-lg border-gray-300 text-sm shadow-sm focus:border-brand focus:ring-brand">
                    @foreach ($kinds as $kind)<option value="{{ $kind }}">{{ ucfirst($kind) }}</option>@endforeach
                </select>
                <button class="rounded-lg bg-brand px-4 py-2 text-xs font-semibold text-white transition hover:opacity-90">Add</button>
            </form>
            <ul class="mt-4 divide-y divide-gray-100">
                @foreach ($categories as $category)
                    <li class="py-2.5" x-data="{ edit: false }">
                        <div class="flex items-center justify-between gap-2 text-sm" x-show="!edit">
                            <span class="min-w-0 break-words font-medium text-gray-900">{{ $category->name }} <span class="ml-1 text-xs font-normal text-gray-400">{{ $category->kind }} · {{ $category->products_count }} listings</span></span>
                            <button type="button" @click="edit = true" class="shrink-0 text-xs font-semibold text-brand hover:underline">Rename</button>
                        </div>
                        <form x-show="edit" x-cloak method="POST" action="{{ route('admin.categories.update', $category) }}" class="flex flex-wrap gap-2">
                            @csrf
                            @method('PATCH')
                            <input name="name" value="{{ $category->name }}" required maxlength="100" aria-label="Category name" class="min-w-0 flex-1 rounded-lg border-gray-300 text-sm shadow-sm focus:border-brand focus:ring-brand">
                            <select name="kind" aria-label="Kind" class="rounded-lg border-gray-300 text-sm shadow-sm focus:border-brand focus:ring-brand">
                                @foreach ($kinds as $kind)<option value="{{ $kind }}" @selected($category->kind === $kind)>{{ ucfirst($kind) }}</option>@endforeach
                            </select>
                            <button class="rounded-lg bg-brand px-3 py-1.5 text-xs font-semibold text-white transition hover:opacity-90">Save</button>
                            <button type="button" @click="edit = false" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-600 transition hover:bg-gray-50">Cancel</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        </section>

        {{-- Safe zones --}}
        <section class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
            <h2 class="text-base font-bold text-gray-900">Campus safe zones</h2>
            <p class="mt-0.5 text-xs text-gray-500">Every order is handed over at one of these. Hidden zones disappear from checkout; old orders keep them.</p>
            <form method="POST" action="{{ route('admin.zones.store') }}" class="mt-3 flex flex-wrap gap-2">
                @csrf
                <select name="campus_id" aria-label="Campus" class="rounded-lg border-gray-300 text-sm shadow-sm focus:border-brand focus:ring-brand">
                    @foreach ($campuses as $campus)<option value="{{ $campus->campus_id }}">{{ $campus->name }}</option>@endforeach
                </select>
                <input name="name" required maxlength="120" placeholder="e.g. Library entrance" aria-label="Safe zone name" class="min-w-0 flex-1 rounded-lg border-gray-300 text-sm shadow-sm focus:border-brand focus:ring-brand">
                <button class="rounded-lg bg-brand px-4 py-2 text-xs font-semibold text-white transition hover:opacity-90">Add</button>
            </form>
            <ul class="mt-4 divide-y divide-gray-100">
                @foreach ($zones as $zone)
                    <li class="flex items-center justify-between gap-2 py-2.5 text-sm">
                        <span class="min-w-0 break-words {{ $zone->is_active ? 'font-medium text-gray-900' : 'text-gray-400 line-through' }}">{{ $zone->name }} <span class="ml-1 text-xs font-normal text-gray-400 no-underline">{{ $zone->campus?->name }} · {{ $zone->meetups_count }} meet-ups</span></span>
                        <form method="POST" action="{{ route('admin.zones.toggle', $zone) }}" class="shrink-0">
                            @csrf
                            @method('PATCH')
                            <button class="rounded-lg border border-gray-200 px-3 py-1 text-xs font-semibold text-gray-600 transition hover:bg-gray-50">{{ $zone->is_active ? 'Hide' : 'Show' }}</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>

    {{-- Listing moderation --}}
    <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-gray-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-base font-bold text-gray-900">Listings</h2>
            <form method="GET" class="flex flex-wrap items-center gap-2">
                <input type="search" name="q" maxlength="50" value="{{ $search }}" placeholder="Search listing or store" aria-label="Search listings" class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-brand focus:ring-brand sm:w-64">
                <button class="rounded-lg bg-brand px-4 py-2 text-xs font-semibold text-white transition hover:opacity-90">Search</button>
                @if ($search !== '')
                    <a href="{{ route('admin.catalog.index') }}" class="rounded-lg border border-gray-200 px-3 py-2 text-xs font-semibold text-gray-600 transition hover:bg-gray-50">Clear</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto lg:overflow-x-visible">
            <table class="w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-3 py-3">Listing</th>
                        <th class="px-3 py-3">Store</th>
                        <th class="whitespace-nowrap px-3 py-3 text-right">Price</th>
                        <th class="whitespace-nowrap px-3 py-3 text-right">Stock</th>
                        <th class="whitespace-nowrap px-3 py-3">Status</th>
                        <th class="whitespace-nowrap px-3 py-3 text-right">Moderation</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($listings as $product)
                        <tr class="align-top transition-colors hover:bg-gray-50/60">
                            <td class="break-words px-3 py-3">
                                <a href="{{ route('products.show', $product->product_id) }}" class="font-medium text-gray-900 hover:text-brand">{{ $product->name }}</a>
                                <span class="block text-xs text-gray-400">{{ $product->category?->name }}</span>
                            </td>
                            <td class="break-words px-3 py-3 text-gray-600">{{ $product->store?->store_name }}</td>
                            <td class="whitespace-nowrap px-3 py-3 text-right font-semibold text-gray-900">₱{{ number_format((float) $product->price, 2) }}</td>
                            <td class="whitespace-nowrap px-3 py-3 text-right text-gray-600">{{ $product->stock_count }}</td>
                            <td class="whitespace-nowrap px-3 py-3">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold capitalize {{ $product->status === 'active' ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-600' }}">{{ $product->status }}</span>
                            </td>
                            <td class="px-3 py-3 text-right">
                                <form method="POST" action="{{ route('admin.listings.moderate', $product) }}" class="ml-auto flex flex-wrap justify-end gap-1.5">
                                    @csrf
                                    @method('PATCH')
                                    @if ($product->status === 'archived')
                                        <input type="hidden" name="status" value="active">
                                        <button class="rounded-lg border border-gray-200 px-2.5 py-1 text-xs font-semibold text-gray-600 transition hover:bg-gray-50">Restore</button>
                                    @else
                                        <input type="hidden" name="status" value="archived">
                                        <input name="reason" maxlength="200" placeholder="Reason (sent to owner)" aria-label="Reason" class="w-36 rounded-lg border-gray-300 text-xs shadow-sm focus:border-brand focus:ring-brand">
                                        <button class="rounded-lg bg-red-600 px-2.5 py-1 text-xs font-semibold text-white transition hover:opacity-90">Hide</button>
                                    @endif
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-sm text-gray-500">No listings found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($listings->hasPages())
            <div class="border-t border-gray-100 px-5 py-3.5">
                {{ $listings->links() }}
            </div>
        @endif
    </section>
</x-admin.layout>
