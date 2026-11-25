@php
    // $hub comes from Vendor\HubController@dashboard (App\Support\VendorHub::dashboard): this vendor's own store.
    $vendor = $hub['vendor'];

    $stats = [
        ['label' => 'Active Products', 'value' => $hub['activeProducts'], 'subtext' => '+'.$hub['newProducts'].' this month', 'tone' => 'default', 'icon' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>'],
        ['label' => 'Total Sales', 'value' => number_format($hub['totalSales'], 2), 'unit' => '₱', 'subtext' => 'From completed orders', 'tone' => 'brand', 'icon' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'],
        ['label' => 'Monthly Orders', 'value' => $hub['monthlyOrders'], 'subtext' => 'Placed in '.now()->format('F'), 'tone' => 'default', 'icon' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 11h14l1 12H4L5 11z"/></svg>'],
        ['label' => 'Total Earnings', 'value' => number_format($hub['earnings'], 2), 'unit' => '₱', 'subtext' => 'Ledger balance (sales - payouts)', 'tone' => 'default', 'icon' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'],
    ];

    $actionItems = [
        ['label' => 'Outstanding Orders', 'count' => $hub['outstandingOrders'].' Orders', 'tone' => 'warning', 'button' => 'View', 'route' => 'vendor.orders', 'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'],
        ['label' => 'Unfulfilled Items', 'count' => $hub['unfulfilledItems'].' Items', 'tone' => 'danger', 'button' => 'Manage', 'route' => 'vendor.orders', 'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'],
        ['label' => 'Pending Reviews', 'count' => $hub['pendingReviews'].' Reviews', 'tone' => 'brand', 'button' => 'Respond', 'route' => 'vendor.reviews', 'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>'],
        ['label' => 'Pending Payouts', 'count' => '₱'.number_format($hub['pendingPayouts'], 2), 'tone' => 'green', 'button' => 'Details', 'route' => 'vendor.payouts', 'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>'],
    ];
@endphp

<x-layouts.vendor :title="'Overview'" :unreadCount="0">
    <x-seller.page-header
        title="Dashboard Overview"
        subtitle="Welcome back! Here is what's happening with your store today."
    >
        <x-slot name="actions">
            <a href="{{ route('vendor.products') }}" class="inline-flex items-center gap-2 rounded-xl bg-brand px-4 py-2 text-sm font-bold text-white transition hover:opacity-90 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add New Product
            </a>
        </x-slot>
    </x-seller.page-header>

    <div class="space-y-8">
        {{-- KPI Stats --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($stats as $stat)
                <x-seller.stat-card
                    :label="$stat['label']"
                    :value="$stat['value']"
                    :unit="$stat['unit'] ?? null"
                    :subtext="$stat['subtext']"
                    :tone="$stat['tone']"
                    :icon="$stat['icon']"
                />
            @endforeach
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Left Column: Action Items --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="rounded-3xl border border-gray-200 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-bold text-gray-900 mb-6">Action Items & Recent Activity</h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($actionItems as $item)
                            <div class="group relative rounded-2xl border p-4 transition-all duration-300 {{
                                $item['tone'] === 'warning' ? 'bg-amber-50 border-amber-100' :
                                ($item['tone'] === 'danger' ? 'bg-red-50 border-red-100' :
                                ($item['tone'] === 'brand' ? 'bg-blue-50 border-blue-100' : 'bg-green-50 border-green-100'))
                            }}">
                                <div class="flex items-start justify-between mb-2">
                                    <div class="rounded-lg p-2 bg-white/50 text-gray-600">
                                        {!! $item['icon'] !!}
                                    </div>
                                    <span class="text-lg font-black text-gray-900">{{ $item['count'] }}</span>
                                </div>
                                <p class="text-sm font-bold text-gray-900 mb-4">{{ $item['label'] }}</p>
                                <a href="{{ route($item['route']) }}" class="inline-flex items-center justify-center w-full py-2 rounded-lg bg-white border border-gray-200 text-xs font-bold text-gray-600 transition hover:bg-gray-50 shadow-sm">
                                    {{ $item['button'] }}
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Right Column: Store Overview --}}
            <div class="lg:col-span-1">
                <div class="rounded-3xl border border-gray-200 bg-white p-6 shadow-sm h-full">
                    <h3 class="text-lg font-bold text-gray-900 mb-6">Store Overview</h3>

                    <div class="space-y-4">
                        <div class="flex justify-between items-center py-3 border-b border-gray-50">
                            <span class="text-xs font-medium text-gray-400 uppercase tracking-wider">Store Name</span>
                            <span class="text-sm font-bold text-gray-900">{{ $vendor['name'] }}</span>
                        </div>
                        <div class="flex justify-between items-center py-3 border-b border-gray-50">
                            <span class="text-xs font-medium text-gray-400 uppercase tracking-wider">Location</span>
                            <span class="text-sm font-bold text-gray-900">{{ $vendor['location'] }}</span>
                        </div>
                        <div class="flex justify-between items-center py-3 border-b border-gray-50">
                            <span class="text-xs font-medium text-gray-400 uppercase tracking-wider">Company Name</span>
                            <span class="text-sm font-bold text-gray-900">{{ $vendor['company'] }}</span>
                        </div>
                        <div class="flex justify-between items-center py-3 border-b border-gray-50">
                            <span class="text-xs font-medium text-gray-400 uppercase tracking-wider">Created</span>
                            <span class="text-sm font-bold text-gray-900">{{ $vendor['created_at'] }}</span>
                        </div>
                    </div>

                    <a href="{{ route('vendor.store-settings') }}" class="mt-8 flex items-center justify-center w-full py-3 rounded-xl bg-gray-50 border border-gray-200 text-xs font-bold text-gray-600 transition hover:bg-gray-100 shadow-sm">
                        Edit Store Details
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-layouts.vendor>
