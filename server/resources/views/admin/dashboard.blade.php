@php
    $icons = [
        'money' => '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        'bag' => '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 11h14l1 12H4L5 11z"/></svg>',
        'users' => '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>',
    ];

    $kpis = [
        [
            'label' => 'Completed Sales',
            'value' => '₱'.number_format((float) $summary['sales'], 2),
            'subtext' => 'From completed orders',
            'accent' => true,
            'icon' => $icons['money'],
        ],
        [
            'label' => 'Platform Fees',
            'value' => '₱'.number_format((float) $summary['fees'], 2),
            'subtext' => 'Earned from completed orders',
            'accent' => true,
            'icon' => $icons['money'],
        ],
        [
            'label' => 'Orders',
            'value' => number_format((int) $summary['orders']),
            'subtext' => number_format((int) $summary['open_orders']).' open',
            'accent' => false,
            'icon' => $icons['bag'],
        ],
        [
            'label' => 'Users & Stores',
            'value' => number_format((int) $summary['users']),
            'subtext' => number_format((int) $summary['stores']).' stores · '.number_format((int) $summary['products']).' active listings',
            'accent' => false,
            'icon' => $icons['users'],
        ],
    ];

    $attentionItems = array_values(array_filter([
        (int) $summary['pending'] > 0 ? [
            'label' => $summary['pending'].' pending '.($summary['pending'] === 1 ? 'approval' : 'approvals'),
            'href' => url('/admin/users?status=pending'),
            'tone' => 'border-amber-200 bg-amber-50 text-amber-800 hover:bg-amber-100',
            'dot' => 'bg-amber-500',
        ] : null,
        (int) $summary['open_returns'] > 0 ? [
            'label' => $summary['open_returns'].' open '.($summary['open_returns'] === 1 ? 'return' : 'returns'),
            'href' => url('/admin/returns'),
            'tone' => 'border-orange-200 bg-orange-50 text-orange-800 hover:bg-orange-100',
            'dot' => 'bg-orange-500',
        ] : null,
        (int) $summary['open_tickets'] > 0 ? [
            'label' => $summary['open_tickets'].' open support '.($summary['open_tickets'] === 1 ? 'ticket' : 'tickets'),
            'href' => url('/admin/support'),
            'tone' => 'border-blue-200 bg-blue-50 text-blue-800 hover:bg-blue-100',
            'dot' => 'bg-blue-500',
        ] : null,
    ]));

    $tabs = [
        'sales' => ['label' => 'Sales & Analytics', 'keys' => ['r8', 'r9', 'r1']],
        'orders' => ['label' => 'Orders & Inventory', 'keys' => ['r3', 'r6', 'r4']],
        'stores' => ['label' => 'Stores & Finance', 'keys' => ['r2', 'r5']],
        'users' => ['label' => 'Users', 'keys' => ['r7']],
    ];

    $money = ['total_sales', 'balance', 'order_total', 'revenue'];
    $percent = ['revenue_share_pct'];
    $ranks = ['sales_rank', 'category_rank'];
    $numeric = ['reviews', 'avg_rating', 'total', 'stock', 'threshold', 'entries', 'units_sold'];
    $statusStyles = [
        'completed' => 'border-green-200 bg-green-50 text-green-700',
        'active' => 'border-green-200 bg-green-50 text-green-700',
        'pending_meetup' => 'border-blue-200 bg-blue-50 text-blue-700',
        'to_pay' => 'border-amber-200 bg-amber-50 text-amber-800',
        'pending' => 'border-amber-200 bg-amber-50 text-amber-800',
        'cancelled' => 'border-red-200 bg-red-50 text-red-700',
        'suspended' => 'border-red-200 bg-red-50 text-red-700',
        'refunded' => 'border-purple-200 bg-purple-50 text-purple-700',
        'closed' => 'border-gray-200 bg-gray-100 text-gray-600',
    ];
@endphp

<x-admin.layout
    active="home"
    title="Admin Dashboard"
    subtitle="Executive overview of platform revenue, orders, stores, and community activity."
