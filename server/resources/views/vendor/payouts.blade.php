{{-- DUMMY DATA: remove when the controller passes $payouts and $balances. --}}
@php
    // Dummy business rule: payouts must be at least ₱100.
    $minPayout = 100;

    $balances = [
        'available' => 12500.00,
        'pending' => 3200.00,
        'total' => 48750.00,
        'account' => 'Maya •••• 8842',
        'accountMethod' => 'Maya',
    ];

    $payouts = [
        ['id' => 'PO-2048', 'dateLabel' => 'Oct 22, 2026', 'amount' => 5000.00, 'method' => 'Maya', 'status' => 'Completed'],
        ['id' => 'PO-2047', 'dateLabel' => 'Oct 18, 2026', 'amount' => 3200.00, 'method' => 'GCash', 'status' => 'Pending'],
        ['id' => 'PO-2046', 'dateLabel' => 'Oct 12, 2026', 'amount' => 2500.00, 'method' => 'BPI', 'status' => 'Completed'],
        ['id' => 'PO-2045', 'dateLabel' => 'Oct 05, 2026', 'amount' => 1000.00, 'method' => 'Maya', 'status' => 'Failed'],
        ['id' => 'PO-2044', 'dateLabel' => 'Sep 28, 2026', 'amount' => 1800.00, 'method' => 'GCash', 'status' => 'Completed'],
    ];
@endphp

