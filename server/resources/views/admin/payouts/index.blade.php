<x-main-layout>
    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="mb-6">
            <p class="text-xs font-semibold uppercase tracking-wider text-brand">Platform Administration</p>
            <h1 class="text-2xl font-bold text-gray-900">Payout requests</h1>
            <p class="text-sm text-gray-500">Send sellers' and vendors' balances to their e-cash accounts. "Paid" adds the payout to the store's ledger.</p>
            <div class="mt-3">@include('admin.partials.nav', ['active' => 'payouts'])</div>
        </div>

        @if (session('status'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ $errors->first() }}</div>
        @endif

        {{-- Totals per status (GROUP BY status) --}}
        <div class="mb-6 grid grid-cols-2 gap-3 sm:grid-cols-5">
            @foreach (['' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'paid' => 'Paid', 'rejected' => 'Rejected'] as $key => $label)
                @php
                    $total = $key === '' ? $counts->sum('total') : ($counts[$key]->total ?? 0);
                    $amount = $key === '' ? $counts->sum('amount') : ($counts[$key]->amount ?? 0);
                @endphp
                <a href="{{ route('admin.payouts.index', array_filter(['status' => $key ?: null])) }}"
                   class="rounded-xl border bg-white p-4 shadow-sm transition hover:border-brand {{ (string) $status === $key ? 'border-brand' : 'border-gray-200' }}">
                    <p class="text-xs text-gray-500">{{ $label }}</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $total }}</p>
                    <p class="text-xs text-gray-500">₱{{ number_format((float) $amount, 2) }}</p>
                </a>
            @endforeach
        </div>

        <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-4 py-3">Ref</th>
                        <th class="px-4 py-3">Store</th>
                        <th class="px-4 py-3">Send to</th>
                        <th class="px-4 py-3 text-right">Amount</th>
                        <th class="px-4 py-3">Requested</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($payouts as $payout)
                        @php
                            $method = $payout->paymentMethod;
                            $badge = ['pending' => 'bg-amber-50 text-amber-700', 'approved' => 'bg-blue-50 text-blue-700', 'paid' => 'bg-green-50 text-green-700', 'rejected' => 'bg-red-50 text-red-700'][$payout->status] ?? 'bg-gray-100 text-gray-700';
                            $next = ['pending' => ['approved' => 'Approve', 'paid' => 'Mark paid', 'rejected' => 'Reject'], 'approved' => ['paid' => 'Mark paid', 'rejected' => 'Reject']][$payout->status] ?? [];
                        @endphp
                        <tr>
                            <td class="px-4 py-3 font-medium text-gray-900">PO-{{ $payout->payout_id }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $method->store->store_name }}</td>
                            <td class="px-4 py-3 text-gray-600">
                                {{ \App\Services\PayoutService::PROVIDERS[$method->provider] ?? $method->provider }}: {{ $method->account_number }}
                                <span class="block text-xs text-gray-400">{{ $method->account_name }}</span>
                            </td>
                            <td class="px-4 py-3 text-right font-semibold text-gray-900">₱{{ number_format((float) $payout->amount, 2) }}</td>
                            <td class="px-4 py-3 text-gray-600">
                                {{ $payout->requested_at?->format('M j, Y g:i A') }}
                                @if ($payout->note)
                                    <span class="block text-xs text-gray-400">"{{ $payout->note }}"</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2 py-0.5 text-xs font-semibold capitalize {{ $badge }}">{{ $payout->status }}</span>
                                @if ($payout->processor)
                                    <span class="block text-xs text-gray-400">by {{ $payout->processor->name }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex justify-end gap-2">
                                    @foreach ($next as $to => $label)
                                        <form method="POST" action="{{ route('admin.payouts.process', $payout) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="{{ $to }}">
                                            <button type="submit" class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ $to === 'rejected' ? 'border border-red-200 text-red-600 hover:bg-red-50' : 'bg-brand text-white hover:opacity-90' }}">{{ $label }}</button>
                                        </form>
                                    @endforeach
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">No payout requests here.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $payouts->links() }}</div>
    </div>
</x-main-layout>
