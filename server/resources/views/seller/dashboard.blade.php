<x-seller-layout>
    <x-slot name="title">Dashboard</x-slot>

    @php
        // Everything below comes from Seller\HubController (App\Support\SellerHub::dashboard):
        // $sellerListings, $stats, $rangeLabel, $chartPoints, $pointsAttr, $axisTicks, $axisLabels, $axisLabelsCompact,
        // $everyOtherDayIndexes, $everyThirdDayIndexes, $categories, $topSelling, $recentOrders, $activity, $lowStockCount
        $byId = collect($sellerListings)->keyBy('id');
        $sellerName = trim((string) (auth()->user()->name ?? 'Seller'));
        $sellerName = $sellerName !== '' ? $sellerName : 'Seller';
    @endphp

    <x-products.listing-form-modal mode="create" :can-manage-listing="true" />

    <div class="space-y-6 lg:space-y-8">
        {{-- Welcome header --}}
        <x-seller.page-header
            :title="'Welcome back, '.$sellerName.'!'"
            subtitle="Here's what's happening in your store today."
        />

        {{-- Stats row --}}
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-2 xl:grid-cols-4 sm:gap-6">
            <x-ui.stat-card
                label="Total Sales"
                :value="'₱'.number_format($stats['sales'], 2)"
                :trend="$stats['salesTrend']"
                tone="brand"
                icon='<svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>'
            />
            <x-ui.stat-card
                label="Total Orders"
                :value="(string) $stats['orders']"
                :trend="$stats['ordersTrend']"
                tone="blue"
                icon='<svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>'
            />
            <x-ui.stat-card
                label="Total Customers"
                :value="(string) $stats['customers']"
                :trend="$stats['customersTrend']"
                tone="green"
                icon='<svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 100-8 4 4 0 000 8zm6 0a3 3 0 11-6 0"/></svg>'
            />
            <div class="bg-white p-4 sm:p-6 rounded-2xl border border-gray-200 shadow-sm flex flex-col justify-between gap-4 min-w-0">
                <div class="flex items-start justify-between gap-2">
                    <span class="text-xs sm:text-sm font-medium text-gray-500 sm:whitespace-nowrap">Low Stock Items</span>
                    <div class="shrink-0 p-1.5 sm:p-2 rounded-xl bg-yellow-50 text-yellow-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                </div>
                <div class="flex flex-col items-start gap-1 sm:flex-row sm:items-end sm:justify-between sm:gap-2">
                    <span class="text-2xl sm:text-3xl font-black text-gray-900">{{ $lowStockCount }}</span>
                    <a href="{{ route('seller.inventory') }}" class="inline-flex items-center gap-1 text-[11px] sm:text-xs font-bold text-brand hover:underline">
                        View Details
                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </div>

        {{-- Overview: chart + categories --}}
        <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
            {{-- Sales Overview --}}
            <section class="xl:col-span-2 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6" x-data>
                <x-seller.section-heading title="Sales Overview">
                    <x-slot name="actions">
                        <button type="button" @click="$dispatch('toast', { message: 'Showing the last 14 days.' })" aria-label="Date range {{ $rangeLabel }}" class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-gray-50 px-3 py-1.5 text-[11px] font-semibold text-gray-600 transition hover:border-gray-300 hover:text-gray-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            {{ $rangeLabel }}
                        </button>
                    </x-slot>
                </x-seller.section-heading>
                <div class="relative mt-6 h-48 sm:h-56" role="img" aria-label="Area chart of completed sales, {{ $rangeLabel }}; total ₱{{ number_format($stats['sales'], 2) }}">
                    <svg class="h-full w-full text-brand" viewBox="0 0 600 210" preserveAspectRatio="xMidYMid meet" aria-hidden="true">
                        <defs>
                            <linearGradient id="salesFill" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="currentColor" stop-opacity="0.25"/>
                                <stop offset="100%" stop-color="currentColor" stop-opacity="0.02"/>
                            </linearGradient>
                        </defs>
                        <g class="text-gray-200" stroke="currentColor" stroke-width="1">
                            <line x1="44" y1="20" x2="560" y2="20"/>
                            <line x1="44" y1="58" x2="560" y2="58"/>
                            <line x1="44" y1="96" x2="560" y2="96"/>
                            <line x1="44" y1="134" x2="560" y2="134"/>
                            <line x1="44" y1="172" x2="560" y2="172"/>
                        </g>
                        <polygon points="{{ $pointsAttr }} 520,172 56,172" fill="url(#salesFill)"/>
                        <polyline points="{{ $pointsAttr }}" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <text x="38" y="20" dominant-baseline="middle" text-anchor="end" class="fill-gray-400" font-size="10" font-weight="600">{{ $axisTicks[20] }}</text>
                        <text x="38" y="58" dominant-baseline="middle" text-anchor="end" class="fill-gray-400" font-size="10" font-weight="600">{{ $axisTicks[58] }}</text>
                        <text x="38" y="96" dominant-baseline="middle" text-anchor="end" class="fill-gray-400" font-size="10" font-weight="600">{{ $axisTicks[96] }}</text>
                        <text x="38" y="134" dominant-baseline="middle" text-anchor="end" class="fill-gray-400" font-size="10" font-weight="600">{{ $axisTicks[134] }}</text>
                        <text x="38" y="172" dominant-baseline="middle" text-anchor="end" class="fill-gray-400" font-size="10" font-weight="600">{{ $axisTicks[172] }}</text>
                        @foreach ($chartPoints as $p)
                            @php
                                $tx = max(4, min($p['x'] - 66, 600 - 132 - 4));
                            @endphp
                            <g class="group/point">
                                <circle cx="{{ $p['x'] }}" cy="{{ $p['y'] }}" r="3" fill="currentColor"/>
                                <title>{{ $p['date'] }} — ₱{{ number_format($p['sales']) }}</title>
                                <g class="pointer-events-none opacity-0 transition-opacity duration-150 group-hover/point:opacity-100 group-focus/point:opacity-100">
                                    <rect x="{{ $tx }}" y="{{ $p['y'] - 32 }}" width="132" height="21" rx="6" class="fill-gray-900"/>
                                    <text x="{{ $p['x'] }}" y="{{ $p['y'] - 20.5 }}" text-anchor="middle" dominant-baseline="middle" class="fill-white" font-size="9" font-weight="600">{{ $p['date'] }} · ₱{{ number_format($p['sales']) }}</text>
                                </g>
                            </g>
                        @endforeach
                        <g class="hidden sm:block">
                            @foreach ($everyOtherDayIndexes as $i)
                                <text x="{{ $chartPoints[$i]['x'] }}" y="198" text-anchor="middle" dominant-baseline="hanging" class="fill-gray-400" font-size="9" font-weight="600">{{ $axisLabels[$i] }}</text>
                            @endforeach
                        </g>
                        <g class="sm:hidden">
                            @foreach ($everyThirdDayIndexes as $i)
                                <text x="{{ $chartPoints[$i]['x'] }}" y="198" text-anchor="middle" dominant-baseline="hanging" class="fill-gray-400" font-size="9" font-weight="600">{{ $axisLabelsCompact[$i] }}</text>
                            @endforeach
                        </g>
                    </svg>
                </div>
                {{-- Completed sales per day (orders.completed_at), last 14 days. --}}
            </section>

            {{-- Top Selling Categories --}}
            <section class="flex flex-col rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
                <x-seller.section-heading title="Top Selling Categories">
                    <x-slot name="actions">
                        <a href="{{ route('seller.products') }}" class="text-xs font-bold text-brand hover:underline">View All &rarr;</a>
                    </x-slot>
                </x-seller.section-heading>
                <div class="flex flex-1 flex-col items-center justify-center gap-6 py-4">
                    <div class="relative h-28 w-28 shrink-0 sm:h-32 sm:w-32" role="img" aria-label="Donut chart of completed sales by category">
                        <div class="absolute inset-0 rounded-full" style="background: conic-gradient({{ $categories['gradient'] }})"></div>
                        <div class="absolute inset-4 flex flex-col items-center justify-center rounded-full bg-white text-center">
                            <span class="text-[9px] font-semibold uppercase tracking-wide text-gray-400">Total Sales</span>
                            <span class="text-sm font-black text-gray-900">₱{{ number_format($categories['total']) }}</span>
                        </div>
                    </div>
                    <ul class="grid w-full flex-1 grid-cols-1 content-center gap-y-2 text-xs">
                        @forelse ($categories['items'] as [$label, $pct, $color])
                            <li class="flex items-center justify-between gap-2">
                                <span class="flex items-center gap-2 text-gray-600"><span class="h-2.5 w-2.5 shrink-0 rounded-sm" style="background: {{ $color }}"></span>{{ $label }}</span>
                                <span class="font-semibold text-gray-900">{{ $pct }}</span>
                            </li>
                        @empty
                            <li class="text-center text-gray-400">No completed sales yet.</li>
                        @endforelse
                    </ul>
                </div>
                {{-- Completed sales per category (order_items x products x categories). --}}
            </section>
        </div>

        {{-- Top products + Recent activity --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            {{-- Top Selling Products --}}
            <section class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
                <x-seller.section-heading title="Top Selling Products">
                    <x-slot name="actions">
                        <a href="{{ route('seller.products') }}" class="text-xs font-bold text-brand hover:underline">View All &rarr;</a>
                    </x-slot>
                </x-seller.section-heading>
                <ul class="mt-4 divide-y divide-gray-100">
                    @forelse ($topSelling as $row)
                        @php
                            $avatar = \App\Support\SellerHub::avatar($row['listing']);
                            $revenue = $row['revenue'];
                        @endphp
                        <li class="flex items-center gap-3 py-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-xs font-black {{ $avatar['tone'] }}">{{ $avatar['initials'] }}</span>
                            <span class="min-w-0 flex-1">
                                <span class="block truncate text-sm font-semibold text-gray-900">{{ $row['listing']['name'] }}</span>
                                <span class="text-xs text-gray-500">{{ $row['sold'] }} sold</span>
                            </span>
                            <span class="text-sm font-bold text-gray-900">₱{{ number_format($revenue, 2) }}</span>
                        </li>
                    @empty
                        <li class="py-6 text-center text-sm text-gray-400">No completed sales yet.</li>
                    @endforelse
                </ul>
                {{-- Best sellers by completed quantity. --}}
            </section>

            {{-- Recent Activity --}}
            <section class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
                <x-seller.section-heading title="Recent Activity">
                    <x-slot name="actions">
                        <a href="{{ route('profile.edit', ['tab' => 'notifications']) }}" class="text-xs font-bold text-brand hover:underline">View All &rarr;</a>
                    </x-slot>
                </x-seller.section-heading>
                <ul class="mt-4 divide-y divide-gray-100">
                    @forelse ($activity as $a)
                        <li class="flex items-center gap-3 py-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand/10 text-brand">
                                @switch($a['icon'])
                                    @case('cart')
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                        @break
                                    @case('box')
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                        @break
                                    @case('user')
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        @break
                                    @case('alert')
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                        @break
                                    @case('star')
                                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.462a1 1 0 00.95-.69l1.07-3.292z"/></svg>
                                        @break
                                @endswitch
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="block text-sm font-semibold text-gray-900">{{ $a['text'] }}</span>
                                <span class="block truncate text-xs text-gray-500">{{ $a['sub'] }}</span>
                            </span>
                            <span class="shrink-0 text-xs font-medium text-gray-400">{{ $a['time'] }}</span>
                        </li>
                    @empty
                        <li class="py-6 text-center text-sm text-gray-400">No activity yet.</li>
                    @endforelse
                </ul>
                {{-- Built from orders, reviews and low-stock listings. --}}
            </section>
        </div>

        {{-- Recent Orders + Quick Actions --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            {{-- Recent Orders --}}
            <section class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6 lg:col-span-2">
                <x-seller.section-heading title="Recent Orders">
                    <x-slot name="actions">
                        <a href="{{ route('seller.orders') }}" class="text-xs font-bold text-brand hover:underline">View All &rarr;</a>
                    </x-slot>
                </x-seller.section-heading>
                <ul class="mt-4 divide-y divide-gray-100">
                    @forelse ($recentOrders as $o)
                        @php
                            $avatar = \App\Support\SellerHub::avatar($o['listing']);
                            $itemName = $o['item'];
                        @endphp
                        <li class="flex items-center gap-3 py-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-xs font-black {{ $avatar['tone'] }}">{{ $avatar['initials'] }}</span>
                            <span class="min-w-0 flex-1">
                                <span class="flex flex-wrap items-center gap-2">
                                    <span class="text-xs font-bold text-brand">{{ $o['id'] }}</span>
                                    <span class="text-xs font-semibold text-gray-600">{{ $o['customer'] }}</span>
                                </span>
                                <span class="mt-0.5 block truncate text-xs text-gray-500">{{ $itemName }}</span>
                                <span class="mt-0.5 block text-[10px] font-medium uppercase tracking-wide text-gray-400">{{ $o['date'] }}</span>
                            </span>
                            <span class="flex shrink-0 flex-col items-end gap-1">
                                <span class="text-sm font-bold text-gray-900">₱{{ number_format($o['amount'], 2) }}</span>
                                <x-ui.status-badge :status="$o['status']" />
                            </span>
                        </li>
                    @empty
                        <li class="py-6 text-center text-sm text-gray-400">No orders yet.</li>
                    @endforelse
                </ul>
                {{-- The 5 newest orders of this store. --}}
            </section>

            {{-- Quick Actions --}}
            <section class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
                <x-seller.section-heading title="Quick Actions" />
                <div class="mt-4 grid grid-cols-2 gap-3">
                    {{-- Active: Add Product opens the listing form modal --}}
                    <div x-data class="contents">
                        <button type="button" @click="$dispatch('open-listing-modal', { mode: 'create' })" class="flex flex-col items-center gap-2 rounded-2xl border border-brand/20 bg-brand/5 p-4 text-center transition hover:border-brand/40 hover:bg-brand/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">
                            <svg class="h-5 w-5 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span class="text-xs font-bold text-brand">Add Product</span>
                        </button>
                        <a href="{{ route('seller.inventory') }}" class="flex flex-col items-center gap-2 rounded-2xl border border-brand/20 bg-brand/5 p-4 text-center transition hover:border-brand/40 hover:bg-brand/10">
                            <svg class="h-5 w-5 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            <span class="text-xs font-bold text-brand">Update Inventory</span>
                        </a>
                    </div>
                    <a href="{{ route('seller.orders') }}" class="flex flex-col items-center gap-2 rounded-2xl border border-brand/20 bg-brand/5 p-4 text-center transition hover:border-brand/40 hover:bg-brand/10">
                        <svg class="h-5 w-5 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        <span class="text-xs font-bold text-brand">View Orders</span>
                    </a>
                    <a href="{{ route('seller.messages') }}" class="flex flex-col items-center gap-2 rounded-2xl border border-brand/20 bg-brand/5 p-4 text-center transition hover:border-brand/40 hover:bg-brand/10">
                        <svg class="h-5 w-5 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                        <span class="text-xs font-bold text-brand">Message Customers</span>
                    </a>
                    <span class="flex cursor-not-allowed flex-col items-center gap-2 rounded-2xl border border-dashed border-gray-200 p-4 text-center text-gray-400" aria-disabled="true" title="Not built yet">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span class="text-xs font-semibold">View Reports</span>
                        <span class="text-[9px] font-bold uppercase tracking-wider text-gray-400">Soon</span>
                    </span>
                    <a href="{{ route('seller.settings') }}" class="flex flex-col items-center gap-2 rounded-2xl border border-brand/20 bg-brand/5 p-4 text-center transition hover:border-brand/40 hover:bg-brand/10">
                        <svg class="h-5 w-5 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.072 2.572-1.065z"/></svg>
                        <span class="text-xs font-bold text-brand">Manage Settings</span>
                    </a>
                </div>
            </section>
        </div>
    </div>
</x-seller-layout>
