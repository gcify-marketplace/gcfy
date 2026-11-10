<x-main-layout>
    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-brand">Platform Administration</p>
                <h1 class="text-2xl font-bold text-gray-900">Orders and meet-ups</h1>
                <p class="text-sm text-gray-500">Flow: To pay → Pending meet-up → Completed (or Cancelled). Completing an order adds a sale to the seller's ledger.</p>
            </div>
            <nav class="flex gap-2 text-sm">
                <a href="{{ route('admin.users.index') }}" class="rounded-lg border border-gray-200 px-3 py-1.5 text-gray-600 hover:border-brand hover:text-brand">Users</a>
                <a href="{{ route('admin.orders.index') }}" class="rounded-lg border border-brand bg-brand/5 px-3 py-1.5 font-semibold text-brand">Orders</a>
            </nav>
        </div>

        @if (session('status'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>
        @endif

        {{-- Orders by status (GROUP BY status) --}}
        <div class="mb-6 grid grid-cols-2 gap-3 sm:grid-cols-5">
            @foreach (['all' => 'All', 'to_pay' => 'To pay', 'pending_meetup' => 'Pending meet-up', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $key => $label)
                @php $total = $key === 'all' ? $counts->sum() : ($counts[$key] ?? 0); @endphp
                <a href="{{ route('admin.orders.index', $key === 'all' ? [] : ['status' => $key]) }}"
                   class="rounded-xl border bg-white p-4 shadow-sm transition hover:border-brand {{ ($status ?? 'all') === $key || ($key === 'all' && ! $status) ? 'border-brand' : 'border-gray-200' }}">
                    <p class="text-xs text-gray-500">{{ $label }}</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $total }}</p>
                </a>
            @endforeach
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-4">
            <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm lg:col-span-3">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                        <tr>
                            <th class="px-4 py-3">Order</th>
                            <th class="px-4 py-3">Buyer</th>
                            <th class="px-4 py-3">Store</th>
                            <th class="px-4 py-3">Items</th>
                            <th class="px-4 py-3 text-right">Total</th>
                            <th class="px-4 py-3">Meet-up</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($orders as $order)
                            @php
                                $badge = [
                                    'to_pay' => 'bg-amber-50 text-amber-700',
                                    'pending_meetup' => 'bg-blue-50 text-blue-700',
                                    'completed' => 'bg-green-50 text-green-700',
                                    'cancelled' => 'bg-gray-100 text-gray-600',
                                ][$order->status] ?? 'bg-gray-100 text-gray-700';
                                $next = [
                                    'pending_meetup' => ['Confirm meet-up', 'border-blue-600 text-blue-700 hover:bg-blue-50'],
                                    'completed' => ['Complete', 'border-green-600 text-green-700 hover:bg-green-50'],
                                    'cancelled' => ['Cancel', 'border-red-600 text-red-700 hover:bg-red-50'],
                                ];
                            @endphp
                            <tr class="align-top">
                                <td class="px-4 py-3">
                                    <p class="font-mono text-xs font-semibold text-gray-900">{{ $order->order_number }}</p>
                                    <p class="text-xs text-gray-500">{{ $order->placed_at?->format('M j, Y g:i A') }}</p>
                                </td>
                                <td class="px-4 py-3 text-gray-700">{{ $order->buyer->name }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $order->store->store_name }}</td>
                                <td class="px-4 py-3 text-xs text-gray-600">
                                    @foreach ($order->items as $item)
                                        <div>{{ $item->quantity }} × {{ $item->product->name }} <span class="text-gray-400">@ ₱{{ number_format($item->unit_price, 2) }}</span></div>
                                    @endforeach
                                </td>
                                <td class="px-4 py-3 text-right font-semibold text-gray-900">₱{{ number_format($order->total(), 2) }}</td>
                                <td class="px-4 py-3 text-xs text-gray-600">{{ $order->meetup?->safeZone?->name ?? '—' }}</td>
                                <td class="px-4 py-3">
                                    <span class="whitespace-nowrap rounded-full px-2 py-0.5 text-xs font-semibold {{ $badge }}">{{ str_replace('_', ' ', $order->status) }}</span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex flex-col items-end gap-1">
                                        @foreach ($flow[$order->status] ?? [] as $to)
                                            <form method="POST" action="{{ route('orders.status', $order) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="{{ $to }}">
                                                <button type="submit" @if ($to === 'cancelled') onclick="return confirm('Cancel {{ $order->order_number }}? The stock goes back to the store.')" @endif
                                                        class="whitespace-nowrap rounded-lg border px-3 py-1 text-xs font-semibold {{ $next[$to][1] }}">{{ $next[$to][0] }}</button>
                                            </form>
                                        @endforeach
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-10 text-center text-gray-500">No orders yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Report: sales per store (completed orders), SUM(quantity * unit_price) GROUP BY store --}}
            <aside class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                <h2 class="text-sm font-bold text-gray-900">Sales per store</h2>
                <p class="mb-3 text-xs text-gray-500">Completed orders only</p>
                <ul class="space-y-2 text-sm">
                    @forelse ($salesPerStore as $row)
                        <li class="flex justify-between gap-2"><span class="text-gray-700">{{ $row->store_name }}</span><span class="font-semibold text-gray-900">₱{{ number_format($row->total_sales, 2) }}</span></li>
                    @empty
                        <li class="text-gray-500">No completed sales yet.</li>
                    @endforelse
                </ul>
            </aside>
        </div>

        <div class="mt-4">{{ $orders->links() }}</div>
    </div>
</x-main-layout>
