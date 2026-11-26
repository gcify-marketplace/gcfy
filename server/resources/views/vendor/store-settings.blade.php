{{-- $storeSettings and $vendorTypes come from Vendor\HubController@storeSettings (App\Support\VendorHub::storeSettings):
     stores, vendor_profiles, store_contacts, store_images and payment_methods. "Save Changes" posts FormData
     (with the logo / banner files) to /vendor/store-settings; e-wallets save right away (/store/payment-methods). --}}
<x-layouts.vendor :title="'Store Settings'">
    <div
        x-data="{
            initial: @js($storeSettings),
            initialBanner: @js($storeSettings['banner']),
            initialLogo: @js($storeSettings['logo']),
            form: @js($storeSettings),
            bannerPreview: @js($storeSettings['banner']),
            logoPreview: @js($storeSettings['logo']),
            bannerError: '',
            logoError: '',
            bannerDrag: false,
            logoDrag: false,
            bannerFile: null,
            logoFile: null,
            saving: false,

            get logoInitial() {
                const name = String(this.form.name || '').trim();
                return name ? name.charAt(0).toUpperCase() : 'S';
            },
            fileError(file) {
                if (! file) return 'Please choose an image file.';
                if (! file.type || file.type.indexOf('image/') !== 0) return 'Only image files (PNG, JPG, or WebP) are allowed.';
                if (file.size > 2 * 1024 * 1024) return 'Image must be 2 MB or smaller.';
                return null;
            },
            releasePreview(url, keep) {
                if (url && url !== keep && String(url).indexOf('blob:') === 0) URL.revokeObjectURL(url);
            },
            processFile(file, target) {
                const error = this.fileError(file);

                if (target === 'banner') {
                    this.bannerError = error || '';
                    if (error) return;
                    this.releasePreview(this.bannerPreview, this.initialBanner);
                    this.bannerPreview = URL.createObjectURL(file);
                    this.bannerFile = file;
                } else {
                    this.logoError = error || '';
                    if (error) return;
                    this.releasePreview(this.logoPreview, this.initialLogo);
                    this.logoPreview = URL.createObjectURL(file);
                    this.logoFile = file;
                }
            },
            handleInput(event, target) {
                const file = event.target.files && event.target.files[0];
                event.target.value = '';
                this.processFile(file, target);
            },
            handleDrop(event, target) {
                const files = event.dataTransfer && event.dataTransfer.files;
                this.processFile(files && files[0], target);
            },
            save() {
                const data = new FormData();
                ['name', 'email', 'description', 'instagram', 'facebook', 'company', 'address', 'contactPerson', 'secondContact', 'companyType', 'campus']
                    .forEach((key) => data.append(key, this.form[key] == null ? '' : this.form[key]));
                if (this.bannerFile) data.append('banner', this.bannerFile);
                if (this.logoFile) data.append('logo', this.logoFile);

                this.saving = true;
                window.gcfyApi.send('POST', @js(route('vendor.store-settings.update')), data)
                    .then((res) => {
                        this.form = { ...res.storeSettings, ecash: this.form.ecash };
                        this.initial = JSON.parse(JSON.stringify(this.form));
                        this.initialBanner = this.bannerPreview;
                        this.initialLogo = this.logoPreview;
                        this.bannerFile = null;
                        this.logoFile = null;
                        this.$dispatch('toast', { message: res.message });
                    })
                    .catch((error) => this.$dispatch('toast', { message: error.message }))
                    .finally(() => { this.saving = false; });
            },
            discard() {
                this.releasePreview(this.bannerPreview, this.initialBanner);
                this.releasePreview(this.logoPreview, this.initialLogo);
                this.form = JSON.parse(JSON.stringify(this.initial));
                this.bannerPreview = this.initialBanner;
                this.logoPreview = this.initialLogo;
                this.bannerError = '';
                this.logoError = '';
                this.bannerFile = null;
                this.logoFile = null;
                this.$dispatch('toast', { message: 'Changes discarded.' });
            },
            setWallets(methods) {
                this.form.ecash = methods;
                this.initial.ecash = JSON.parse(JSON.stringify(methods));
            },
            removeWallet(id) {
                window.gcfyApi.send('DELETE', @js(url('/store/payment-methods')) + '/' + id)
                    .then((res) => { this.setWallets(res.methods); this.$dispatch('toast', { message: 'E-wallet disconnected.' }); })
                    .catch((error) => this.$dispatch('toast', { message: error.message }));
            }
        }"
        x-on:open-remove-wallet-confirmed.window="removeWallet($event.detail.id)"
        x-on:wallets-updated.window="setWallets($event.detail.methods)"
        class="space-y-6"
    >
        <x-seller.page-header
            title="Store Settings"
            subtitle="Customize store profile, branding, and social links."
        />

        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm" aria-labelledby="store-branding-heading">
            <div class="border-b border-gray-100 px-6 py-5">
                <x-seller.section-heading id="store-branding-heading" title="Store Branding" description="The visuals and identity buyers see on your storefront." />
            </div>

            <div class="space-y-6 p-6">
                <div>
                    <x-input-label for="store-banner" value="Banner Image" />
                    <input id="store-banner" x-ref="bannerInput" type="file" accept="image/*" class="sr-only" @change="handleInput($event, 'banner')">
                    <button
                        type="button"
                        @click="$refs.bannerInput.click()"
                        @dragover.prevent="bannerDrag = true"
                        @dragleave.prevent="bannerDrag = false"
                        @drop.prevent="bannerDrag = false; handleDrop($event, 'banner')"
                        class="relative mt-1 flex h-40 w-full items-center justify-center overflow-hidden rounded-xl border-2 border-dashed transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2"
                        :class="bannerDrag ? 'border-brand bg-brand/5' : 'border-gray-300 bg-gray-50 hover:border-brand/60 hover:bg-brand/5'"
                    >
                        <template x-if="bannerPreview">
                            <img :src="bannerPreview" alt="Banner preview" class="absolute inset-0 h-full w-full object-cover">
                        </template>
                        <template x-if="! bannerPreview">
                            <span class="flex flex-col items-center gap-1 px-4 text-center">
                                <svg class="h-7 w-7 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span class="text-sm font-semibold text-gray-700">Click to upload banner image</span>
                                <span class="text-xs text-gray-500">PNG, JPG or WebP up to 2 MB</span>
                            </span>
                        </template>
                        <template x-if="bannerPreview">
                            <span class="absolute bottom-2 right-2 rounded-lg bg-black/60 px-2 py-1 text-[11px] font-semibold text-white">Change banner</span>
                        </template>
                    </button>
                    <p x-show="bannerError" x-cloak x-text="bannerError" role="alert" class="mt-2 text-sm text-red-600"></p>
                </div>

                <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                    <div class="relative flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-gray-200 bg-brand/10">
                        <template x-if="logoPreview">
                            <img :src="logoPreview" alt="Store logo preview" class="absolute inset-0 h-full w-full object-cover">
                        </template>
                        <template x-if="! logoPreview">
                            <span class="text-2xl font-black text-brand" x-text="logoInitial" aria-hidden="true"></span>
                        </template>
                    </div>
                    <div>
                        <x-input-label for="store-logo" value="Store Logo" />
                        <input id="store-logo" x-ref="logoInput" type="file" accept="image/*" class="sr-only" @change="handleInput($event, 'logo')">
                        <button
                            type="button"
                            @click="$refs.logoInput.click()"
                            @dragover.prevent="logoDrag = true"
                            @dragleave.prevent="logoDrag = false"
                            @drop.prevent="logoDrag = false; handleDrop($event, 'logo')"
                            class="mt-1 inline-flex items-center gap-2 rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-brand focus:ring-offset-2"
                            :class="logoDrag ? 'border-brand text-brand' : ''"
                        >
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            Upload New Logo
                        </button>
                        <p class="mt-1 text-xs text-gray-500">Square image, PNG, JPG or WebP up to 2 MB.</p>
                        <p x-show="logoError" x-cloak x-text="logoError" role="alert" class="mt-2 text-sm text-red-600"></p>
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <x-input-label for="store-name" value="Store Name" />
                        <x-text-input id="store-name" type="text" class="mt-1 block w-full" x-model="form.name" autocomplete="organization" />
                    </div>
                    <div>
                        <x-input-label for="store-email" value="Contact Email" />
                        <x-text-input id="store-email" type="email" class="mt-1 block w-full" x-model="form.email" autocomplete="email" />
                    </div>
                </div>

                <div>
                    <x-input-label for="store-description" value="Store Description" />
                    <textarea
                        id="store-description"
                        rows="4"
                        maxlength="300"
                        x-model="form.description"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand focus:ring-brand"
                    ></textarea>
                    <div class="mt-1 flex items-center justify-between gap-3 text-xs text-gray-500">
                        <span>Tell buyers what makes your store special.</span>
                        <span class="font-semibold text-gray-600"><span x-text="form.description.length"></span>/300</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm" aria-labelledby="social-links-heading">
            <div class="border-b border-gray-100 px-6 py-5">
                <x-seller.section-heading id="social-links-heading" title="Social Links & Business Details" description="Link your social profiles so buyers can follow along." />
            </div>

            <div class="grid gap-5 p-6 sm:grid-cols-2">
                <div>
                    <x-input-label for="store-instagram" value="Instagram Profile" />
                    <x-text-input id="store-instagram" type="text" class="mt-1 block w-full" x-model="form.instagram" placeholder="@yourstore" />
                </div>
                <div>
                    <x-input-label for="store-facebook" value="Facebook Page" />
                    <x-text-input id="store-facebook" type="text" class="mt-1 block w-full" x-model="form.facebook" placeholder="facebook.com/yourstore" />
                </div>
            </div>
        </section>

        {{-- From page schema doc, confirm with team --}}
        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm" aria-labelledby="business-information-heading">
            <div class="border-b border-gray-100 px-6 py-5">
                <x-seller.section-heading id="business-information-heading" title="Business Information" description="Registration and meet-up details collected from the page schema." />
            </div>

            <div class="grid gap-5 p-6 sm:grid-cols-2">
                <div>
                    <x-input-label for="business-company" value="Company / Vendor Name" />
                    <x-text-input id="business-company" type="text" class="mt-1 block w-full" x-model="form.company" />
                </div>
                <div>
                    <x-input-label for="business-address" value="Business Address" />
                    <x-text-input id="business-address" type="text" class="mt-1 block w-full" x-model="form.address" autocomplete="street-address" />
                </div>
                <div>
                    <x-input-label for="business-contact" value="Contact Person" />
                    <x-text-input id="business-contact" type="text" class="mt-1 block w-full" x-model="form.contactPerson" autocomplete="name" />
                </div>
                <div>
                    <x-input-label for="business-second-contact" value="Second Contact" />
                    <x-text-input id="business-second-contact" type="text" class="mt-1 block w-full" x-model="form.secondContact" autocomplete="tel" />
                </div>
                <div>
                    <x-input-label for="business-type" value="Vendor Type" />
                    <div class="mt-1">
                        <x-ui.select id="business-type" x-model="form.companyType" placeholder="Select vendor type">
                            <option value="">Not set</option>
                            @foreach ($vendorTypes as $typeId => $typeName)
                                <option value="{{ $typeId }}">{{ $typeName }}</option>
                            @endforeach
                        </x-ui.select>
                    </div>
                </div>
                <div>
                    <x-input-label for="business-campus" value="Meet-up Campus" />
                    <div class="mt-1">
                        <x-ui.select id="business-campus" x-model="form.campus" placeholder="Select campus">
                            <option value="Main">Main</option>
                            <option value="Annex">Annex</option>
                        </x-ui.select>
                    </div>
                </div>
            </div>
        </section>

        {{-- From page schema doc, confirm with team --}}
        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm" aria-labelledby="connected-ewallet-heading">
            <div class="border-b border-gray-100 px-6 py-5">
                <x-seller.section-heading id="connected-ewallet-heading" title="Connected E-wallet" description="Manage the e-cash accounts connected to this store." />
            </div>

            <div class="space-y-4 p-6">
                <template x-for="wallet in form.ecash" :key="wallet.id">
                    <div class="flex flex-col gap-3 rounded-xl border border-gray-200 px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-brand/10 text-brand">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-900" x-text="wallet.name"></p>
                                <p class="text-xs text-gray-500" x-text="wallet.detail"></p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <x-ui.status-badge status="Connected" />
                            <button
                                type="button"
                                @click="$dispatch('open-remove-wallet', { id: wallet.id })"
                                class="text-sm font-bold text-red-600 transition hover:text-red-700"
                            >
                                Remove
                            </button>
                        </div>
                    </div>
                </template>

                <div x-show="form.ecash.length === 0" x-cloak class="rounded-xl border border-dashed border-gray-300 p-6 text-center">
                    <p class="text-sm font-semibold text-gray-900">No e-wallet connected yet.</p>
                    <p class="mt-1 text-sm text-gray-500">Connect one below to receive payouts.</p>
                </div>

                <button
                    type="button"
                    @click="$dispatch('open-connect-wallet')"
                    class="inline-flex items-center gap-2 rounded-full border border-gray-300 px-4 py-2 text-sm font-bold text-gray-700 transition hover:border-brand hover:text-brand"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Connect New E-wallet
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
                <span x-text="saving ? 'Saving...' : 'Save Changes'">Save Changes</span>
            </button>
        </div>

        <x-ui.confirm-dialog
            event="open-remove-wallet"
            title="Remove e-wallet?"
            message="Payouts will stop going to this account until you connect another e-wallet."
            confirm-label="Remove"
            :danger="true"
        />

        {{-- Connect a new e-wallet. --}}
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
                        .then((res) => {
                            this.$dispatch('wallets-updated', { methods: res.methods });
                            this.$dispatch('toast', { message: res.message });
                            this.requestClose();
                        })
                        .catch((error) => { this.error = error.message; })
                        .finally(() => { this.sending = false; });
                },
                trapFocus(e) {
                    if (! this.isOpen) return;
                    const scope = this.$root.querySelector('[data-modal-panel]');
                    if (! scope) return;
                    const nodes = Array.from(scope.querySelectorAll('a[href],button:not([disabled]),input:not([disabled]),select:not([disabled]),textarea:not([disabled]),[tabindex]:not([tabindex=\'-1\'])')).filter((node) => node.offsetParent !== null);
                    if (! nodes.length) return;
                    const first = nodes[0];
                    const last = nodes[nodes.length - 1];
                    if (e.shiftKey && (document.activeElement === first || document.activeElement === scope)) {
                        e.preventDefault();
                        last.focus();
                    } else if (! e.shiftKey && document.activeElement === last) {
                        e.preventDefault();
                        first.focus();
                    }
                }
            }"
            x-on:open-connect-wallet.window="open()"
            class="contents"
        >
            <x-ui.modal max-width="max-w-md" :sheet="false" labelledby="connect-wallet-title">
                <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                    <h2 id="connect-wallet-title" class="text-lg font-bold text-gray-900">Connect New E-wallet</h2>
                    <button type="button" @click="requestClose()" aria-label="Close connect form" class="rounded-lg p-2 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="space-y-4 p-6">
                    <div>
                        <x-input-label for="wallet-provider" value="E-wallet Provider" />
                        <div class="mt-1">
                            <x-ui.select id="wallet-provider" x-model="form.provider" placeholder="Select provider">
                                @foreach (\App\Services\PayoutService::PROVIDERS as $providerKey => $providerLabel)
                                    <option value="{{ $providerKey }}">{{ $providerLabel }}</option>
                                @endforeach
                            </x-ui.select>
                        </div>
                    </div>
                    <div>
                        <x-input-label for="wallet-name" value="Account Name" />
                        <x-text-input id="wallet-name" type="text" class="mt-1 block w-full" x-model="form.accountName" placeholder="Full name on the account" />
                    </div>
                    <div>
                        <x-input-label for="wallet-number" value="Account Number" />
                        <x-text-input id="wallet-number" type="text" inputmode="numeric" class="mt-1 block w-full" x-model="form.accountNumber" placeholder="09XX XXX XXXX" />
                        <p x-show="error" x-cloak x-text="error" class="mt-2 text-xs font-semibold text-red-600" role="alert"></p>
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-gray-100 px-6 py-4 sm:flex-row sm:justify-end">
                    <x-ui.button variant="outline" class="w-full sm:w-auto" @click="requestClose()">Cancel</x-ui.button>
                    <button
                        type="button"
                        @click="connect()"
                        :disabled="sending || ! form.accountName.trim() || ! form.accountNumber.trim()"
                        class="inline-flex w-full items-center justify-center rounded-md bg-brand px-4 py-2 text-sm font-medium text-white transition hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-brand focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto"
                    >
                        Connect
                    </button>
                </div>
            </x-ui.modal>
        </div>
    </div>
</x-layouts.vendor>
