<x-seller-layout>
    <x-slot name="title">Dashboard</x-slot>

    @php
        $sellerListings = \App\Support\Mock\MockSellerListings::all();
        $lowStockCount = count(array_filter($sellerListings, fn ($l) => $l['stock'] > 0 && $l['stock'] < 5));
        $chartPoints = [
            ['x' => 56,    'y' => 137.8, 'date' => 'Oct 25, 2026', 'sales' => 1800],
            ['x' => 92,    'y' => 124.5, 'date' => 'Oct 26, 2026', 'sales' => 2500],
            ['x' => 127.4, 'y' => 143.5, 'date' => 'Oct 27, 2026', 'sales' => 1500],
            ['x' => 163.1, 'y' => 113.1, 'date' => 'Oct 28, 2026', 'sales' => 3100],
            ['x' => 198.8, 'y' => 97.9,  'date' => 'Oct 29, 2026', 'sales' => 3900],
            ['x' => 234.5, 'y' => 118.8, 'date' => 'Oct 30, 2026', 'sales' => 2800],
            ['x' => 270.2, 'y' => 92.2,  'date' => 'Oct 31, 2026', 'sales' => 4200],
            ['x' => 305.8, 'y' => 107.4, 'date' => 'Nov 1, 2026',  'sales' => 3400],
            ['x' => 341.5, 'y' => 107.4, 'date' => 'Nov 2, 2026',  'sales' => 3400],
            ['x' => 377.2, 'y' => 67.5,  'date' => 'Nov 3, 2026',  'sales' => 5500],
            ['x' => 412.9, 'y' => 137.8, 'date' => 'Nov 4, 2026',  'sales' => 1800],
            ['x' => 448.6, 'y' => 124.5, 'date' => 'Nov 5, 2026',  'sales' => 2500],
            ['x' => 484.3, 'y' => 158.7, 'date' => 'Nov 6, 2026',  'sales' => 700],
            ['x' => 520,   'y' => 116.9, 'date' => 'Nov 7, 2026',  'sales' => 2900],
        ];
        $everyOtherDayIndexes = [0, 2, 4, 6, 8, 10, 12];   // Oct 25, Oct 27, Oct 29, Oct 31, Nov 2, Nov 4, Nov 6
        $everyThirdDayIndexes = [0, 3, 6, 9, 12];          // Oct 25, Oct 28, Oct 31, Nov 3, Nov 6
        $axisLabels = [0 => 'Oct 25', 2 => 'Oct 27', 4 => 'Oct 29', 6 => 'Oct 31', 8 => 'Nov 2', 10 => 'Nov 4', 12 => 'Nov 6'];
        $axisLabelsCompact = [0 => 'Oct 25', 3 => 'Oct 28', 6 => 'Oct 31', 9 => 'Nov 3', 12 => 'Nov 6'];
        $pointsAttr = collect($chartPoints)->map(fn ($p) => $p['x'].','.$p['y'])->implode(' ');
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
                value="₱40,000"
                trend="+12% vs previous 14 days"
                tone="brand"
                icon='<svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>'
            />
            <x-ui.stat-card
                label="Total Orders"
                value="142"
                trend="+8% vs previous 14 days"
                tone="blue"
                icon='<svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>'
            />
            <x-ui.stat-card
                label="Total Customers"
                value="98"
                trend="+15% vs previous 14 days"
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
                        <button type="button" @click="$dispatch('toast', { message: 'Date range is fixed in this demo.' })" aria-label="Date range October 25 to November 7, 2026 (fixed in this demo)" class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-gray-50 px-3 py-1.5 text-[11px] font-semibold text-gray-600 transition hover:border-gray-300 hover:text-gray-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Oct 25 &ndash; Nov 7, 2026
                        </button>
                    </x-slot>
                </x-seller.section-heading>
                <div class="relative mt-6 h-48 sm:h-56" role="img" aria-label="Area chart of sales from October 25 to November 7, 2026; daily sales total ₱40,000">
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
                        <text x="38" y="20" dominant-baseline="middle" text-anchor="end" class="fill-gray-400" font-size="10" font-weight="600">8k</text>
                        <text x="38" y="58" dominant-baseline="middle" text-anchor="end" class="fill-gray-400" font-size="10" font-weight="600">6k</text>
                        <text x="38" y="96" dominant-baseline="middle" text-anchor="end" class="fill-gray-400" font-size="10" font-weight="600">4k</text>
                        <text x="38" y="134" dominant-baseline="middle" text-anchor="end" class="fill-gray-400" font-size="10" font-weight="600">2k</text>
                        <text x="38" y="172" dominant-baseline="middle" text-anchor="end" class="fill-gray-400" font-size="10" font-weight="600">0</text>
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
                {{-- TODO(manual): replace the static chart + all figures (Oct 25 – Nov 7, 2026) with controller-provided data. --}}
            </section>

            {{-- Top Selling Categories --}}
            <section class="flex flex-col rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
                <x-seller.section-heading title="Top Selling Categories">
                    <x-slot name="actions">
                        <a href="{{ route('seller.products') }}" class="text-xs font-bold text-brand hover:underline">View All &rarr;</a>
                    </x-slot>
                </x-seller.section-heading>
                <div class="flex flex-1 flex-col items-center justify-center gap-6 py-4">
                    <div class="relative h-28 w-28 shrink-0 sm:h-32 sm:w-32" role="img" aria-label="Donut chart: Textbooks 30%, School Supplies 25%, Apparel 20%, Electronics 15%, Others 10%">
                        <div class="absolute inset-0 rounded-full" style="background: conic-gradient(#0B5D34 0 30%, #3F8A5E 30% 55%, #6CA984 55% 75%, #9CC8B2 75% 90%, #D2E7DB 90% 100%)"></div>
                        <div class="absolute inset-4 flex flex-col items-center justify-center rounded-full bg-white text-center">
                            <span class="text-[9px] font-semibold uppercase tracking-wide text-gray-400">Total Sales</span>
                            <span class="text-sm font-black text-gray-900">₱40,000</span>
                        </div>
                    </div>
                    <ul class="grid w-full flex-1 grid-cols-1 content-center gap-y-2 text-xs">
                        @foreach ([['Textbooks', '30%', '#0B5D34'], ['School Supplies', '25%', '#3F8A5E'], ['Apparel', '20%', '#6CA984'], ['Electronics', '15%', '#9CC8B2'], ['Others', '10%', '#D2E7DB']] as [$label, $pct, $color])
                            <li class="flex items-center justify-between gap-2">
                                <span class="flex items-center gap-2 text-gray-600"><span class="h-2.5 w-2.5 shrink-0 rounded-sm" style="background: {{ $color }}"></span>{{ $label }}</span>
                                <span class="font-semibold text-gray-900">{{ $pct }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                {{-- TODO(manual): swap for controller-provided category rollups for the same range. --}}
            </section>
        </div>

        {{-- Top products + Recent activity --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            {{-- Top Selling Products --}}
            @php
                $byId = collect($sellerListings)->keyBy('id');
                $topSelling = [
                    ['listing' => $byId->get(1), 'sold' => 40],
                    ['listing' => $byId->get(2), 'sold' => 12],
                    ['listing' => $byId->get(9), 'sold' => 10],
                    ['listing' => $byId->get(7), 'sold' => 60],
                    ['listing' => $byId->get(5), 'sold' => 76],
                ];
            @endphp
            <section class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
                <x-seller.section-heading title="Top Selling Products">
                    <x-slot name="actions">
                        <a href="{{ route('seller.products') }}" class="text-xs font-bold text-brand hover:underline">View All &rarr;</a>
                    </x-slot>
                </x-seller.section-heading>
                <ul class="mt-4 divide-y divide-gray-100">
                    @foreach ($topSelling as $row)
                        @php
                            $avatar = \App\Support\Mock\MockSellerListings::avatar($row['listing']);
                            $revenue = $row['sold'] * $row['listing']['price'];
                        @endphp
                        <li class="flex items-center gap-3 py-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-xs font-black {{ $avatar['tone'] }}">{{ $avatar['initials'] }}</span>
                            <span class="min-w-0 flex-1">
                                <span class="block truncate text-sm font-semibold text-gray-900">{{ $row['listing']['name'] }}</span>
                                <span class="text-xs text-gray-500">{{ $row['sold'] }} sold</span>
                            </span>
                            <span class="text-sm font-bold text-gray-900">₱{{ number_format($revenue, 2) }}</span>
                        </li>
                    @endforeach
                </ul>
                {{-- TODO(manual): replace $topSelling with controller-provided sales for Oct 25 – Nov 7, 2026. --}}
            </section>

            {{-- Recent Activity --}}
            <section class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
                <x-seller.section-heading title="Recent Activity">
                    <x-slot name="actions">
                        <a href="{{ route('profile.edit', ['tab' => 'notifications']) }}" class="text-xs font-bold text-brand hover:underline">View All &rarr;</a>
                    </x-slot>
                </x-seller.section-heading>
                <ul class="mt-4 divide-y divide-gray-100">
                    @foreach ([
                        ['text' => 'New order received', 'sub' => 'Order #ORD-10048 from Juan Dela Cruz', 'time' => '10:24 AM', 'icon' => 'cart'],
                        ['text' => 'Product restocked', 'sub' => 'GC Hoodie (Stock: 45)', 'time' => '09:15 AM', 'icon' => 'box'],
                        ['text' => 'New customer registered', 'sub' => 'Maria Santos', 'time' => '08:47 AM', 'icon' => 'user'],
                        ['text' => 'Low stock alert', 'sub' => 'Premium Hardbound Notebook — only 2 left', 'time' => '07:32 AM', 'icon' => 'alert'],
                        ['text' => 'Review received', 'sub' => '5 stars for GC Hoodie', 'time' => '06:12 AM', 'icon' => 'star'],
                    ] as $a)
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
                    @endforeach
                </ul>
                {{-- TODO(manual): swap for the seller's real activity feed once the backend exposes it. --}}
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
                @php
                    $recentOrders = [
                        ['id' => '#ORD-10048', 'customer' => 'Juan Dela Cruz', 'listing_id' => 1, 'amount' => 450, 'status' => 'Delivered', 'date' => 'Nov 7, 2026'],
                        ['id' => '#ORD-10047', 'customer' => 'Maria Santos', 'listing_id' => 9, 'amount' => 600, 'status' => 'Processing', 'date' => 'Nov 7, 2026'],
                        ['id' => '#ORD-10046', 'customer' => 'Rico Reyes', 'listing_id' => 7, 'amount' => 45, 'status' => 'Processing', 'date' => 'Nov 6, 2026'],
                        ['id' => '#ORD-10045', 'customer' => 'Ana Lopez', 'listing_id' => 2, 'amount' => 950, 'status' => 'Pending', 'date' => 'Nov 6, 2026'],
                        ['id' => '#ORD-10044', 'customer' => 'Carlos Villanueva', 'listing_id' => 5, 'amount' => 50, 'status' => 'Delivered', 'date' => 'Nov 5, 2026', 'qty' => 2],
                    ];
                @endphp
                <ul class="mt-4 divide-y divide-gray-100">
                    @foreach ($recentOrders as $o)
                        @php
                            $listing = $byId->get($o['listing_id']);
                            $avatar = \App\Support\Mock\MockSellerListings::avatar($listing);
                            $itemName = $listing['name'].(($o['qty'] ?? 1) > 1 ? ' × '.$o['qty'] : '');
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
                    @endforeach
                </ul>
                {{-- TODO(manual): swap for controller-provided $recentOrders once the Orders endpoint exists. --}}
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
