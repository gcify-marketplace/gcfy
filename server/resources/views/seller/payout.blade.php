<x-seller-layout>
    <x-slot name="title">Payout</x-slot>

    {{-- $transactions, $payoutStats, $tabCounts, $methods, $minPayout come from Seller\HubController
         (App\Support\SellerHub::ledger = store_transactions + unpaid payout_requests).
         Request Payout posts to /store/payouts (PayoutService checks the balance again on the server). --}}

    <div
        x-data="{
            tab: 'all',
            rows: @js($transactions),
            get visibleCount() { return this.rows.filter((row) => this.matches(row)).length; },
            matches(row) {
                return this.tab === 'all' || String(row.type).toLowerCase() === this.tab;
            }
        }"
        class="space-y-6"
    >
        <x-seller.page-header
            title="Payout"
            subtitle="Track your earnings, review transactions, and withdraw your available balance."
        >
            <x-slot name="actions">
                <button
                    type="button"
                    @click="$dispatch('open-request-payout')"
                    class="inline-flex items-center gap-2 rounded-xl bg-brand px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Request Payout
                </button>
            </x-slot>
        </x-seller.page-header>

        <x-seller.fee-note />

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 sm:gap-6">
            <x-seller.stat-card label="Available to Withdraw" :value="'₱'.number_format($payoutStats['available'], 2)" tone="brand" subtext="Ready for Payout" />
            <x-seller.stat-card label="Total Fees Paid" :value="'₱'.number_format($payoutStats['fees'], 2)" subtext="Fees Paid" />
            <x-seller.stat-card label="Total Earnings" :value="'₱'.number_format($payoutStats['earnings'], 2)" subtext="Completed sales" />
            <x-seller.stat-card label="Payment Method" :value="$payoutStats['method']" subtext="Change it in Store Settings" />
        </div>

        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm" aria-label="Transaction history">
            <div class="flex flex-col gap-3 border-b border-gray-100 p-5 sm:flex-row sm:items-center sm:justify-between">
                <x-seller.section-heading title="Transaction History" description="A complete record of your store earnings and withdrawals." />
                <div class="flex flex-wrap items-center gap-1 rounded-full border border-gray-200 bg-gray-50 p-1">
                    @foreach ([['key' => 'all', 'label' => 'All'], ['key' => 'sales', 'label' => 'Sales'], ['key' => 'fee', 'label' => 'Fee'], ['key' => 'payout', 'label' => 'Payout']] as $tab)
                        <button
                            type="button"
                            @click="tab = '{{ $tab['key'] }}'"
                            :class="tab === '{{ $tab['key'] }}' ? 'bg-brand text-white' : 'text-gray-600 hover:text-gray-900'"
                            class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold transition"
                        >
                            {{ $tab['label'] }}
                            <span
                                class="rounded-full px-1.5 py-0.5 text-[10px] font-bold"
                                :class="tab === '{{ $tab['key'] }}' ? 'bg-white/20 text-white' : 'bg-gray-200 text-gray-600'"
                            >{{ $tabCounts[$tab['key']] }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] text-left text-sm">
                    <thead class="border-b border-gray-100 bg-brand/5 text-gray-500">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-[11px] font-black uppercase tracking-wider">Transaction Date</th>
                            <th scope="col" class="px-6 py-4 text-[11px] font-black uppercase tracking-wider">Description</th>
                            <th scope="col" class="px-6 py-4 text-[11px] font-black uppercase tracking-wider">Type</th>
                            <th scope="col" class="px-6 py-4 text-[11px] font-black uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-4 text-right text-[11px] font-black uppercase tracking-wider">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($transactions as $transaction)
                            @php
                                $typeDetail = ['Sales' => 'Product Sales', 'Fee' => 'Platform Fee', 'Payout' => 'Withdrawal'][$transaction['type']] ?? 'Transaction';
                            @endphp
                            <tr x-show="matches(rows[{{ $loop->index }}])" class="transition hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <p class="text-sm font-semibold text-gray-900">{{ $transaction['date'] }}</p>
                                    <p class="text-xs text-gray-500">{{ $transaction['ref'] }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-sm font-semibold text-gray-900">{{ $transaction['description'] }}</p>
                                    <p class="text-xs text-gray-500">{{ $transaction['detail'] }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-sm font-semibold text-gray-900">{{ $transaction['type'] }}</p>
                                    <p class="text-xs text-gray-500">{{ $typeDetail }}</p>
                                </td>
                                <td class="px-6 py-4"><x-ui.status-badge :status="$transaction['status']" /></td>
                                <td class="px-6 py-4 text-right">
                                    <span class="text-sm font-bold {{ $transaction['amount'] < 0 ? 'text-red-600' : 'text-gray-900' }}">
                                        {{ $transaction['amount'] < 0 ? '-' : '' }}₱{{ number_format(abs($transaction['amount']), 2) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div x-show="visibleCount === 0" x-cloak class="p-5 text-center">
                <x-ui.empty-state title="No transactions in this tab" message="Try another tab to review a different transaction type." icon="inbox" />
                <button type="button" @click="tab = 'all'" class="mt-4 inline-flex items-center justify-center rounded-xl border border-brand px-4 py-2 text-xs font-bold text-brand transition hover:bg-brand hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">View all transactions</button>
            </div>

            <x-seller.pagination :summary="'Showing '.count($transactions).' of '.count($transactions).' transactions'" :pages="[1]" :current="1" />
        </section>

        {{-- Request payout modal. --}}
        <div
            x-data="{
                isOpen: false,
                maxAmount: @js($payoutStats['available']),
                minAmount: @js($minPayout),
                methods: @js($methods),
                error: '',
                sending: false,
                form: { amount: '', method: '', note: '' },
                defaultMethod() { const m = this.methods.find((x) => x.isDefault) || this.methods[0]; return m ? String(m.id) : ''; },
                open() {
                    this.form = { amount: '', method: this.defaultMethod(), note: '' };
                    this.error = '';
                    this.isOpen = true;
                    document.body.style.overflow = 'hidden';
                    this.$nextTick(() => this.$root.querySelector('[data-modal-panel]')?.focus());
                },
                requestClose() {
                    this.isOpen = false;
                    document.body.style.overflow = '';
                },
                submit() {
                    const amount = Number(this.form.amount);
                    if (!Number.isFinite(amount) || amount <= 0) {
                        this.error = 'Enter an amount greater than ₱0.00.';
                        return;
                    }
                    if (amount < this.minAmount) {
                        this.error = 'The smallest payout is ₱' + Number(this.minAmount).toFixed(2) + '.';
                        return;
                    }
                    if (amount > this.maxAmount) {
                        this.error = 'Amount cannot exceed your available balance of ₱' + this.maxAmount.toFixed(2) + '.';
                        return;
                    }
                    if (!this.form.method) {
                        this.error = 'Connect an e-cash account in Store Settings first.';
                        return;
                    }
                    this.error = '';
                    this.sending = true;
                    window.gcfyApi.send('POST', @js(route('store.payouts.store')), { amount: amount, payment_method_id: Number(this.form.method), note: this.form.note })
                        .then((data) => {
                            this.requestClose();
                            this.$dispatch('toast', { message: data.message });
                            setTimeout(() => window.location.reload(), 900);
                        })
                        .catch((error) => { this.error = error.message; })
                        .finally(() => { this.sending = false; });
                },
                trapFocus(e) {
                    if (!this.isOpen) return;
                    const scope = this.$root.querySelector('[data-modal-panel]');
                    if (!scope) return;
                    const nodes = Array.from(scope.querySelectorAll('a[href],button:not([disabled]),input:not([disabled]),select:not([disabled]),textarea:not([disabled]),[tabindex]:not([tabindex=\'-1\'])')).filter((n) => n.offsetParent !== null);
                    if (!nodes.length) return;
                    const first = nodes[0];
                    const last = nodes[nodes.length - 1];
                    if (e.shiftKey && (document.activeElement === first || document.activeElement === scope)) {
                        e.preventDefault();
                        last.focus();
                    } else if (!e.shiftKey && document.activeElement === last) {
                        e.preventDefault();
                        first.focus();
                    }
                }
            }"
            x-on:open-request-payout.window="open()"
            class="contents"
        >
            <x-ui.modal max-width="max-w-xl" :sheet="false" labelledby="payout-modal-title">
                <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                    <h2 id="payout-modal-title" class="text-lg font-bold text-gray-900">Request Payout</h2>
                    <button type="button" @click="requestClose()" aria-label="Close payout form" class="rounded-lg p-2 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="space-y-4 p-6">
                    <div class="rounded-xl border border-brand/20 bg-brand/5 px-4 py-3">
                        <p class="text-xs font-bold uppercase tracking-wider text-brand">Available to Withdraw</p>
                        <p class="mt-1 text-2xl font-black text-brand">₱{{ number_format($payoutStats['available'], 2) }}</p>
                    </div>
                    <div>
                        <label for="payout-amount" class="mb-1 block text-sm font-bold text-gray-900">Amount</label>
                        <input id="payout-amount" type="number" min="1" step="0.01" x-model="form.amount" :aria-describedby="error ? 'payout-amount-error' : 'payout-amount-hint'" placeholder="0.00" :class="error ? '!border-red-400 focus:!border-red-400 focus:!ring-red-200' : ''" class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-brand focus:ring-brand">
                        <p x-show="!error" id="payout-amount-hint" class="mt-1 text-xs text-gray-500">You can withdraw ₱{{ number_format($minPayout, 2) }} up to <span class="font-semibold">₱{{ number_format($payoutStats['available'], 2) }}</span>.</p>
                        <p x-show="error" x-cloak id="payout-amount-error" x-text="error" class="mt-1 text-xs font-semibold text-red-600"></p>
                    </div>
                    <div>
                        <label for="payout-method" class="mb-1 block text-sm font-bold text-gray-900">Payment method</label>
                        @if (count($methods) > 0)
                            <x-ui.select id="payout-method" x-model="form.method" placeholder="Select an account">
                                @foreach ($methods as $method)
                                    <option value="{{ $method['id'] }}">{{ $method['name'] }} · {{ $method['detail'] }}{{ $method['isDefault'] ? ' (default)' : '' }}</option>
                                @endforeach
                            </x-ui.select>
                        @else
                            <p class="rounded-xl border border-dashed border-gray-300 px-4 py-3 text-sm text-gray-600">
                                No e-cash account yet. <a href="{{ route('seller.settings') }}" class="font-bold text-brand hover:underline">Connect one in Store Settings</a>.
                            </p>
                        @endif
                    </div>
                    <div>
                        <label for="payout-note" class="mb-1 block text-sm font-bold text-gray-900">Note (optional)</label>
                        <textarea id="payout-note" rows="2" x-model="form.note" placeholder="Anything the finance team should know?" class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-brand focus:ring-brand"></textarea>
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-gray-100 px-6 py-4 sm:flex-row sm:justify-end">
                    <x-ui.button variant="outline" class="w-full sm:w-auto" @click="requestClose()">Cancel</x-ui.button>
                    <button type="button" @click="submit()" :disabled="sending" class="inline-flex w-full items-center justify-center rounded-md bg-brand px-4 py-2 text-sm font-medium text-white transition hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-brand focus:ring-offset-2 disabled:opacity-50 sm:w-auto" x-text="sending ? 'Submitting...' : 'Submit request'">Submit request</button>
                </div>
            </x-ui.modal>
        </div>
    </div>
</x-seller-layout>
