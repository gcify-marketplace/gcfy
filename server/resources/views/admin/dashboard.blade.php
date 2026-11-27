@php
    $icons = [
        'users' => '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>',
        'store' => '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9l1-5h16l1 5M3 9h18M3 9v11h18V9M9 20v-6h6v6"/></svg>',
        'box' => '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>',
        'bag' => '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 11h14l1 12H4L5 11z"/></svg>',
        'money' => '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
    ];
    $stats = [
        ['label' => 'Users', 'value' => $summary['users'], 'subtext' => $summary['pending'].' pending approval', 'tone' => 'default', 'icon' => $icons['users']],
        ['label' => 'Stores', 'value' => $summary['stores'], 'subtext' => 'Sellers with a store', 'tone' => 'default', 'icon' => $icons['store']],
        ['label' => 'Active Listings', 'value' => $summary['products'], 'subtext' => 'Products for sale', 'tone' => 'default', 'icon' => $icons['box']],
        ['label' => 'Orders', 'value' => $summary['orders'], 'subtext' => $summary['open_orders'].' still open', 'tone' => 'default', 'icon' => $icons['bag']],
        ['label' => 'Completed Sales', 'value' => number_format($summary['sales'], 2), 'unit' => '₱', 'subtext' => 'From completed orders', 'tone' => 'brand', 'icon' => $icons['money']],
        ['label' => 'Platform Fees', 'value' => number_format($summary['fees'], 2), 'unit' => '₱', 'subtext' => $summary['open_returns'].' open returns · '.$summary['open_tickets'].' open tickets', 'tone' => 'brand', 'icon' => $icons['money']],
    ];
    $money = ['total_sales', 'balance', 'order_total', 'revenue'];
    $percent = ['revenue_share_pct'];
    $numeric = ['reviews', 'avg_rating', 'total', 'stock', 'threshold', 'entries', 'sales_rank', 'category_rank', 'units_sold'];
@endphp

<x-admin.layout
    active="home"
    title="Admin Dashboard"
    subtitle="An overview of users, stores, listings and orders across GCfy."
>
    {{-- KPI Stats --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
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

    {{-- Reports (page-based pagination via Alpine, zero inner scrollbars) --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        @foreach ($reports as $report)
            @php
                $columns = $report['rows'] === [] ? [] : array_values(array_filter(array_keys((array) $report['rows'][0]), fn ($c) => ! str_ends_with($c, '_id')));
                $rowCount = count($report['rows']);
                $isWide = count($columns) >= 5;
            @endphp
            <section
                class="flex min-w-0 flex-col overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm {{ $isWide ? 'lg:col-span-2' : '' }}"
                x-data="{
                    page: 1,
                    perPage: 5,
                    total: {{ $rowCount }},
                    get totalPages() { return Math.max(1, Math.ceil(this.total / this.perPage)); },
                    get start() { return (this.page - 1) * this.perPage; },
                    get end() { return Math.min(this.page * this.perPage, this.total); },
                }"
            >
                <div class="flex items-center justify-between gap-2 border-b border-gray-100 px-5 py-4">
                    <h2 class="text-base font-bold text-gray-900">{{ $report['title'] }}</h2>
                    @if ($rowCount > 0)
                        <span class="rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-semibold text-gray-600">{{ $rowCount }}</span>
                    @endif
                </div>

                @if ($rowCount === 0)
                    <p class="px-5 py-12 text-center text-sm text-gray-500">Nothing to show yet.</p>
                @else
                    <div class="overflow-x-auto lg:overflow-x-visible">
                        <table class="w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                <tr>
                                    @foreach ($columns as $column)
                                        @php $isRight = in_array($column, $money, true) || in_array($column, $percent, true) || in_array($column, $numeric, true); @endphp
                                        <th class="px-3 py-3 {{ $isRight ? 'whitespace-nowrap text-right' : '' }}">{{ str_replace('_', ' ', $column) }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($report['rows'] as $row)
                                    <tr
                                        x-show="{{ $loop->index }} >= start && {{ $loop->index }} < end"
                                        @if ($loop->index >= 5) x-cloak @endif
                                        class="align-top transition-colors hover:bg-gray-50/60"
                                    >
                                        @foreach ($columns as $column)
                                            @php
                                                $value = $row->{$column};
                                                $isMoney = in_array($column, $money, true);
                                                $isPercent = in_array($column, $percent, true);
                                                $isNum = in_array($column, $numeric, true);
                                            @endphp
                                            <td class="px-3 py-3 {{ $isMoney ? 'whitespace-nowrap text-right font-semibold text-gray-900' : (($isNum || $isPercent) ? 'whitespace-nowrap text-right text-gray-700' : 'break-words text-gray-700') }}">
                                                @if ($isMoney)
                                                    ₱{{ number_format((float) $value, 2) }}
                                                @elseif ($isPercent)
                                                    {{ number_format((float) $value, 1) }}%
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

                    @if ($rowCount > 5)
                        <div class="mt-auto flex flex-wrap items-center justify-between gap-2 border-t border-gray-100 bg-gray-50/50 px-4 py-3 text-xs text-gray-500">
                            <span>
                                Showing <span class="font-semibold text-gray-700" x-text="start + 1">1</span>–<span class="font-semibold text-gray-700" x-text="end">{{ min(5, $rowCount) }}</span> of <span class="font-semibold text-gray-700">{{ $rowCount }}</span>
                            </span>
                            <div class="flex items-center gap-2">
                                <button
                                    type="button"
                                    @click="if (page > 1) page--"
                                    :disabled="page <= 1"
                                    class="rounded-lg border border-gray-200 bg-white px-2.5 py-1 font-semibold text-gray-700 transition hover:border-brand hover:text-brand disabled:cursor-not-allowed disabled:opacity-40"
                                >Prev</button>
                                <span class="font-medium text-gray-600">
                                    Page <span class="font-semibold text-gray-900" x-text="page">1</span> / <span x-text="totalPages">{{ (int) ceil($rowCount / 5) }}</span>
                                </span>
                                <button
                                    type="button"
                                    @click="if (page < totalPages) page++"
                                    :disabled="page >= totalPages"
                                    class="rounded-lg border border-brand bg-brand px-2.5 py-1 font-semibold text-white transition hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-40"
                                >Next</button>
                            </div>
                        </div>
                    @endif
                @endif
            </section>
        @endforeach
    </div>
</x-admin.layout>
