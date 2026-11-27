<x-admin.layout
    active="orders"
    title="Orders and meet-ups"
    subtitle="Flow: To pay → Pending meet-up → Completed (or Cancelled). Completing an order adds a sale to the seller's ledger."
>
    {{-- Orders by status (GROUP BY status) --}}
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
        @foreach (['all' => 'All', 'to_pay' => 'To pay', 'pending_meetup' => 'Pending meet-up', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $key => $label)
            @php
                $total = $key === 'all' ? $counts->sum() : ($counts[$key] ?? 0);
                $isActive = ($status ?? 'all') === $key || ($key === 'all' && ! $status);
            @endphp
            <x-admin.filter-card
                :href="route('admin.orders.index', $key === 'all' ? [] : ['status' => $key])"
                :label="$label"
                :value="$total"
                :active="$isActive"
            />
        @endforeach
    </div>

    {{-- Full-width Orders table so all 8 columns fit without horizontal scroll --}}
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto lg:overflow-x-visible">
            <table class="w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-3 py-3">Order</th>
                        <th class="px-3 py-3">Buyer</th>
                        <th class="px-3 py-3">Store</th>
                        <th class="px-3 py-3">Items</th>
                        <th class="whitespace-nowrap px-3 py-3 text-right">Total</th>
                        <th class="px-3 py-3">Meet-up</th>
                        <th class="whitespace-nowrap px-3 py-3">Status</th>
                        <th class="whitespace-nowrap px-3 py-3 text-right">Action</th>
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
                        <tr class="align-top transition-colors hover:bg-gray-50/60">
                            <td class="px-3 py-3">
                                <p class="font-mono text-xs font-semibold text-gray-900">{{ $order->order_number }}</p>
                                <p class="mt-0.5 text-xs text-gray-500">{{ $order->placed_at?->format('M j, Y g:i A') }}</p>
                            </td>
                            <td class="break-words px-3 py-3 text-gray-700">{{ $order->buyer->name }}</td>
                            <td class="break-words px-3 py-3 text-gray-700">{{ $order->store->store_name }}</td>
                            <td class="break-words px-3 py-3 text-xs text-gray-600">
                                @foreach ($order->items as $item)
                                    <div>{{ $item->quantity }} × {{ $item->product->name }} <span class="whitespace-nowrap text-gray-400">@ ₱{{ number_format($item->unit_price, 2) }}</span></div>
                                @endforeach
                            </td>
                            <td class="whitespace-nowrap px-3 py-3 text-right font-semibold text-gray-900">₱{{ number_format($order->total(), 2) }}</td>
                            <td class="break-words px-3 py-3 text-xs text-gray-600">{{ $order->meetup?->safeZone?->name ?? '—' }}</td>
                            <td class="whitespace-nowrap px-3 py-3">
                                <span class="inline-flex items-center whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold capitalize {{ $badge }}">{{ str_replace('_', ' ', $order->status) }}</span>
                            </td>
                            <td class="whitespace-nowrap px-3 py-3 text-right">
                                <div class="flex flex-col items-end gap-1.5">
                                    @foreach ($flow[$order->status] ?? [] as $to)
                                        <form method="POST" action="{{ route('orders.status', $order) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="{{ $to }}">
                                            <button type="submit" @if ($to === 'cancelled') onclick="return confirm('Cancel {{ $order->order_number }}? The stock goes back to the store.')" @endif
                                                    class="whitespace-nowrap rounded-lg border px-2.5 py-1 text-xs font-semibold transition {{ $next[$to][1] }}">{{ $next[$to][0] }}</button>
                                        </form>
                                    @endforeach
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center text-sm text-gray-500">No orders yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($orders->hasPages())
            <div class="border-t border-gray-100 px-5 py-3.5">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

    {{-- Report: sales per store (completed orders), SUM(quantity * unit_price) GROUP BY store --}}
    <aside class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
        <div class="flex flex-wrap items-baseline justify-between gap-2">
            <h2 class="text-base font-bold text-gray-900">Sales per store</h2>
            <p class="text-xs text-gray-500">Completed orders only</p>
        </div>
        @if ($salesPerStore->isEmpty())
            <p class="mt-4 py-4 text-center text-sm text-gray-500">No completed sales yet.</p>
        @else
            <ul class="mt-4 grid grid-cols-1 gap-3 text-sm sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($salesPerStore as $row)
                    <li class="flex items-center justify-between gap-3 rounded-xl border border-gray-100 bg-gray-50/70 px-4 py-2.5">
                        <span class="min-w-0 truncate text-gray-700">{{ $row->store_name }}</span>
                        <span class="shrink-0 font-semibold text-gray-900">₱{{ number_format($row->total_sales, 2) }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </aside>
</x-admin.layout>
