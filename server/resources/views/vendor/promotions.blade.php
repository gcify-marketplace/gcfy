{{-- DUMMY DATA: remove when the controller passes $promotions and $stats. --}}
@php
    $promotions = [
        [
            'id' => 1,
            'code' => 'AUTUMN20',
            'title' => '20% OFF Storewide',
            'type' => 'percentage',
            'value' => 20,
            'minPurchase' => 50.00,
            'startDate' => '2026-10-01',
            'endDate' => '2026-11-15',
            'ongoing' => false,
            'usageLimit' => 100,
            'usageCount' => 87,
            'discountGranted' => 1820.00,
        ],
        [
            'id' => 2,
            'code' => 'FREESHIP',
            'title' => 'Free Shipping Code',
            'type' => 'free_shipping',
            'value' => null,
            'minPurchase' => 50.00,
            'startDate' => '2026-09-01',
            'endDate' => null,
            'ongoing' => true,
            'usageLimit' => null,
            'usageCount' => 255,
            'discountGranted' => 590.00,
        ],
    ];

    $stats = [
        'usage' => 342,
        'discount' => 2410.00,
    ];

    $nextPromotionId = collect($promotions)->max('id') + 1;
@endphp

<x-layouts.vendor :title="'Promotions'">
    <div
        x-data="{
            promotions: @js($promotions),
            nextId: @js($nextPromotionId),
            isOpen: false,
            editingId: null,
            errors: {},
            _prev: null,
            form: {
                code: '',
                title: '',
                type: 'percentage',
                value: '',
                minPurchase: '',
                startDate: '',
                endDate: '',
                ongoing: false,
                usageLimit: '',
            },

            emptyForm() {
                return {
                    code: '',
                    title: '',
                    type: 'percentage',
                    value: '',
                    minPurchase: '',
                    startDate: '',
                    endDate: '',
                    ongoing: false,
                    usageLimit: '',
                };
            },
            money(value) {
                return '₱' + Number(value || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            },
            formatDate(iso, withYear = true) {
                if (!iso) return '';
                const date = new Date(iso + 'T00:00:00');
                if (Number.isNaN(date.getTime())) return iso;
                return date.toLocaleDateString('en-US', withYear
                    ? { month: 'short', day: 'numeric', year: 'numeric' }
                    : { month: 'short', day: 'numeric' });
            },
            validLabel(promo) {
                if (promo.ongoing || !promo.endDate) return 'Valid: Ongoing';
                return 'Valid: ' + this.formatDate(promo.startDate, false) + ' - ' + this.formatDate(promo.endDate, true);
            },
            usageLabel(promo) {
                const used = Number(promo.usageCount) || 0;
                if (promo.usageLimit != null) return used + ' / ' + promo.usageLimit + ' used';
                return used + ' ' + (used === 1 ? 'use' : 'uses');
            },
            get totalUsage() {
                return this.promotions.reduce((sum, promo) => sum + (Number(promo.usageCount) || 0), 0);
            },
            get totalDiscount() {
                const total = this.promotions.reduce((sum, promo) => sum + (Number(promo.discountGranted) || 0), 0);
                return this.money(total);
            },

            openCreate() {
                this.editingId = null;
                this.form = this.emptyForm();
                this.errors = {};
                this.openModal();
            },
            openEdit(id) {
                const promo = this.promotions.find((row) => row.id === id);
                if (!promo) return;
                this.editingId = id;
                this.form = {
                    code: promo.code,
                    title: promo.title,
                    type: promo.type,
                    value: promo.value == null ? '' : promo.value,
                    minPurchase: promo.minPurchase,
                    startDate: promo.startDate,
                    endDate: promo.endDate || '',
                    ongoing: !!promo.ongoing,
                    usageLimit: promo.usageLimit == null ? '' : promo.usageLimit,
                };
                this.errors = {};
                this.openModal();
            },
            openModal() {
                this._prev = document.activeElement;
                this.isOpen = true;
                const scrollbar = window.innerWidth - document.documentElement.clientWidth;
                document.body.style.overflow = 'hidden';
                if (scrollbar > 0) document.body.style.paddingRight = scrollbar + 'px';
                this.$nextTick(() => this.$root.querySelector('[data-modal-panel]')?.focus());
            },
            closeModal() {
                this.isOpen = false;
                document.body.style.overflow = '';
                document.body.style.paddingRight = '';
            },
            requestClose() {
                this.closeModal();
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
            askDeactivate() {
                if (this.editingId == null) return;
                const id = this.editingId;
                this.closeModal();
                this.$dispatch('open-deactivate-promotion', { id: id });
            },
            deactivate(id) {
                const index = this.promotions.findIndex((promo) => promo.id === id);
                if (index === -1) return;
                const [removed] = this.promotions.splice(index, 1);
                this.$dispatch('toast', { message: removed.code + ' has been deactivated.' });
            },
            save() {
                const e = {};
                const code = String(this.form.code || '').trim().toUpperCase();

                if (! code) {
                    e.code = 'Enter a promo code.';
                } else if (! /^[A-Z0-9_-]+$/.test(code)) {
                    e.code = 'Use letters, numbers, hyphens, or underscores only.';
                } else if (this.promotions.some((promo) => String(promo.code).toUpperCase() === code && promo.id !== this.editingId)) {
                    e.code = 'That code is already in use.';
                }

                const title = String(this.form.title || '').trim();
                if (! title) e.title = 'Give the promotion a title.';

                const type = this.form.type;
                let value = null;
                if (type !== 'free_shipping') {
                    const numeric = Number(this.form.value);
                    if (this.form.value === '' || this.form.value === null || ! Number.isFinite(numeric) || numeric <= 0) {
                        e.value = 'Enter a discount value greater than 0.';
                    } else if (type === 'percentage' && numeric > 100) {
                        e.value = 'Percentage discounts cannot exceed 100.';
                    } else {
                        value = numeric;
                    }
                }

                let minPurchase = 0;
                if (this.form.minPurchase === '' || this.form.minPurchase === null) {
                    e.minPurchase = 'Enter a minimum purchase (0 is allowed).';
                } else {
                    const numeric = Number(this.form.minPurchase);
                    if (! Number.isFinite(numeric) || numeric < 0) {
                        e.minPurchase = 'Minimum purchase must be 0 or more.';
                    } else {
                        minPurchase = numeric;
                    }
                }

                if (! this.form.startDate) e.startDate = 'Choose a start date.';

                const ongoing = !! this.form.ongoing;
                if (! ongoing) {
                    if (! this.form.endDate) {
                        e.endDate = 'Choose an end date or mark it Ongoing.';
                    } else if (this.form.startDate && this.form.endDate < this.form.startDate) {
                        e.endDate = 'End date must be on or after the start date.';
                    }
                }

                let usageLimit = null;
                if (this.form.usageLimit !== '' && this.form.usageLimit !== null) {
                    const numeric = Number(this.form.usageLimit);
                    if (! Number.isInteger(numeric) || numeric < 1) {
                        e.usageLimit = 'Usage limit must be a whole number of 1 or more.';
                    } else {
                        usageLimit = numeric;
                    }
                }

                this.errors = e;
                if (Object.keys(e).length > 0) return;

                const payload = {
                    code: code,
                    title: title,
                    type: type,
                    value: value,
                    minPurchase: minPurchase,
                    startDate: this.form.startDate,
                    endDate: ongoing ? null : this.form.endDate,
                    ongoing: ongoing,
                    usageLimit: usageLimit,
                };

                if (this.editingId != null) {
                    const promo = this.promotions.find((row) => row.id === this.editingId);
                    if (promo) Object.assign(promo, payload);
                    this.$dispatch('toast', { message: 'Promotion updated.' });
                } else {
                    this.promotions.push({ ...payload, id: this.nextId++, usageCount: 0, discountGranted: 0 });
                    this.$dispatch('toast', { message: 'Promotion created.' });
                }

                this.requestClose();
            }
        }"
        x-on:open-deactivate-promotion-confirmed.window="deactivate($event.detail && $event.detail.id)"
        class="space-y-6"
    >
        <x-seller.page-header
            title="Promotions"
            subtitle="Create and manage promo codes buyers can apply at checkout."
        >
            <x-slot name="actions">
                <button
                    type="button"
                    @click="openCreate()"
                    class="inline-flex items-center gap-2 rounded-xl bg-brand px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Create New Promotion
                </button>
            </x-slot>
        </x-seller.page-header>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-6">
            <x-seller.stat-card label="Total Promo Usage" :value="$stats['usage']" bind="totalUsage" unit="Times" />
            <x-seller.stat-card label="Total Discount Value Granted" :value="'₱'.number_format($stats['discount'], 2)" bind="totalDiscount" tone="green" />
        </div>

        <section class="rounded-2xl border border-gray-200 bg-white shadow-sm" aria-label="Active Promotions">
            <div class="flex flex-col gap-2 border-b border-gray-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="min-w-0">
                    <h2 class="text-base font-bold text-gray-900">Active Promotions</h2>
                    <p class="text-xs text-gray-500">Buyers can apply these codes at checkout.</p>
                </div>
                <span class="inline-flex w-fit items-center gap-1.5 rounded-full border border-green-200 bg-green-50 px-2.5 py-1 text-[10px] font-bold text-green-700">
                    <span x-text="promotions.length"></span> active
                </span>
            </div>

            <div class="grid grid-cols-1 gap-4 p-5 md:grid-cols-2 xl:grid-cols-3">
                <template x-for="promo in promotions" :key="promo.id">
                    <article class="flex h-full flex-col gap-3 rounded-2xl border border-gray-200 bg-white p-4 shadow-sm">
                        <div class="flex items-start justify-between gap-2">
                            <span class="inline-flex max-w-full items-center truncate rounded-lg border border-brand/20 bg-brand/10 px-2.5 py-1 font-mono text-xs font-black tracking-wider text-brand" x-text="promo.code"></span>
                            <x-ui.status-badge status="Active" />
                        </div>

                        <div class="min-w-0">
                            <h3 class="text-sm font-bold text-gray-900" x-text="promo.title"></h3>
                            <p class="mt-1 text-xs text-gray-500" x-text="validLabel(promo)"></p>
                            <p class="mt-0.5 text-xs text-gray-500" x-text="'Min. Purchase: ' + money(promo.minPurchase)"></p>
                        </div>

                        <div class="mt-auto flex items-center justify-between gap-2 border-t border-gray-100 pt-3">
                            <span class="text-[10px] font-semibold uppercase tracking-wider text-gray-400" x-text="usageLabel(promo)"></span>
                            <button
                                type="button"
                                @click="openEdit(promo.id)"
                                class="inline-flex items-center gap-1 rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs font-bold text-gray-700 transition hover:border-brand hover:text-brand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand"
                            >
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                Edit Promo
                            </button>
                        </div>
                    </article>
                </template>
            </div>

            <div x-show="promotions.length === 0" x-cloak class="p-5">
                <x-ui.empty-state title="No active promotions yet" message="Create a promo code to start offering discounts to buyers." icon="inbox" />
                <div class="mt-4 text-center">
                    <button
                        type="button"
                        @click="openCreate()"
                        class="inline-flex items-center gap-2 rounded-xl bg-brand px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2"
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Create New Promotion
                    </button>
                </div>
            </div>
        </section>

        {{-- Create / edit promotion modal (UI only). --}}
        <x-ui.modal max-width="max-w-2xl" :sheet="false" labelledby="promotion-modal-title">
            <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                <h2 id="promotion-modal-title" class="text-lg font-bold text-gray-900" x-text="editingId ? 'Edit Promotion' : 'Create New Promotion'"></h2>
                <button type="button" @click="requestClose()" aria-label="Close promotion form" class="rounded-lg p-2 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="max-h-[60vh] space-y-4 overflow-y-auto p-6">
                <div>
                    <label for="promo-code" class="mb-1 block text-sm font-bold text-gray-900">Promo code <span class="text-red-500" aria-hidden="true">*</span></label>
                    <input
                        id="promo-code"
                        type="text"
                        x-model="form.code"
                        @input="form.code = form.code.toUpperCase()"
                        placeholder="e.g. AUTUMN20"
                        autocapitalize="characters"
                        autocomplete="off"
                        spellcheck="false"
                        :class="errors.code ? '!border-red-400 focus:!border-red-400 focus:!ring-red-200' : ''"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 font-mono text-sm uppercase tracking-wider outline-none transition focus:border-brand focus:ring-brand"
                    >
                    <p x-show="errors.code" x-cloak x-text="errors.code" class="mt-1 text-xs font-semibold text-red-600"></p>
                </div>

                <div>
                    <label for="promo-title" class="mb-1 block text-sm font-bold text-gray-900">Title <span class="text-red-500" aria-hidden="true">*</span></label>
                    <input
                        id="promo-title"
                        type="text"
                        x-model="form.title"
                        placeholder="e.g. 20% OFF Storewide"
                        :class="errors.title ? '!border-red-400 focus:!border-red-400 focus:!ring-red-200' : ''"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-brand focus:ring-brand"
                    >
                    <p x-show="errors.title" x-cloak x-text="errors.title" class="mt-1 text-xs font-semibold text-red-600"></p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="promo-type" class="mb-1 block text-sm font-bold text-gray-900">Type <span class="text-red-500" aria-hidden="true">*</span></label>
                        <select id="promo-type" x-model="form.type" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-brand focus:ring-brand">
                            <option value="percentage">Percentage</option>
                            <option value="fixed">Fixed amount</option>
                            <option value="free_shipping">Free shipping</option>
                        </select>
                    </div>

                    <div x-show="form.type !== 'free_shipping'" x-cloak>
                        <label for="promo-value" class="mb-1 block text-sm font-bold text-gray-900" x-text="form.type === 'fixed' ? 'Discount value (₱)' : 'Discount value (%)'"></label>
                        <input
                            id="promo-value"
                            type="number"
                            min="0"
                            step="0.01"
                            x-model="form.value"
                            :max="form.type === 'percentage' ? 100 : null"
                            :class="errors.value ? '!border-red-400 focus:!border-red-400 focus:!ring-red-200' : ''"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-brand focus:ring-brand"
                        >
                        <p x-show="errors.value" x-cloak x-text="errors.value" class="mt-1 text-xs font-semibold text-red-600"></p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="promo-min" class="mb-1 block text-sm font-bold text-gray-900">Minimum purchase (₱)</label>
                        <input
                            id="promo-min"
                            type="number"
                            min="0"
                            step="0.01"
                            x-model="form.minPurchase"
                            :class="errors.minPurchase ? '!border-red-400 focus:!border-red-400 focus:!ring-red-200' : ''"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-brand focus:ring-brand"
                        >
                        <p x-show="errors.minPurchase" x-cloak x-text="errors.minPurchase" class="mt-1 text-xs font-semibold text-red-600"></p>
                    </div>

                    <div>
                        <label for="promo-usage" class="mb-1 block text-sm font-bold text-gray-900">Usage limit <span class="font-normal text-gray-400">(optional)</span></label>
                        <input
                            id="promo-usage"
                            type="number"
                            min="1"
                            step="1"
                            x-model="form.usageLimit"
                            placeholder="Unlimited"
                            :class="errors.usageLimit ? '!border-red-400 focus:!border-red-400 focus:!ring-red-200' : ''"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-brand focus:ring-brand"
                        >
                        <p x-show="errors.usageLimit" x-cloak x-text="errors.usageLimit" class="mt-1 text-xs font-semibold text-red-600"></p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="promo-start" class="mb-1 block text-sm font-bold text-gray-900">Start date <span class="text-red-500" aria-hidden="true">*</span></label>
                        <input
                            id="promo-start"
                            type="date"
                            x-model="form.startDate"
                            :class="errors.startDate ? '!border-red-400 focus:!border-red-400 focus:!ring-red-200' : ''"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-brand focus:ring-brand"
                        >
                        <p x-show="errors.startDate" x-cloak x-text="errors.startDate" class="mt-1 text-xs font-semibold text-red-600"></p>
                    </div>

                    <div>
                        <label for="promo-end" class="mb-1 block text-sm font-bold text-gray-900">End date</label>
                        <input
                            id="promo-end"
                            type="date"
                            x-model="form.endDate"
                            :disabled="form.ongoing"
                            :class="errors.endDate ? '!border-red-400 focus:!border-red-400 focus:!ring-red-200' : ''"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-brand focus:ring-brand disabled:cursor-not-allowed disabled:bg-gray-100 disabled:text-gray-400"
                        >
                        <p x-show="errors.endDate" x-cloak x-text="errors.endDate" class="mt-1 text-xs font-semibold text-red-600"></p>
                    </div>
                </div>

                <label class="inline-flex items-center gap-2 text-sm font-semibold text-gray-700">
                    <input type="checkbox" x-model="form.ongoing" @change="if (form.ongoing) form.endDate = ''" class="h-4 w-4 rounded border-gray-300 text-brand focus:ring-brand">
                    Ongoing (no end date)
                </label>
            </div>

            <div class="flex flex-col gap-2 border-t border-gray-100 px-6 py-4 sm:flex-row sm:items-center">
                <button
                    type="button"
                    x-show="editingId != null"
                    x-cloak
                    @click="askDeactivate()"
                    class="inline-flex items-center justify-center rounded-md border border-red-200 bg-red-50 px-4 py-2 text-sm font-semibold text-red-600 transition hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                >
                    Deactivate
                </button>
                <div class="flex flex-col-reverse gap-2 sm:ml-auto sm:flex-row">
                    <x-ui.button variant="outline" class="w-full sm:w-auto" @click="requestClose()">Cancel</x-ui.button>
                    <button type="button" @click="save()" class="inline-flex w-full items-center justify-center rounded-md bg-brand px-4 py-2 text-sm font-medium text-white transition hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-brand focus:ring-offset-2 sm:w-auto">Save promotion</button>
                </div>
            </div>
        </x-ui.modal>

        <x-ui.confirm-dialog
            event="open-deactivate-promotion"
            title="Deactivate this promotion?"
            message="Buyers will no longer be able to use this promo code. You can create a new promotion anytime."
            confirm-label="Deactivate"
            :danger="true"
        />
    </div>
</x-layouts.vendor>
