<x-main-layout>
    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="mb-6">
            <p class="text-xs font-semibold uppercase tracking-wider text-brand">Platform Administration</p>
            <h1 class="text-2xl font-bold text-gray-900">Returns and refunds</h1>
            <p class="text-sm text-gray-500">Return requests on completed orders (order_returns). Sellers decide first; step in on disputes. A refund adds a negative "refund" row to the store's ledger and returns the stock.</p>
            <div class="mt-3">@include('admin.partials.nav', ['active' => 'returns'])</div>
        </div>

        @if (session('status'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
        @endif
        @if (session('error') || $errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') ?? $errors->first() }}</div>
        @endif

        <div class="mb-6 grid grid-cols-2 gap-3 sm:grid-cols-5">
            @foreach (['all' => 'All', 'requested' => 'Requested', 'approved' => 'Approved', 'rejected' => 'Rejected', 'refunded' => 'Refunded'] as $key => $label)
                <a href="{{ route('admin.returns.index', ['status' => $key]) }}"
                   class="rounded-xl border bg-white p-4 shadow-sm transition hover:border-brand {{ $status === $key ? 'border-brand' : 'border-gray-200' }}">
                    <p class="text-xs text-gray-500">{{ $label }}</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $key === 'all' ? $counts->sum() : ($counts[$key] ?? 0) }}</p>
                </a>
            @endforeach
        </div>

        <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-4 py-3">Order</th>
                        <th class="px-4 py-3">Buyer / Store</th>
                        <th class="px-4 py-3">Reason</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($returns as $return)
                        @php($badge = ['requested' => 'bg-amber-50 text-amber-700', 'approved' => 'bg-blue-50 text-blue-700', 'rejected' => 'bg-red-50 text-red-700', 'refunded' => 'bg-green-50 text-green-700'][$return->status] ?? 'bg-gray-100 text-gray-700')
                        <tr class="align-top">
                            <td class="px-4 py-3">
                                <p class="font-mono text-xs font-semibold text-gray-900">{{ $return->order->order_number }}</p>
                                <p class="text-xs text-gray-400">Asked {{ $return->requested_at?->format('M j, Y') }}</p>
                            </td>
                            <td class="px-4 py-3 text-gray-700">{{ $return->order->buyer->name }}<span class="block text-xs text-gray-400">{{ $return->order->store->store_name }}</span></td>
                            <td class="px-4 py-3 text-gray-700">
                                {{ $return->reason }}
                                @if ($return->details)<span class="mt-1 block max-w-sm text-xs text-gray-500">{{ $return->details }}</span>@endif
                                @if ($return->seller_note)<span class="mt-1 block max-w-sm text-xs text-gray-500">Note: {{ $return->seller_note }}</span>@endif
                            </td>
                            <td class="px-4 py-3 font-semibold text-gray-900">₱{{ number_format($return->order->total(), 2) }}</td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2 py-0.5 text-xs font-semibold capitalize {{ $badge }}">{{ $return->status }}</span>
                                @if ($return->resolver)<span class="block text-xs text-gray-400">by {{ $return->resolver->name }}</span>@endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                @if ($return->status === 'requested')
                                    <form method="POST" action="{{ route('returns.update', $return) }}" class="ml-auto flex max-w-xs flex-col gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="text" name="seller_note" maxlength="255" placeholder="Note (required to reject)" class="rounded-lg border-gray-300 text-xs">
                                        <div class="flex justify-end gap-2">
                                            <button type="submit" name="action" value="approve" class="rounded-lg bg-brand px-3 py-1.5 text-xs font-semibold text-white hover:opacity-90">Approve</button>
                                            <button type="submit" name="action" value="reject" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-600 hover:bg-gray-50">Reject</button>
                                        </div>
                                    </form>
                                @elseif ($return->status === 'approved')
                                    <form method="POST" action="{{ route('returns.update', $return) }}" onsubmit="return confirm('Mark this order refunded?')">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="action" value="refund">
                                        <button type="submit" class="rounded-lg bg-green-600 px-3 py-1.5 text-xs font-semibold text-white hover:opacity-90">Mark refunded</button>
                                    </form>
                                @elseif ($return->status === 'refunded')
                                    <span class="text-xs text-gray-500">₱{{ number_format((float) $return->refund_amount, 2) }} refunded</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">No returns here.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $returns->links() }}</div>
    </div>
</x-main-layout>
