<x-seller-layout>
    <x-slot name="title">Settings</x-slot>

    {{-- $settings, $zones, $methods, $providers come from Seller\HubController@settings.
         Seller name + meet-up spot save with "Save Settings" (PATCH /seller/settings);
         e-cash accounts save right away (/store/payment-methods, StoreMoneyController). --}}
    <div
        x-data="{
            initial: { sellerName: @js($settings['sellerName']), campus: @js((string) ($settings['zoneId'] ?? '')) },
            sellerName: @js($settings['sellerName']),
            campus: @js((string) ($settings['zoneId'] ?? '')),
            methods: @js($methods),
            saving: false,
            save() {
                this.saving = true;
                window.gcfyApi.send('PATCH', @js(route('seller.settings.update')), { store_name: this.sellerName, default_meetup_zone_id: this.campus ? Number(this.campus) : null })
                    .then((data) => {
                        this.initial = { sellerName: this.sellerName, campus: this.campus };
                        this.$dispatch('toast', { message: data.message });
                    })
                    .catch((error) => this.$dispatch('toast', { message: error.message }))
                    .finally(() => { this.saving = false; });
            },
            discard() {
                this.sellerName = this.initial.sellerName;
                this.campus = this.initial.campus;
                this.$dispatch('toast', { message: 'Changes discarded.' });
            },
            removeMethod(id) {
                window.gcfyApi.send('DELETE', @js(url('/store/payment-methods')) + '/' + id)
                    .then((data) => { this.methods = data.methods; this.$dispatch('toast', { message: data.message }); })
                    .catch((error) => this.$dispatch('toast', { message: error.message }));
            },
            makeDefault(id) {
                window.gcfyApi.send('PATCH', @js(url('/store/payment-methods')) + '/' + id + '/default')
                    .then((data) => { this.methods = data.methods; this.$dispatch('toast', { message: data.message }); })
                    .catch((error) => this.$dispatch('toast', { message: error.message }));
            }
        }"
        x-on:open-remove-payment-confirmed.window="removeMethod($event.detail.id)"
        x-on:payment-methods-updated.window="methods = $event.detail.methods"
        class="space-y-6"
    >
        <x-seller.page-header
            title="Store Settings"
            subtitle="Manage your seller profile, meetup locations, and payment methods."
        />

        {{-- Beginner note: x-model keeps the fields in sync, and Discard restores the values from `initial`. --}}
        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm" aria-labelledby="seller-information-heading">
            <div class="border-b border-gray-100 px-6 py-5">
                <x-seller.section-heading id="seller-information-heading" title="Seller Information" description="The store name and default meet-up spot buyers see on your listings." />
            </div>

            <div class="grid gap-5 p-6 sm:grid-cols-2">
                <div>
                    <label for="seller-name" class="mb-1.5 block text-sm font-bold text-gray-900">Seller Name</label>
                    <input
                        id="seller-name"
                        type="text"
                        x-model="sellerName"
                        class="w-full rounded-xl border border-gray-300 bg-transparent px-4 py-2.5 text-sm outline-none transition focus:border-brand focus:ring-brand"
                    >
                </div>
                <div>
                    <label for="meetup-campus" class="mb-1.5 block text-sm font-bold text-gray-900">Default Meet-up Spot</label>
                    <x-ui.select id="meetup-campus" x-model="campus" placeholder="Select a meet-up spot">
                        <option value="">No default spot</option>
                        @foreach ($zones as $zoneId => $zoneName)
                            <option value="{{ $zoneId }}">{{ $zoneName }}</option>
                        @endforeach
                    </x-ui.select>
                </div>
            </div>
        </section>

        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm" aria-labelledby="payment-methods-heading">
            <div class="border-b border-gray-100 px-6 py-5">
                <x-seller.section-heading id="payment-methods-heading" title="Payment Methods" description="Connect the e-cash accounts you want to receive payouts with. Your default GCash account is also shown to buyers who pay by GCash." />
            </div>

            <div class="space-y-4 p-6">
                <template x-for="method in methods" :key="method.id">
                    <div class="flex flex-col gap-3 rounded-xl border border-gray-200 px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-brand/10 text-brand">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-900" x-text="method.name"></p>
                                <p class="text-xs text-gray-500" x-text="method.accountName + ' · ' + method.detail"></p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span x-show="method.isDefault" class="rounded-full bg-brand/10 px-2.5 py-1 text-[11px] font-bold text-brand">Default</span>
                            <button x-show="!method.isDefault" type="button" @click="makeDefault(method.id)" class="text-sm font-bold text-brand transition hover:opacity-80">Make default</button>
                            <x-ui.status-badge status="Connected" />
                            <button
                                type="button"
                                @click="$dispatch('open-remove-payment', { id: method.id })"
                                class="text-sm font-bold text-red-600 transition hover:text-red-700"
                            >
                                Remove
                            </button>
                        </div>
                    </div>
                </template>

                <div x-show="methods.length === 0" x-cloak class="rounded-xl border border-dashed border-gray-300 p-6 text-center">
                    <p class="text-sm font-semibold text-gray-900">No e-cash account connected yet.</p>
                    <p class="mt-1 text-sm text-gray-500">Connect one below to receive your payouts.</p>
                </div>

                <button
                    type="button"
                    @click="$dispatch('open-connect-ecash')"
                    class="inline-flex items-center gap-2 rounded-full border border-gray-300 px-4 py-2 text-sm font-bold text-gray-700 transition hover:border-brand hover:text-brand"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Connect New E-Cash
                </button>
            </div>
        </section>

        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end">
            <button
                type="button"
                @click="discard()"
                class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-brand focus:ring-offset-2"
            >
                Discard Changes
            </button>
            <button
                type="button"
                @click="save()"
                :disabled="saving"
                class="inline-flex items-center justify-center rounded-md bg-brand px-4 py-2 text-sm font-medium text-white transition hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-brand focus:ring-offset-2 disabled:opacity-50"
            >
                <span x-text="saving ? 'Saving...' : 'Save Settings'">Save Settings</span>
            </button>
        </div>

        <x-ui.confirm-dialog
            event="open-remove-payment"
            title="Remove payment method?"
            message="Payouts will stop going to this account. Accounts that already received payout requests stay on record."
            confirm-label="Remove"
            :danger="true"
        />

        {{-- Connect a new e-cash account. --}}
        <div
            x-data="{
                isOpen: false,
                form: { provider: 'gcash', accountName: '', accountNumber: '' },
                error: '',
                sending: false,
                open() {
                    this.form = { provider: 'gcash', accountName: '', accountNumber: '' };
                    this.error = '';
                    this.isOpen = true;
                    document.body.style.overflow = 'hidden';
                    this.$nextTick(() => this.$root.querySelector('[data-modal-panel]')?.focus());
                },
                requestClose() {
                    this.isOpen = false;
                    document.body.style.overflow = '';
                },
                connect() {
                    this.sending = true;
                    this.error = '';
                    window.gcfyApi.send('POST', @js(route('store.payment-methods.store')), {
                        provider: this.form.provider,
                        account_name: this.form.accountName,
                        account_number: this.form.accountNumber,
                    })
                        .then((data) => {
                            this.$dispatch('payment-methods-updated', { methods: data.methods });
                            this.$dispatch('toast', { message: data.message });
                            this.requestClose();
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
            x-on:open-connect-ecash.window="open()"
            class="contents"
        >
            <x-ui.modal max-width="max-w-md" :sheet="false" labelledby="connect-ecash-title">
                <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                    <h2 id="connect-ecash-title" class="text-lg font-bold text-gray-900">Connect New E-Cash</h2>
                    <button type="button" @click="requestClose()" aria-label="Close connect form" class="rounded-lg p-2 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="space-y-4 p-6">
                    <div>
                        <label for="ecash-provider" class="mb-1.5 block text-sm font-bold text-gray-900">E-Cash Provider</label>
                        <x-ui.select id="ecash-provider" x-model="form.provider" placeholder="Select provider">
                            @foreach ($providers as $providerKey => $providerLabel)
                                <option value="{{ $providerKey }}">{{ $providerLabel }}</option>
                            @endforeach
                        </x-ui.select>
                    </div>
                    <div>
                        <label for="ecash-name" class="mb-1.5 block text-sm font-bold text-gray-900">Account Name</label>
                        <input id="ecash-name" type="text" x-model="form.accountName" placeholder="Full name on the account" class="w-full rounded-xl border border-gray-300 bg-transparent px-4 py-2.5 text-sm outline-none transition focus:border-brand focus:ring-brand">
                    </div>
                    <div>
                        <label for="ecash-number" class="mb-1.5 block text-sm font-bold text-gray-900">Account Number</label>
                        <input id="ecash-number" type="text" inputmode="numeric" x-model="form.accountNumber" placeholder="09XX XXX XXXX" class="w-full rounded-xl border border-gray-300 bg-transparent px-4 py-2.5 text-sm outline-none transition focus:border-brand focus:ring-brand">
                    </div>
                    <p x-show="error" x-cloak x-text="error" class="text-xs font-semibold text-red-600"></p>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-gray-100 px-6 py-4 sm:flex-row sm:justify-end">
                    <x-ui.button variant="outline" class="w-full sm:w-auto" @click="requestClose()">Cancel</x-ui.button>
                    <button
                        type="button"
                        @click="connect()"
                        :disabled="sending || !form.accountName.trim() || !form.accountNumber.trim()"
                        class="inline-flex w-full items-center justify-center rounded-md bg-brand px-4 py-2 text-sm font-medium text-white transition hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-brand focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto"
                    >
                        Connect
                    </button>
                </div>
            </x-ui.modal>
        </div>
    </div>
</x-seller-layout>
