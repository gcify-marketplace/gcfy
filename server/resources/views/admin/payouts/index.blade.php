<x-admin.layout
    active="payouts"
    title="Payout requests"
    subtitle='Send sellers&apos; and vendors&apos; balances to their e-cash accounts. "Paid" adds the payout to the store&apos;s ledger.'
>
    {{-- Totals per status (GROUP BY status) --}}
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
        @foreach (['' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'paid' => 'Paid', 'rejected' => 'Rejected'] as $key => $label)
            @php
                $total = $key === '' ? $counts->sum('total') : ($counts[$key]->total ?? 0);
                $amount = $key === '' ? $counts->sum('amount') : ($counts[$key]->amount ?? 0);
            @endphp
            <x-admin.filter-card
                :href="route('admin.payouts.index', array_filter(['status' => $key ?: null]))"
                :label="$label"
                :value="$total"
                :subtext="'₱'.number_format((float) $amount, 2)"
                :active="(string) $status === $key"
            />
        @endforeach
    </div>

    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto lg:overflow-x-visible">
            <table class="w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="whitespace-nowrap px-3 py-3">Ref</th>
                        <th class="px-3 py-3">Store</th>
                        <th class="px-3 py-3">Send to</th>
                        <th class="whitespace-nowrap px-3 py-3 text-right">Amount</th>
                        <th class="px-3 py-3">Requested</th>
                        <th class="whitespace-nowrap px-3 py-3">Status</th>
                        <th class="whitespace-nowrap px-3 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($payouts as $payout)
                        @php
                            $method = $payout->paymentMethod;
                            $badge = ['pending' => 'bg-amber-50 text-amber-700', 'approved' => 'bg-blue-50 text-blue-700', 'paid' => 'bg-green-50 text-green-700', 'rejected' => 'bg-red-50 text-red-700'][$payout->status] ?? 'bg-gray-100 text-gray-700';
                            $next = ['pending' => ['approved' => 'Approve', 'paid' => 'Mark paid', 'rejected' => 'Reject'], 'approved' => ['paid' => 'Mark paid', 'rejected' => 'Reject']][$payout->status] ?? [];
                        @endphp
                        <tr class="align-top transition-colors hover:bg-gray-50/60">
                            <td class="whitespace-nowrap px-3 py-3 font-mono text-xs font-semibold text-gray-900">PO-{{ $payout->payout_id }}</td>
                            <td class="break-words px-3 py-3 font-medium text-gray-700">{{ $method->store->store_name }}</td>
                            <td class="break-words px-3 py-3 text-gray-600">
                                {{ \App\Services\PayoutService::PROVIDERS[$method->provider] ?? $method->provider }}: {{ $method->account_number }}
                                <span class="block text-xs text-gray-400">{{ $method->account_name }}</span>
                            </td>
                            <td class="whitespace-nowrap px-3 py-3 text-right font-semibold text-gray-900">₱{{ number_format((float) $payout->amount, 2) }}</td>
                            <td class="break-words px-3 py-3 text-xs text-gray-600">
                                {{ $payout->requested_at?->format('M j, Y g:i A') }}
                                @if ($payout->note)
                                    <span class="block text-gray-400">"{{ $payout->note }}"</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-3 py-3">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold capitalize {{ $badge }}">{{ $payout->status }}</span>
                                @if ($payout->processor)
                                    <span class="mt-0.5 block text-xs text-gray-400">by {{ $payout->processor->name }}</span>
                                @endif
                            </td>
                            <td class="px-3 py-3 text-right">
                                <div class="flex flex-wrap justify-end gap-1.5">
                                    @foreach ($next as $to => $label)
                                        <form method="POST" action="{{ route('admin.payouts.process', $payout) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="{{ $to }}">
                                            <button type="submit" class="whitespace-nowrap rounded-lg px-2.5 py-1 text-xs font-semibold transition {{ $to === 'rejected' ? 'border border-red-200 text-red-600 hover:bg-red-50' : 'bg-brand text-white hover:opacity-90' }}">{{ $label }}</button>
                                        </form>
                                    @endforeach
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-sm text-gray-500">No payout requests here.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($payouts->hasPages())
            <div class="border-t border-gray-100 px-5 py-3.5">
                {{ $payouts->links() }}
            </div>
        @endif
    </div>
</x-admin.layout>