<x-layouts.vendor :title="'Payouts'">
    {{-- TODO(backend): replace the dummy balances/history with the vendor ledger and persist requests. --}}
    <div
        x-data="{
            payouts: @js($payouts),
            available: @js($balances['available']),
            pending: @js($balances['pending']),
            account: @js($balances['account']),
            accountMethod: @js($balances['accountMethod']),
            minPayout: @js($minPayout),
            nextId: 2049,
            amount: '',
            errors: {},
            isOpen: false,
            _prev: null,

            get availableLabel() { return this.money(this.available); },
            get pendingLabel() { return this.money(this.pending); },

            money(value) {
                return '₱' + Number(value || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            },
            statusTone(status) {
                const tones = {
                    Completed: 'border-green-200 bg-green-100 text-green-700',
                    Pending: 'border-yellow-200 bg-yellow-100 text-yellow-700',
                    Failed: 'border-red-200 bg-red-100 text-red-700',
                };
                return tones[status] || 'border-gray-200 bg-gray-100 text-gray-700';
            },

            openModal() {
                this.amount = '';
                this.errors = {};
                this._prev = document.activeElement;
                this.isOpen = true;
                const scrollbar = window.innerWidth - document.documentElement.clientWidth;
                document.body.style.overflow = 'hidden';
                if (scrollbar > 0) document.body.style.paddingRight = scrollbar + 'px';
                this.$nextTick(() => this.$root.querySelector('[data-modal-panel]')?.focus());
            },
            requestClose() {
                this.isOpen = false;
                document.body.style.overflow = '';
                document.body.style.paddingRight = '';
                this.$nextTick(() => this._prev && this._prev.focus ? this._prev.focus() : null);
            },
            trapFocus(e) {
                if (!this.isOpen) return;
                const scope = this.$root.querySelector('[data-modal-panel]');
                if (!scope) return;
                const nodes = Array.from(scope.querySelectorAll('a[href],button:not([disabled]),input:not([disabled]):not([type=hidden]),select:not([disabled]),textarea:not([disabled]),[tabindex]:not([tabindex=\'-1\'])')).filter((node) => node.offsetParent !== null);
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
            },
            submit() {
                const e = {};
                const raw = this.amount;
                const numeric = Number(raw);

                if (raw === '' || raw === null || ! Number.isFinite(numeric) || numeric <= 0) {
                    e.amount = 'Enter a payout amount greater than 0.';
                } else if (numeric < this.minPayout) {
                    e.amount = 'Minimum payout is ' + this.money(this.minPayout) + '.';
                } else if (numeric > this.available) {
                    e.amount = 'Amount cannot exceed your available balance (' + this.money(this.available) + ').';
                }

                this.errors = e;
                if (Object.keys(e).length > 0) return;

                const amount = Math.round(numeric * 100) / 100;
                this.available = Math.round((this.available - amount) * 100) / 100;
                this.pending = Math.round((this.pending + amount) * 100) / 100;
                this.payouts.unshift({
                    id: 'PO-' + this.nextId++,
                    dateLabel: 'Just now',
                    amount: amount,
                    method: this.accountMethod,
                    status: 'Pending',
                });
                this.$dispatch('toast', { message: this.money(amount) + ' payout requested.' });
                this.requestClose();
            }
        }"
        class="space-y-6"
    >
        <x-seller.page-header
            title="Payouts & Earnings"
            subtitle="Manage bank account connections and payout requests."
        >
            <x-slot name="actions">
                <button
                    type="button"
                    @click="openModal()"
                    class="inline-flex items-center gap-2 rounded-xl bg-brand px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v12m0 0l-4-4m4 4l4-4M4 20h16"/></svg>
                    Request Payout
                </button>
            </x-slot>
        </x-seller.page-header>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-6 xl:grid-cols-4">
            <x-seller.stat-card label="Available Balance" :value="'₱'.number_format($balances['available'], 2)" bind="availableLabel" tone="green" />
            <x-seller.stat-card label="Pending Payouts" :value="'₱'.number_format($balances['pending'], 2)" bind="pendingLabel" tone="warning" />
            <x-seller.stat-card label="Total Earnings" :value="'₱'.number_format($balances['total'], 2)" />
            <x-seller.stat-card label="Payout Account" :value="$balances['account']" subtext="Verified e-wallet" />
        </div>

        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm" aria-label="Payout History">
            <div class="border-b border-gray-100 px-5 py-4">
                <h2 class="text-base font-bold text-gray-900">Payout History</h2>
                <p class="text-xs text-gray-500">Your recent payout requests and their status.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] text-left text-sm">
                    <thead class="border-b border-gray-100 bg-brand/5 text-gray-500">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-[11px] font-black uppercase tracking-wider">Transaction Date</th>
                            <th scope="col" class="px-6 py-4 text-right text-[11px] font-black uppercase tracking-wider">Amount</th>
                            <th scope="col" class="px-6 py-4 text-[11px] font-black uppercase tracking-wider">Method</th>
                            <th scope="col" class="px-6 py-4 text-[11px] font-black uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <template x-for="payout in payouts" :key="payout.id">
                            <tr class="transition hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <p class="text-sm font-semibold text-gray-900" x-text="payout.dateLabel"></p>
                                    <p class="text-[11px] text-gray-400" x-text="payout.id"></p>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span class="text-sm font-bold text-gray-900" x-text="money(payout.amount)"></span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm text-gray-600" x-text="payout.method"></span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex rounded-full border px-2 py-0.5 text-[10px] font-bold" :class="statusTone(payout.status)" x-text="payout.status"></span>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            <x-seller.pagination summary="Showing 1–5 of 24 payouts" :pages="[1, 2, 3]" :current="1" />
        </section>

        {{-- Request Payout modal (UI only). --}}
        <x-ui.modal max-width="max-w-lg" :sheet="false" labelledby="request-payout-title">
            <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                <h2 id="request-payout-title" class="text-lg font-bold text-gray-900">Request Payout</h2>
                <button type="button" @click="requestClose()" aria-label="Close payout request" class="rounded-lg p-2 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="space-y-4 p-6">
                <div>
                    <label for="payout-amount" class="mb-1 block text-sm font-bold text-gray-900">Amount</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-sm font-bold text-gray-400" aria-hidden="true">₱</span>
                        <input
                            id="payout-amount"
                            type="number"
                            min="0"
                            step="0.01"
                            x-model="amount"
                            placeholder="0.00"
                            :class="errors.amount ? '!border-red-400 focus:!border-red-400 focus:!ring-red-200' : ''"
                            class="w-full rounded-xl border border-gray-300 py-3 pl-9 pr-4 text-sm outline-none transition focus:border-brand focus:ring-brand"
                        >
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Minimum <span class="font-semibold text-gray-700" x-text="money(minPayout)"></span> · Available <span class="font-semibold text-gray-700" x-text="money(available)"></span></p>
                    <p x-show="errors.amount" x-cloak x-text="errors.amount" class="mt-1 text-xs font-semibold text-red-600"></p>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-bold text-gray-900">Payout account</label>
                    <div class="rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm font-semibold text-gray-700" x-text="account"></div>
                    <p class="mt-1 text-xs text-gray-500">Payouts are sent to your verified account.</p>
                </div>
            </div>

            <div class="flex flex-col-reverse gap-2 border-t border-gray-100 px-6 py-4 sm:flex-row sm:justify-end">
                <x-ui.button variant="outline" class="w-full sm:w-auto" @click="requestClose()">Cancel</x-ui.button>
                <button type="button" @click="submit()" class="inline-flex w-full items-center justify-center rounded-md bg-brand px-4 py-2 text-sm font-medium text-white transition hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-brand focus:ring-offset-2 sm:w-auto">Confirm Payout</button>
            </div>
        </x-ui.modal>
    </div>
</x-layouts.vendor>