>
    {{-- Compact 4-Card KPI Strip --}}
    <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        @foreach ($kpis as $kpi)
            <div class="flex min-w-0 flex-col justify-between rounded-2xl border {{ $kpi['accent'] ? 'border-emerald-200 bg-emerald-50' : 'border-gray-200 bg-white' }} p-4 shadow-sm sm:p-5">
                <div class="flex items-center justify-between gap-2">
                    <span class="truncate text-xs font-semibold uppercase tracking-wider {{ $kpi['accent'] ? 'text-brand' : 'text-gray-500' }}">
                        {{ $kpi['label'] }}
                    </span>
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl {{ $kpi['accent'] ? 'bg-emerald-100 text-brand' : 'bg-gray-100 text-gray-500' }}" aria-hidden="true">
                        {!! $kpi['icon'] !!}
                    </span>
                </div>
                <p class="mt-3 truncate text-xl font-black tracking-tight tabular-nums sm:text-2xl {{ $kpi['accent'] ? 'text-brand' : 'text-gray-900' }}">
                    {{ $kpi['value'] }}
                </p>
                <p class="mt-1 truncate text-xs text-gray-500">{{ $kpi['subtext'] }}</p>
            </div>
        @endforeach
    </div>

    {{-- "Needs Attention" Action Bar --}}
    @if (! empty($attentionItems))
        <div class="flex flex-wrap items-center gap-2 rounded-2xl border border-gray-200 bg-white px-4 py-3 shadow-sm">
            <span class="mr-1 text-xs font-bold uppercase tracking-wider text-gray-500">Needs attention</span>
            @foreach ($attentionItems as $item)
                <a href="{{ $item['href'] }}"
                   class="inline-flex items-center gap-2 rounded-full border px-3 py-1 text-xs font-semibold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand {{ $item['tone'] }}">
                    <span class="h-1.5 w-1.5 rounded-full {{ $item['dot'] }}" aria-hidden="true"></span>
                    <span class="tabular-nums">{{ $item['label'] }}</span>
                    <svg class="h-3.5 w-3.5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            @endforeach
        </div>
    @endif

    {{-- Categorized Report Tabs --}}
    <div x-data="{ activeTab: 'sales' }" class="space-y-5">
        <div class="overflow-x-auto pb-1">
            <div role="tablist" aria-label="Admin report categories" class="inline-flex min-w-max items-center gap-1 rounded-2xl border border-gray-200 bg-white p-1.5 shadow-sm">
                @foreach ($tabs as $tabKey => $tab)
                    <button
                        type="button"
                        role="tab"
                        :aria-selected="activeTab === '{{ $tabKey }}'"
                        @click="activeTab = '{{ $tabKey }}'"
                        :class="activeTab === '{{ $tabKey }}'
                            ? 'bg-brand text-white shadow-sm'
                            : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900'"
                        class="inline-flex items-center gap-2 whitespace-nowrap rounded-xl px-3.5 py-2 text-xs font-bold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand sm:text-sm"
                    >
                        <span>{{ $tab['label'] }}</span>
                        <span
                            :class="activeTab === '{{ $tabKey }}' ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-500'"
                            class="rounded-full px-2 py-0.5 text-[11px] font-bold tabular-nums"
                        >{{ count($tab['keys']) }}</span>
                    </button>
                @endforeach
            </div>
        </div>

        @foreach ($tabs as $tabKey => $tab)
            <div
                role="tabpanel"
                x-show="activeTab === '{{ $tabKey }}'"
                @if ($tabKey !== 'sales') x-cloak @endif
                class="grid grid-cols-1 gap-6 lg:grid-cols-2"
            >
                @foreach ($tab['keys'] as $reportKey)
                    @php
                        $report = $reports[$reportKey] ?? null;
                        if (! $report) {
                            continue;
                        }
                        $columns = $report['rows'] === [] ? [] : array_values(array_filter(array_keys((array) $report['rows'][0]), fn ($c) => ! str_ends_with($c, '_id')));
                        $rowCount = count($report['rows']);
                        $isWide = count($columns) >= 5 || count($tab['keys']) === 1;
                        $encodedSql = base64_encode((string) ($report['sql'] ?? ''));
                    @endphp
                    <section
                        class="flex min-w-0 flex-col overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm {{ $isWide ? 'lg:col-span-2' : '' }}"
                        x-data="{
                            page: 1,
                            perPage: 5,
                            total: {{ $rowCount }},
                            showSql: false,
                            sql: atob(@js($encodedSql)),
                            get totalPages() { return Math.max(1, Math.ceil(this.total / this.perPage)); },
                            get start() { return (this.page - 1) * this.perPage; },
                            get end() { return Math.min(this.page * this.perPage, this.total); },
                        }"
                    >
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-100 px-5 py-4">
                            <div class="flex min-w-0 items-center gap-2">
                                <h2 class="truncate text-base font-bold text-gray-900">{{ $report['title'] }}</h2>
                                @if ($rowCount > 0)
                                    <span class="shrink-0 rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-semibold tabular-nums text-gray-600">{{ $rowCount }}</span>
                                @endif
                            </div>
                            <button
                                type="button"
                                @click="showSql = !showSql"
                                :aria-expanded="showSql"
                                class="inline-flex shrink-0 items-center gap-1.5 rounded-lg border border-gray-200 bg-gray-50 px-2.5 py-1 text-xs font-semibold text-gray-600 transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-brand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand"
                            >
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                                </svg>
                                <span x-text="showSql ? 'Hide SQL' : 'View SQL'">View SQL</span>
                            </button>
                        </div>

                        {{-- Collapsible SQL Query Drawer --}}
                        <div x-show="showSql" x-cloak class="border-b border-gray-200 bg-neutral-950 p-4">
                            <pre class="overflow-hidden whitespace-pre-wrap break-words font-mono text-[11px] leading-relaxed text-emerald-300 sm:text-xs"><code x-text="sql"></code></pre>
                        </div>

                        @if ($rowCount === 0)
                            <p class="px-5 py-12 text-center text-sm text-gray-500">Nothing to show yet.</p>
                        @else
                            <div class="overflow-x-auto">
                                <table class="w-full divide-y divide-gray-200 text-sm">
                                    <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        <tr>
                                            @foreach ($columns as $column)
                                                @php $isRight = in_array($column, $money, true) || in_array($column, $percent, true) || in_array($column, $numeric, true); @endphp
                                                <th class="px-4 py-3 {{ $isRight ? 'whitespace-nowrap text-right' : 'whitespace-nowrap' }}">{{ str_replace('_', ' ', $column) }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        @foreach ($report['rows'] as $row)
                                            <tr
                                                x-show="{{ $loop->index }} >= start && {{ $loop->index }} < end"
                                                @if ($loop->index >= 5) x-cloak @endif
                                                class="align-middle transition-colors hover:bg-gray-50/70"
                                            >
                                                @foreach ($columns as $column)
                                                    @php
                                                        $value = $row->{$column};
                                                        $isMoney = in_array($column, $money, true);
                                                        $isPercent = in_array($column, $percent, true);
                                                        $isRank = in_array($column, $ranks, true);
                                                        $isNum = in_array($column, $numeric, true);
                                                        $isStatus = $column === 'status';
                                                    @endphp
                                                    <td class="px-4 py-3 {{ $isMoney ? 'whitespace-nowrap text-right font-semibold tabular-nums text-gray-900' : (($isNum || $isPercent) ? 'whitespace-nowrap text-right tabular-nums text-gray-700' : ($isRank || $isStatus ? 'whitespace-nowrap' : 'break-words text-gray-700')) }}">
                                                        @if ($isMoney)
                                                            ₱{{ number_format((float) $value, 2) }}
                                                        @elseif ($isPercent)
                                                            {{ number_format((float) $value, 1) }}%
                                                        @elseif ($isRank)
                                                            @php $rankNum = (int) $value; @endphp
                                                            <span class="inline-flex items-center rounded-full border px-2 py-0.5 text-xs font-bold tabular-nums {{ $rankNum === 1 ? 'border-emerald-200 bg-emerald-50 text-brand' : 'border-gray-200 bg-gray-100 text-gray-600' }}">
                                                                #{{ $rankNum }}
                                                            </span>
                                                        @elseif ($isStatus)
                                                            @php $statusKey = strtolower((string) $value); @endphp
                                                            <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold capitalize {{ $statusStyles[$statusKey] ?? 'border-gray-200 bg-gray-100 text-gray-700' }}">
                                                                {{ str_replace('_', ' ', $statusKey) }}
                                                            </span>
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
                                <div class="mt-auto flex flex-wrap items-center justify-between gap-2 border-t border-gray-100 bg-gray-50 px-4 py-3 text-xs text-gray-500">
                                    <span class="tabular-nums">
                                        Showing <span class="font-semibold text-gray-700" x-text="start + 1">1</span>–<span class="font-semibold text-gray-700" x-text="end">{{ min(5, $rowCount) }}</span> of <span class="font-semibold text-gray-700">{{ $rowCount }}</span>
                                    </span>
                                    <div class="flex items-center gap-2">
                                        <button
                                            type="button"
                                            @click="if (page > 1) page--"
                                            :disabled="page <= 1"
                                            class="rounded-lg border border-gray-200 bg-white px-2.5 py-1 font-semibold text-gray-700 transition hover:border-brand hover:text-brand disabled:cursor-not-allowed disabled:opacity-40"
                                        >Prev</button>
                                        <span class="font-medium tabular-nums text-gray-600">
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
        @endforeach
    </div>
</x-admin.layout>
