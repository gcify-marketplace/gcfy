<x-main-layout>
    @php
        $money = ['total_sales', 'balance', 'order_total'];
        $cards = [
            ['Users', $summary['users'], $summary['pending'].' pending approval', route('admin.users.index', ['status' => 'pending'])],
            ['Stores', $summary['stores'], 'sellers with a store', null],
            ['Active listings', $summary['products'], 'products for sale', null],
            ['Orders', $summary['orders'], $summary['open_orders'].' still open', route('admin.orders.index')],
            ['Completed sales', '₱'.number_format($summary['sales'], 2), 'SUM over completed orders', route('admin.orders.index', ['status' => 'completed'])],
        ];
    @endphp

    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-brand">Platform Administration</p>
                <h1 class="text-2xl font-bold text-gray-900">Admin dashboard</h1>
                <p class="text-sm text-gray-500">Live numbers from the database. Each report is one hand-written SQL query (R1–R7).</p>
            </div>
            @include('admin.partials.nav', ['active' => 'home'])
        </div>

        {{-- Summary cards --}}
        <div class="mb-8 grid grid-cols-2 gap-3 md:grid-cols-5">
            @foreach ($cards as [$label, $value, $hint, $href])
                @php $inner = '<p class="text-xs text-gray-500">'.e($label).'</p><p class="text-2xl font-bold text-gray-900">'.e($value).'</p><p class="text-xs text-gray-400">'.e($hint).'</p>'; @endphp
                @if ($href)
                    <a href="{{ $href }}" class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm transition hover:border-brand">{!! $inner !!}</a>
                @else
                    <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">{!! $inner !!}</div>
                @endif
            @endforeach
        </div>

        {{-- R1–R7 --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            @foreach ($reports as $key => $report)
                <section class="flex flex-col rounded-xl border border-gray-200 bg-white shadow-sm" id="{{ $key }}">
                    <header class="border-b border-gray-100 px-4 py-3">
                        <p class="text-xs font-semibold text-brand">{{ strtoupper($key) }} · <span class="font-normal text-gray-500">{{ $report['features'] }}</span></p>
                        <h2 class="text-sm font-bold text-gray-900">{{ $report['title'] }}</h2>
                    </header>

                    <div class="max-h-72 flex-1 overflow-auto">
                        @if ($report['rows'] === [])
                            <p class="px-4 py-6 text-center text-sm text-gray-500">No rows.</p>
                        @else
                            <table class="min-w-full text-xs">
                                <thead class="sticky top-0 bg-gray-50 text-left font-semibold uppercase tracking-wider text-gray-500">
                                    <tr>
                                        @foreach (array_keys((array) $report['rows'][0]) as $column)
                                            <th class="whitespace-nowrap px-3 py-2 {{ in_array($column, $money, true) ? 'text-right' : '' }}">{{ str_replace('_', ' ', $column) }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach ($report['rows'] as $row)
                                        <tr>
                                            @foreach ((array) $row as $column => $value)
                                                <td class="whitespace-nowrap px-3 py-2 text-gray-700 {{ in_array($column, $money, true) ? 'text-right font-semibold text-gray-900' : '' }}">
                                                    @if (in_array($column, $money, true))
                                                        ₱{{ number_format((float) $value, 2) }}
                                                    @elseif ($value === null)
                                                        <span class="text-gray-400">NULL</span>
                                                    @else
                                                        {{ $value }}
                                                    @endif
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>

                    <details class="border-t border-gray-100 px-4 py-2 text-xs">
                        <summary class="cursor-pointer font-semibold text-gray-600 hover:text-brand">Show SQL</summary>
                        <pre class="mt-2 overflow-x-auto rounded-lg bg-gray-900 p-3 font-mono text-[11px] leading-relaxed text-gray-100">{{ $report['sql'] }};</pre>
                    </details>
                </section>
            @endforeach
        </div>
    </div>
</x-main-layout>
