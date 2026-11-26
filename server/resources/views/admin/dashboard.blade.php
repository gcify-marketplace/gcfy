<x-main-layout>
    @php
        $icons = [
            'users' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>',
            'store' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9l1-5h16l1 5M3 9h18M3 9v11h18V9M9 20v-6h6v6"/></svg>',
            'box' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>',
            'bag' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 11h14l1 12H4L5 11z"/></svg>',
            'money' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        ];
        $stats = [
            ['label' => 'Users', 'value' => $summary['users'], 'subtext' => $summary['pending'].' pending approval', 'tone' => 'default', 'icon' => $icons['users']],
            ['label' => 'Stores', 'value' => $summary['stores'], 'subtext' => 'Sellers with a store', 'tone' => 'default', 'icon' => $icons['store']],
            ['label' => 'Active Listings', 'value' => $summary['products'], 'subtext' => 'Products for sale', 'tone' => 'default', 'icon' => $icons['box']],
            ['label' => 'Orders', 'value' => $summary['orders'], 'subtext' => $summary['open_orders'].' still open', 'tone' => 'default', 'icon' => $icons['bag']],
            ['label' => 'Completed Sales', 'value' => number_format($summary['sales'], 2), 'unit' => '₱', 'subtext' => 'From completed orders', 'tone' => 'brand', 'icon' => $icons['money']],
            ['label' => 'Platform Fees', 'value' => number_format($summary['fees'], 2), 'unit' => '₱', 'subtext' => $summary['open_returns'].' open returns · '.$summary['open_tickets'].' open tickets', 'tone' => 'brand', 'icon' => $icons['money']],
        ];
        $money = ['total_sales', 'balance', 'order_total'];
    @endphp

    <div class="max-w-7xl mx-auto px-4 py-8 space-y-8">
        <x-seller.page-header title="Admin Dashboard" subtitle="An overview of users, stores, listings and orders across GCfy.">
            <x-slot name="actions">
                @include('admin.partials.nav', ['active' => 'home'])
            </x-slot>
        </x-seller.page-header>

        {{-- KPI Stats --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($stats as $stat)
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

        {{-- Reports --}}
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
            @foreach ($reports as $report)
                @php $columns = $report['rows'] === [] ? [] : array_filter(array_keys((array) $report['rows'][0]), fn ($c) => ! str_ends_with($c, '_id')); @endphp
                <section class="flex flex-col rounded-3xl border border-gray-200 bg-white p-6 shadow-sm">
                    <h3 class="mb-4 text-lg font-bold text-gray-900">{{ $report['title'] }}</h3>

                    @if ($report['rows'] === [])
                        <p class="py-6 text-center text-sm text-gray-500">Nothing to show yet.</p>
                    @else
                        <div class="max-h-72 overflow-auto">
                            <table class="min-w-full text-sm">
                                <thead class="sticky top-0 bg-white text-left">
                                    <tr class="border-b border-gray-100">
                                        @foreach ($columns as $column)
                                            <th class="whitespace-nowrap py-2 pr-4 text-xs font-medium uppercase tracking-wider text-gray-400 {{ in_array($column, $money, true) ? 'text-right' : '' }}">{{ str_replace('_', ' ', $column) }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($report['rows'] as $row)
                                        <tr class="border-b border-gray-50">
                                            @foreach ($columns as $column)
                                                @php $value = $row->{$column}; @endphp
                                                <td class="whitespace-nowrap py-3 pr-4 {{ in_array($column, $money, true) ? 'text-right font-bold text-gray-900' : 'text-gray-700' }}">
                                                    @if (in_array($column, $money, true))
                                                        ₱{{ number_format((float) $value, 2) }}
                                                    @elseif ($value === null)
                                                        <span class="text-gray-400">—</span>
                                                    @else
                                                        {{ str_replace('_', ' ', (string) $value) }}
                                                    @endif
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>
            @endforeach
        </div>
    </div>
</x-main-layout>
