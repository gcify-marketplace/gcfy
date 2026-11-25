<x-seller-layout>
    <x-slot name="title">Promotions</x-slot>

    @php
        // $promotions, $promotionStats, $productScopes come from Seller\PromotionController (App\Services\PromotionService).
        // Status (Active / Scheduled / Expired) is computed from the promotion dates.
        $initialStatuses = collect($promotions)->pluck('status', 'id')->all();
        $promotionPayloads = collect($promotions)->mapWithKeys(fn ($promotion) => [$promotion['id'] => $promotion['form']])->all();
    @endphp

    <div
        x-data="{
            tab: 'all',
            statuses: @js($initialStatuses),
            get visibleCount() { return Object.keys(this.statuses).filter((id) => this.matchesTab(id)).length; },
            get tabCounts() {
                const counts = { all: 0, active: 0, scheduled: 0, expired: 0 };
                Object.values(this.statuses).forEach((status) => {
                    counts.all += 1;
                    const key = String(status).toLowerCase();
                    if (Object.prototype.hasOwnProperty.call(counts, key)) counts[key] += 1;
                });
                return counts;
            },
            matchesTab(id) {
                const status = String(this.statuses[id] || '').toLowerCase();
                return this.tab === 'all' || status === this.tab;
            },
            deactivate(id) {
                if (id == null) return;
                window.gcfyApi.send('PATCH', @js(url('/seller/promotions')) + '/' + id + '/deactivate')
                    .then((data) => {
                        this.statuses[id] = 'Expired';
                        this.$dispatch('toast', { message: data.message });
                    })
                    .catch((error) => this.$dispatch('toast', { message: error.message }));
            }
        }"
        x-on:open-deactivate-promotion-confirmed.window="deactivate($event.detail && $event.detail.id)"
        class="space-y-6"
    >
        <x-seller.page-header
            title="Promotions"
            subtitle="Create compelling offers and give your products more reasons to be discovered."
        >
            <x-slot name="actions">
                <button
                    type="button"
                    @click="$dispatch('open-promotion-modal')"
                    class="inline-flex items-center gap-2 rounded-xl bg-brand px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    New promotion
                </button>
            </x-slot>
        </x-seller.page-header>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 sm:gap-6">
            <x-seller.stat-card label="Total Promotion" :value="$promotionStats['total']" tone="brand" />
            <x-seller.stat-card label="Active Now" :value="$promotionStats['active']" />
            <x-seller.stat-card label="Scheduled" :value="$promotionStats['scheduled']" />
            <x-seller.stat-card label="Expired" :value="$promotionStats['expired']" />
        </div>

        {{-- Beginner note: the tabs only change Alpine state; the same server-rendered rows are filtered with x-show. --}}
        <section class="rounded-2xl border border-gray-200 bg-white shadow-sm" aria-label="Your promotions">
            <div class="flex flex-col gap-3 border-b border-gray-100 p-5 sm:flex-row sm:items-center sm:justify-between">
                <x-seller.section-heading title="Your promotions" />
                <div class="flex flex-wrap items-center gap-1 rounded-full border border-gray-200 bg-gray-50 p-1">
                    @foreach ([['key' => 'all', 'label' => 'All'], ['key' => 'active', 'label' => 'Active'], ['key' => 'scheduled', 'label' => 'Scheduled'], ['key' => 'expired', 'label' => 'Expired']] as $tab)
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
                                x-text="tabCounts['{{ $tab['key'] }}']"
                            ></span>
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="divide-y divide-gray-100">
                @foreach ($promotions as $promotion)
                    <article x-show="matchesTab({{ $promotion['id'] }})" class="grid gap-4 p-5 sm:grid-cols-[6rem_minmax(0,1fr)_auto] sm:items-start">
                        <div class="flex h-24 w-24 items-center justify-center rounded-xl bg-brand/10 text-brand" aria-hidden="true">
                            <svg class="h-9 w-9" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5a1.99 1.99 0 011.414.586l7 7a2 2 0 010 2.828l-5.172 5.172a2 2 0 01-2.828 0l-7-7A1.99 1.99 0 013 11V6a3 3 0 013-3z"/></svg>
                        </div>

                        <div class="min-w-0">
                            <template x-if="statuses[{{ $promotion['id'] }}] === 'Active'"><x-ui.status-badge status="Active" /></template>
                            <template x-if="statuses[{{ $promotion['id'] }}] === 'Scheduled'"><x-ui.status-badge status="Scheduled" /></template>
                            <template x-if="statuses[{{ $promotion['id'] }}] === 'Expired'"><x-ui.status-badge status="Expired" /></template>

                            <h3 class="mt-2 text-base font-bold tracking-tight text-gray-900">{{ $promotion['name'] }}</h3>
                            <p class="text-sm text-gray-500">{{ $promotion['description'] }}</p>

                            <dl class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-3">
                                <div>
                                    <dt class="text-xs font-bold text-gray-900">Discount Offers</dt>
                                    <dd class="mt-0.5 text-sm text-gray-600">{{ $promotion['discount'] }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-bold text-gray-900">Applicable Products</dt>
                                    <dd class="mt-0.5 text-sm text-gray-600">{{ $promotion['products'] }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-bold text-gray-900">Promotion Duration</dt>
                                    <dd class="mt-0.5 text-sm text-gray-600">{{ $promotion['duration'] }}</dd>
                                </div>
                            </dl>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 sm:flex-col sm:items-end">
                            <button
                                type="button"
                                @click="$dispatch('open-promotion-modal', { id: {{ $promotion['id'] }} })"
                                class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-2 text-xs font-bold text-gray-700 transition hover:bg-gray-100"
                            >
                                Edit
                            </button>
                            <button
                                type="button"
                                x-show="statuses[{{ $promotion['id'] }}] !== 'Expired'"
                                @click="$dispatch('open-deactivate-promotion', { id: {{ $promotion['id'] }} })"
                                class="rounded-lg bg-red-600 px-4 py-2 text-xs font-bold text-white transition hover:bg-red-700"
                            >
                                Deactivate Promo
                            </button>
                        </div>
                    </article>
                @endforeach

                <div x-show="visibleCount === 0" x-cloak class="p-5">
                    <x-ui.empty-state title="No promotions in this tab" message="Try another tab or create a new promotion." icon="inbox" />
                </div>
            </div>
        </section>

        <x-ui.confirm-dialog
            event="open-deactivate-promotion"
            title="Deactivate this promotion?"
            message="The promotion ends now and buyers pay the regular price again. You can create a new promotion anytime."
            confirm-label="Deactivate"
            :danger="true"
        />

        {{-- Promotion create/edit modal. --}}
        <div
            x-data="{
                isOpen: false,
                editingId: null,
                promotionsById: @js($promotionPayloads),
                form: { name: '', description: '', discount: '', products: '', starts_on: '', ends_on: '' },
                errors: {},
                saving: false,
                today() { const d = new Date(); return new Date(d.getTime() - d.getTimezoneOffset() * 60000).toISOString().slice(0, 10); },
                open(event) {
                    const id = event && event.detail ? event.detail.id : null;
                    this.editingId = id;
                    const existing = id != null ? this.promotionsById[id] : null;
                    this.form = existing ? { ...existing } : { name: '', description: '', discount: '', products: '', starts_on: this.today(), ends_on: '' };
                    this.errors = {};
                    this.isOpen = true;
                    document.body.style.overflow = 'hidden';
                    this.$nextTick(() => this.$root.querySelector('[data-modal-panel]')?.focus());
                },
                requestClose() {
                    this.isOpen = false;
                    document.body.style.overflow = '';
                },
                save() {
                    const e = {};
                    if (!String(this.form.name).trim()) e.name = 'Give the promotion a name.';
                    const discount = Number(this.form.discount);
                    if (!Number.isFinite(discount) || discount < 1 || discount > 90) e.discount = 'Enter a discount from 1 to 90 (%).';
                    if (!this.form.products) e.products = 'Choose which products this applies to.';
                    if (!this.form.starts_on || !this.form.ends_on) e.duration = 'Pick a start and an end date.';
                    else if (this.form.ends_on < this.form.starts_on) e.duration = 'The end date cannot be before the start date.';
                    this.errors = e;
                    if (Object.keys(e).length > 0) return;
                    this.saving = true;
                    const url = this.editingId ? @js(url('/seller/promotions')) + '/' + this.editingId : @js(route('seller.promotions.store'));
                    window.gcfyApi.send(this.editingId ? 'PUT' : 'POST', url, { ...this.form, discount: discount })
                        .then((data) => {
                            this.requestClose();
                            this.$dispatch('toast', { message: data.message });
                            setTimeout(() => window.location.reload(), 700);
                        })
                        .catch((error) => {
                            const fe = error.errors || {};
                            this.errors = {
                                name: fe.name && fe.name[0],
                                discount: fe.discount && fe.discount[0],
                                products: fe.products && fe.products[0],
                                duration: (fe.starts_on && fe.starts_on[0]) || (fe.ends_on && fe.ends_on[0]),
                            };
                            if (!Object.values(this.errors).some(Boolean)) this.$dispatch('toast', { message: error.message });
                        })
                        .finally(() => { this.saving = false; });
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
            x-on:open-promotion-modal.window="open($event)"
            class="contents"
        >
            <x-ui.modal max-width="max-w-2xl" :sheet="false" labelledby="promotion-modal-title">
                <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                    <h2 id="promotion-modal-title" class="text-lg font-bold text-gray-900" x-text="editingId ? 'Edit promotion' : 'New promotion'"></h2>
                    <button type="button" @click="requestClose()" aria-label="Close promotion form" class="rounded-lg p-2 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="space-y-4 overflow-y-auto p-6">
                    <div>
                        <label for="promotion-name" class="mb-1 block text-sm font-bold text-gray-900">Promotion name <span class="text-red-500" aria-hidden="true">*</span></label>
                        <input id="promotion-name" type="text" x-model="form.name" placeholder="e.g. Apertura Welcome Deal" :class="errors.name ? '!border-red-400 focus:!border-red-400 focus:!ring-red-200' : ''" class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-brand focus:ring-brand">
                        <p x-show="errors.name" x-cloak id="promotion-name-error" x-text="errors.name" class="mt-1 text-xs font-semibold text-red-600"></p>
                    </div>
                    <div>
                        <label for="promotion-description" class="mb-1 block text-sm font-bold text-gray-900">Description</label>
                        <textarea id="promotion-description" rows="3" x-model="form.description" placeholder="Tell buyers what the offer is about." class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-brand focus:ring-brand"></textarea>
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="promotion-discount" class="mb-1 block text-sm font-bold text-gray-900">Discount (% off) <span class="text-red-500" aria-hidden="true">*</span></label>
                            <input id="promotion-discount" type="number" min="1" max="90" step="1" x-model="form.discount" placeholder="e.g. 20" :class="errors.discount ? '!border-red-400 focus:!border-red-400 focus:!ring-red-200' : ''" class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-brand focus:ring-brand">
                            <p x-show="errors.discount" x-cloak x-text="errors.discount" class="mt-1 text-xs font-semibold text-red-600"></p>
                        </div>
                        <div>
                            <label for="promotion-products" class="mb-1 block text-sm font-bold text-gray-900">Applicable products <span class="text-red-500" aria-hidden="true">*</span></label>
                            <x-ui.select id="promotion-products" x-model="form.products" x-bind:aria-invalid="!!errors.products" placeholder="Select a category">
                                <option value="">Select a category</option>
                                @foreach ($productScopes as $scope)
                                    <option value="{{ $scope }}">{{ $scope }}</option>
                                @endforeach
                            </x-ui.select>
                            <p x-show="errors.products" x-cloak x-text="errors.products" class="mt-1 text-xs font-semibold text-red-600"></p>
                        </div>
                    </div>
                    <div>
                        <span class="mb-1 block text-sm font-bold text-gray-900">Promotion duration <span class="text-red-500" aria-hidden="true">*</span></span>
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <label class="block text-xs font-semibold text-gray-600" for="promotion-start">Starts
                                <input id="promotion-start" type="date" x-model="form.starts_on" :class="errors.duration ? '!border-red-400 focus:!border-red-400 focus:!ring-red-200' : ''" class="mt-1 w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-brand focus:ring-brand">
                            </label>
                            <label class="block text-xs font-semibold text-gray-600" for="promotion-end">Ends
                                <input id="promotion-end" type="date" x-model="form.ends_on" :min="form.starts_on" :class="errors.duration ? '!border-red-400 focus:!border-red-400 focus:!ring-red-200' : ''" class="mt-1 w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-brand focus:ring-brand">
                            </label>
                        </div>
                        <p x-show="errors.duration" x-cloak x-text="errors.duration" class="mt-1 text-xs font-semibold text-red-600"></p>
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-gray-100 px-6 py-4 sm:flex-row sm:justify-end">
                    <x-ui.button variant="outline" class="w-full sm:w-auto" @click="requestClose()">Cancel</x-ui.button>
                    <button type="button" @click="save()" :disabled="saving" class="inline-flex w-full items-center justify-center rounded-md bg-brand px-4 py-2 text-sm font-medium text-white transition hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-brand focus:ring-offset-2 disabled:opacity-50 sm:w-auto" x-text="saving ? 'Saving...' : 'Save promotion'">Save promotion</button>
                </div>
            </x-ui.modal>
        </div>
    </div>
</x-seller-layout>


