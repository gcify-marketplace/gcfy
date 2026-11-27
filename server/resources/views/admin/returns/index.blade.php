<x-admin.layout
    active="returns"
    title="Returns and refunds"
    subtitle='Return requests on completed orders (order_returns). Sellers decide first; step in on disputes. A refund adds a negative "refund" row to the store&apos;s ledger and returns the stock.'
>
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
        @foreach (['all' => 'All', 'requested' => 'Requested', 'approved' => 'Approved', 'rejected' => 'Rejected', 'refunded' => 'Refunded'] as $key => $label)
            <x-admin.filter-card
                :href="route('admin.returns.index', ['status' => $key])"
                :label="$label"
                :value="$key === 'all' ? $counts->sum() : ($counts[$key] ?? 0)"
                :active="$status === $key"
            />
        @endforeach
    </div>

    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto lg:overflow-x-visible">
            <table class="w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-3 py-3">Order</th>
                        <th class="px-3 py-3">Buyer / Store</th>
                        <th class="px-3 py-3">Reason</th>
                        <th class="whitespace-nowrap px-3 py-3 text-right">Total</th>
                        <th class="whitespace-nowrap px-3 py-3">Status</th>
                        <th class="whitespace-nowrap px-3 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($returns as $return)
                        @php($badge = ['requested' => 'bg-amber-50 text-amber-700', 'approved' => 'bg-blue-50 text-blue-700', 'rejected' => 'bg-red-50 text-red-700', 'refunded' => 'bg-green-50 text-green-700'][$return->status] ?? 'bg-gray-100 text-gray-700')
                        <tr class="align-top transition-colors hover:bg-gray-50/60">
                            <td class="px-3 py-3">
                                <p class="font-mono text-xs font-semibold text-gray-900">{{ $return->order->order_number }}</p>
                                <p class="mt-0.5 text-xs text-gray-400">Asked {{ $return->requested_at?->format('M j, Y') }}</p>
                            </td>
                            <td class="break-words px-3 py-3 text-gray-700">
                                {{ $return->order->buyer->name }}
                                <span class="block text-xs text-gray-400">{{ $return->order->store->store_name }}</span>
                            </td>
                            <td class="break-words px-3 py-3 text-gray-700">
                                {{ $return->reason }}
                                @if ($return->details)<span class="mt-1 block max-w-xs text-xs text-gray-500">{{ $return->details }}</span>@endif
                                @if ($return->seller_note)<span class="mt-1 block max-w-xs text-xs text-gray-500">Note: {{ $return->seller_note }}</span>@endif
                            </td>
                            <td class="whitespace-nowrap px-3 py-3 text-right font-semibold text-gray-900">₱{{ number_format($return->order->total(), 2) }}</td>
                            <td class="whitespace-nowrap px-3 py-3">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold capitalize {{ $badge }}">{{ $return->status }}</span>
                                @if ($return->resolver)<span class="mt-0.5 block text-xs text-gray-400">by {{ $return->resolver->name }}</span>@endif
                            </td>
                            <td class="px-3 py-3 text-right">
                                @if ($return->status === 'requested')
                                    <form method="POST" action="{{ route('returns.update', $return) }}" class="ml-auto flex max-w-xs flex-col gap-1.5">
                                        @csrf
                                        @method('PATCH')
                                        <input type="text" name="seller_note" maxlength="255" placeholder="Note (required to reject)" class="w-full rounded-lg border-gray-300 text-xs shadow-sm focus:border-brand focus:ring-brand">
                                        <div class="flex justify-end gap-1.5">
                                            <button type="submit" name="action" value="approve" class="rounded-lg bg-brand px-2.5 py-1 text-xs font-semibold text-white transition hover:opacity-90">Approve</button>
                                            <button type="submit" name="action" value="reject" class="rounded-lg border border-gray-200 px-2.5 py-1 text-xs font-semibold text-gray-600 transition hover:bg-gray-50">Reject</button>
                                        </div>
                                    </form>
                                @elseif ($return->status === 'approved')
                                    <form method="POST" action="{{ route('returns.update', $return) }}" onsubmit="return confirm('Mark this order refunded?')">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="action" value="refund">
                                        <button type="submit" class="whitespace-nowrap rounded-lg bg-green-600 px-2.5 py-1 text-xs font-semibold text-white transition hover:opacity-90">Mark refunded</button>
                                    </form>
                                @elseif ($return->status === 'refunded')
                                    <span class="whitespace-nowrap text-xs text-gray-500">₱{{ number_format((float) $return->refund_amount, 2) }} refunded</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-sm text-gray-500">No returns here.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($returns->hasPages())
            <div class="border-t border-gray-100 px-5 py-3.5">
                {{ $returns->links() }}
            </div>
        @endif
    </div>
</x-admin.layout>
