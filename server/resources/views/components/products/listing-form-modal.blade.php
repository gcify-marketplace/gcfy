{{--
    Customize Products Modal (Create/Edit Listing)

    Props:
    - mode: 'create' | 'edit' (initial mode; the trigger can override via event detail)
    - listing: (optional array) current listing data for edit mode
    - canManageListing: (boolean) render guard; server must still authorize every action

    Contract:
    - Rendered only when $canManageListing is true.
    - Parent Alpine scopes dispatch window events:
        open-listing-modal  { mode: 'create' | 'edit' }
    - Self-contained Alpine state; no Livewire.
--}}
@props(['mode' => 'create', 'listing' => null, 'canManageListing' => false, 'listingsById' => []])

@php
    $startMode = $mode === 'edit' ? 'edit' : 'create';

    $initialImages = $listing['images'] ?? [];
    if (empty($initialImages) && ! empty($listing['image'])) {
        $initialImages = [$listing['image']];
    }

    $payload = [
        'id' => $listing['id'] ?? null,
        'name' => $listing['name'] ?? $listing['title'] ?? '',
        'description' => $listing['description'] ?? '',
        'price' => $listing['original_price'] ?? $listing['price'] ?? '',
        'stock' => $listing['stock'] ?? 1,
        'category' => $listing['category'] ?? $listing['tag'] ?? '',
        'location' => $listing['location'] ?? 'GC Main Campus',
        'condition' => $listing['condition'] ?? 'Brand New',
        'mainTag' => $listing['mainTag'] ?? $listing['tag'] ?? '',
        'images' => array_values(array_filter($initialImages)),
    ];

    $payloadId = 'listing-modal-payload-'.\Illuminate\Support\Str::random(8);
@endphp

@if ($canManageListing)
    <script type="application/json" id="{{ $payloadId }}">@json($payload)</script>

    <div
        x-data="{
            isOpen: false,
            mode: '{{ $startMode }}',
            initial: JSON.parse(document.getElementById('{{ $payloadId }}').textContent || '{}'),
            _payload: null,
            form: {},
            listingsById: @js($listingsById),
            images: [],
            activeImage: null,
            errors: {},
            imageError: null,
            demoNotice: false,
            isSubmitting: false,
            isDiscardOpen: false,
            _prev: null,
            _initialSnapshot: '',
            _initialImages: '',
            conditionOptions: ['Brand New', 'Like New', 'Used Once', 'Good', 'Fair'],
            init() {
                this._payload = this.initial;
            },
            mapQuery: '',
            createDefaults() {
                return {
                    name: '',
                    description: '',
                    price: '',
                    stock: 1,
                    category: '',
                    location: 'GC Main Campus',
                    locationCustom: '',
                    condition: 'Brand New',
                    mainTag: '',
                    additionalTags: [],
                    paymentMethods: [],
                    digitalPayment: false
                };
            },
            normalizeCondition(value) {
                const map = { 'New': 'Brand New', 'Like new': 'Like New', 'Used': 'Used Once', 'Heavily used': 'Fair' };
                const candidate = map[value] || value;
                return this.conditionOptions.indexOf(candidate) !== -1 ? candidate : 'Good';
            },
            editDefaults() {
                const base = this.createDefaults();
                const p = this.initial || {};
                base.name = p.name || '';
                base.description = p.description || '';
                const rawPrice = (p.original_price !== null && p.original_price !== undefined) ? p.original_price : p.price;
                base.price = (rawPrice === null || rawPrice === undefined) ? '' : String(rawPrice);
                const parsedStock = Number(p.stock);
                base.stock = Number.isFinite(parsedStock) && parsedStock >= 0 ? Math.floor(parsedStock) : 1;
                base.category = p.category || '';
                const presets = ['GC Main Campus', 'GC Annex Campus', 'Olongapo City'];
                if (p.location && presets.indexOf(p.location) === -1) {
                    base.location = 'custom';
                    base.locationCustom = p.location;
                } else {
                    base.location = p.location || 'GC Main Campus';
                    base.locationCustom = '';
                }
                base.condition = this.normalizeCondition(p.condition);
                base.mainTag = p.mainTag || '';
                return base;
            },
            editImages() {
                return (this.initial.images || []).map(function (url, i) {
                    return { id: 'seed-' + i, url: url, name: 'Listing photo ' + (i + 1), status: 'uploaded', error: null };
                });
            },
            presetQuery(name) {
                if (name === 'GC Main Campus') return 'Gordon College Main Campus, Olongapo City, Zambales';
                if (name === 'GC Annex Campus') return 'Gordon College Annex Campus, Olongapo City, Zambales';
                if (name === 'Olongapo City') return 'Olongapo City, Zambales';
                return 'Gordon College Olongapo City';
            },
            rawLocationQuery() {
                if (this.form.location === 'custom') {
                    const typed = String(this.form.locationCustom || '').trim();
                    return typed || 'Gordon College Olongapo City';
                }
                return this.presetQuery(this.form.location);
            },
            updateMap() {
                this.mapQuery = this.rawLocationQuery();
            },
            mapEmbedUrl() {
                return 'https://www.google.com/maps?q=' + encodeURIComponent(this.mapQuery || this.rawLocationQuery()) + '&output=embed';
            },
            notedLocation() {
                if (this.form.location === 'custom') {
                    const typed = String(this.form.locationCustom || '').trim();
                    return typed || 'No address entered yet';
                }
                return this.form.location || 'No location set yet';
            },
            snapshot() {
                return JSON.stringify(this.form);
            },
            imagesSnapshot() {
                return JSON.stringify(this.images.map(function (image) { return image.url; }));
            },
            isDirty() {
                return this.snapshot() !== this._initialSnapshot || this.imagesSnapshot() !== this._initialImages;
            },
            lockScroll() {
                const sw = window.innerWidth - document.documentElement.clientWidth;
                document.body.style.overflow = 'hidden';
                if (sw > 0) document.body.style.paddingRight = sw + 'px';
            },
            unlockScroll() {
                document.body.style.overflow = '';
                document.body.style.paddingRight = '';
            },
            open(detail) {
                detail = detail || {};
                if (detail.mode === 'edit' || detail.mode === 'create') this.mode = detail.mode;
                const listing = detail.id != null
                    ? (this.listingsById && this.listingsById[detail.id] ? { ...this.listingsById[detail.id], id: detail.id } : null)
                    : (detail.listing || null);
                const base = this._payload || this.initial;
                this.initial = listing ? Object.assign({}, base, listing) : base;
                this.errors = {};
                this.imageError = null;
                this.demoNotice = false;
                this.isSubmitting = false;
                this.isDiscardOpen = false;
                this.form = this.mode === 'edit' ? this.editDefaults() : this.createDefaults();
                this.images = this.mode === 'edit' ? this.editImages() : [];
                this.activeImage = this.images.length ? 0 : null;
                this._initialSnapshot = this.snapshot();
                this._initialImages = this.imagesSnapshot();
                this.mapQuery = this.rawLocationQuery();
                this._prev = document.activeElement;
                this.isOpen = true;
                this.lockScroll();
                this.$nextTick(() => this.focusPanel());
            },
            close() {
                this.isOpen = false;
                this.isDiscardOpen = false;
                this.unlockScroll();
                this.$nextTick(() => { if (this._prev && this._prev.focus) this._prev.focus(); });
            },
            requestClose() {
                if (this.isSubmitting) return;
                if (this.isDiscardOpen) { this.keepEditing(); return; }
                if (this.isDirty()) {
                    this.isDiscardOpen = true;
                    this.$nextTick(() => this.focusDiscard());
                    return;
                }
                this.close();
            },
            discard() {
                this.close();
            },
            keepEditing() {
                this.isDiscardOpen = false;
                this.$nextTick(() => this.focusPanel());
            },
            focusPanel() {
                const panel = this.$el.querySelector('[data-modal-panel]');
                if (panel) panel.focus();
            },
            focusDiscard() {
                const keep = this.$el.querySelector('[data-discard-keep]');
                if (keep) keep.focus();
            },
            trapFocus(e) {
                let scope = null;
                if (this.isDiscardOpen) scope = this.$el.querySelector('[data-discard-panel]');
                else if (this.isOpen) scope = this.$el.querySelector('[data-modal-panel]');
                if (!scope) return;
                const nodes = Array.from(scope.querySelectorAll('a[href],button:not([disabled]),input:not([disabled]):not([type=hidden]),select:not([disabled]),textarea:not([disabled]),[tabindex]:not([tabindex=-1])')).filter((n) => n.offsetParent !== null);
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
            openPicker() {
                if (this.$refs.fileInput) this.$refs.fileInput.click();
            },
            handleFiles(event) {
                const input = event.target;
                const files = Array.from(input.files || []);
                input.value = '';
                this.imageError = null;
                files.forEach((file) => {
                    if (!file.type || file.type.indexOf('image/') !== 0) {
                        this.imageError = 'Only image files are allowed.';
                        return;
                    }
                    if (file.size > 5 * 1024 * 1024) {
                        this.imageError = 'Each image must be 5MB or smaller.';
                        return;
                    }
                    const item = {
                        id: 'img-' + Date.now() + '-' + Math.round(Math.random() * 100000),
                        url: URL.createObjectURL(file),
                        name: file.name,
                        file: file,
                        status: 'uploading',
                        error: null
                    };
                    this.images.push(item);
                    const index = this.images.length - 1;
                    if (this.activeImage === null) this.activeImage = index;
                    setTimeout(() => {
                        const target = this.images.find((image) => image.id === item.id);
                        if (target) target.status = 'uploaded';
                    }, 350);
                });
            },
            removeImage(index) {
                const removed = this.images[index];
                if (!removed) return;
                if (removed.url && removed.url.indexOf('blob:') === 0) URL.revokeObjectURL(removed.url);
                this.images.splice(index, 1);
                if (this.activeImage !== null) {
                    if (this.activeImage >= this.images.length) this.activeImage = this.images.length ? this.images.length - 1 : null;
                    else if (this.activeImage > index) this.activeImage = this.activeImage - 1;
                }
            },
            addTag(event) {
                const value = (event.target.value || '').trim();
                if (!value) return;
                if (this.form.additionalTags.indexOf(value) === -1) this.form.additionalTags.push(value);
                event.target.value = '';
            },
            syncDigitalPayments() {
                if (!this.form.digitalPayment) {
                    this.form.paymentMethods = this.form.paymentMethods.filter((m) => m !== 'GCash' && m !== 'Maya');
                }
            },
            validate() {
                const errors = {};
                if (!String(this.form.name).trim()) errors.name = 'Product name is required.';
                if (!String(this.form.description).trim()) errors.description = 'Product description is required.';
                else if (this.form.description.length > 500) errors.description = 'Keep the description under 500 characters.';
                const priceNum = Number(this.form.price);
                if (this.form.price === '' || this.form.price === null || !Number.isFinite(priceNum) || priceNum <= 0) errors.price = 'Enter a price greater than zero.';
                const stockNum = Number(this.form.stock);
                if (!Number.isFinite(stockNum) || stockNum < 0) errors.stock = 'Enter a stock of zero or more.';
                if (!this.form.category) errors.category = 'Select a product category.';
                if (!this.form.location) errors.location = 'Select or enter a meet-up location.';
                if (this.form.location === 'custom' && !String(this.form.locationCustom).trim()) errors.locationCustom = 'Enter the address for your meet-up location.';
                if (!this.form.condition) errors.condition = 'Select a condition.';
                if (!String(this.form.mainTag).trim()) errors.mainTag = 'Add a main tag.';
                if (!this.images.some((image) => image.status === 'uploaded')) errors.images = 'Add at least one image.';
                this.errors = errors;
                return Object.keys(errors).length === 0;
            },
            submit() {
                this.demoNotice = false;
                if (!this.validate()) {
                    this.$nextTick(() => {
                        const first = this.$el.querySelector('[data-modal-panel] [aria-invalid=true]');
                        if (first) first.focus();
                    });
                    return;
                }
                this.isSubmitting = true;
                // Server: ListingController (checks ownership, validates again, stores the photos).
                const data = new FormData();
                ['name', 'description', 'price', 'stock', 'category', 'location', 'locationCustom', 'condition', 'mainTag']
                    .forEach((key) => data.append(key, this.form[key] ?? ''));
                this.images.forEach((image) => {
                    if (image.file) data.append('images[]', image.file);
                    else data.append('keep_images[]', image.url);
                });
                const isEdit = this.mode === 'edit' && this.initial.id;
                const url = isEdit ? @js(url('/listings')) + '/' + this.initial.id : @js(route('listings.store'));
                fetch(url, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': @js(csrf_token()) },
                    body: data,
                    credentials: 'same-origin',
                })
                    .then(async (response) => {
                        const body = await response.json().catch(() => ({}));
                        if (response.ok) {
                            const target = body.redirect || window.location.href;
                            if (target === window.location.href.split('#')[0]) window.location.reload();
                            else window.location.assign(target);
                            return;
                        }
                        this.isSubmitting = false;
                        if (response.status === 422 && body.errors) {
                            const errors = {};
                            Object.keys(body.errors).forEach((key) => {
                                errors[key.startsWith('images') ? 'images' : key] = body.errors[key][0];
                            });
                            this.errors = errors;
                            this.demoNotice = 'Please fix the highlighted fields.';
                        } else {
                            this.demoNotice = body.message || 'Something went wrong. Please try again.';
                        }
                    })
                    .catch(() => {
                        this.isSubmitting = false;
                        this.demoNotice = 'Could not reach the server. Check your connection and try again.';
                    });
            }
        }"
        x-on:open-listing-modal.window="open($event.detail || {})"
        class="contents"
    >
        <x-ui.modal max-width="max-w-5xl" labelledby="listing-modal-title" describedby="listing-modal-desc">
            {{-- Header --}}
            <div class="flex items-start justify-between gap-4 border-b border-gray-200 px-5 py-5 sm:px-8 sm:py-6">
                <div class="min-w-0">
                    <h2 id="listing-modal-title" class="text-xl font-black uppercase tracking-tight text-gray-900 sm:text-2xl" x-text="mode === 'edit' ? 'Edit Listing' : 'Create Listing'"></h2>
                    <p id="listing-modal-desc" class="mt-1 text-sm text-gray-500">You can edit, modify, or update the information for your listing.</p>
                </div>
                <button
                    type="button"
                    @click="requestClose()"
                    aria-label="Close listing form"
                    class="shrink-0 rounded-full p-2 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-brand focus:ring-offset-2"
                >
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Body --}}
            <div class="flex-1 overflow-y-auto px-5 py-6 sm:px-8">
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">

                    {{-- Left Column --}}
                    <div class="space-y-6 lg:col-span-5">
                        {{-- Images --}}
                        <x-ui.card class="p-5 sm:p-6">
                            <div class="mb-4">
                                <h3 class="font-bold text-gray-900">Upload Images</h3>
                                <p class="text-xs text-gray-500">Accepted: JPG, PNG, WEBP. Max 5MB each.</p>
                            </div>

                            <input x-ref="fileInput" type="file" accept="image/*" multiple class="hidden" @change="handleFiles($event)">

                            <div class="relative aspect-square overflow-hidden rounded-2xl border-2 border-dashed border-gray-300 bg-gray-100">
                                <template x-if="activeImage !== null && images[activeImage]">
                                    <img :src="images[activeImage].url" :alt="images[activeImage].name" class="h-full w-full object-cover">
                                </template>

                                <template x-if="activeImage === null || !images[activeImage]">
                                    <div class="absolute inset-0 flex flex-col items-center justify-center gap-2 text-center text-gray-400">
                                        <svg class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span class="text-sm">No image uploaded</span>
                                        <span class="text-xs">Add your first photo</span>
                                    </div>
                                </template>

                                <button
                                    type="button"
                                    @click="openPicker()"
                                    class="absolute bottom-3 right-3 inline-flex items-center gap-2 rounded-lg bg-white px-3 py-1.5 text-xs font-bold text-gray-700 shadow-sm transition hover:bg-gray-50"
                                >
                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L9 8m4-4v12"/></svg>
                                    Upload
                                </button>
                            </div>

                            <p x-show="errors.images" x-text="errors.images" class="mt-2 text-xs font-medium text-red-600" role="alert"></p>
                            <p x-show="imageError" x-text="imageError" class="mt-2 text-xs font-medium text-red-600" role="alert"></p>

                            <div class="mt-4 grid grid-cols-4 gap-3">
                                <template x-for="(image, index) in images" :key="image.id">
                                    <div class="group relative aspect-square overflow-hidden rounded-xl border border-gray-200 bg-gray-100">
                                        <button
                                            type="button"
                                            class="h-full w-full focus:outline-none"
                                            @click="activeImage = index"
                                            :class="activeImage === index ? 'ring-2 ring-brand ring-inset' : ''"
                                            :aria-label="'Select image ' + (index + 1)"
                                        >
                                            <img :src="image.url" :alt="image.name" class="h-full w-full object-cover" :class="image.status === 'uploading' ? 'opacity-50' : ''">
                                            <span x-show="index === 0" class="absolute left-1 top-1 rounded bg-brand px-1.5 py-0.5 text-[10px] font-bold text-white">Main</span>
                                            <span x-show="image.status === 'uploading'" class="absolute inset-0 flex items-center justify-center text-[10px] font-semibold text-gray-600">Uploading...</span>
                                        </button>
                                        <button
                                            type="button"
                                            @click.stop="removeImage(index)"
                                            :aria-label="'Remove image ' + (index + 1)"
                                            class="absolute right-1 top-1 flex h-6 w-6 items-center justify-center rounded-full bg-black/60 text-white transition hover:bg-black/80"
                                        >
                                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    </div>
                                </template>

                                <button
                                    type="button"
                                    @click="openPicker()"
                                    aria-label="Add image"
                                    class="flex aspect-square items-center justify-center rounded-xl border-2 border-dashed border-gray-300 text-2xl font-bold text-gray-400 transition hover:border-brand hover:text-brand"
                                >
                                    +
                                </button>
                            </div>

                            <p class="mt-3 text-center text-[10px] text-gray-400">The first image is used as the main thumbnail.</p>
                        </x-ui.card>

                        {{-- Category --}}
                        <x-ui.card class="p-5 sm:p-6">
                            <label for="listing-category" class="block text-sm font-bold text-gray-900">Product Category</label>
                            <p class="text-xs text-gray-500">Insert the proper category</p>
                            <x-ui.select id="listing-category" x-model="form.category" x-bind:aria-invalid="!!errors.category" placeholder="Select Category" class="mt-3">
                                <option value="">Select Category</option>
                                <option value="School Supplies">School Supplies</option>
                                <option value="School Uniform">School Uniform</option>
                                <option value="Tech Items">Tech Items</option>
                                <option value="School Books">School Books</option>
                                <option value="Digital Services">Digital Services</option>
                            </x-ui.select>
                            <p x-show="errors.category" id="listing-category-error" x-text="errors.category" class="mt-1 text-xs font-medium text-red-600" role="alert"></p>
                        </x-ui.card>

                        {{-- Meet-up Location --}}
                        <x-ui.card class="p-5 sm:p-6">
                            <label for="listing-location" class="block text-sm font-bold text-gray-900">Meet-up Location</label>
                            <p class="text-xs text-gray-500">Pick a campus spot, or type your own address — like setting a delivery location.</p>
                            <x-ui.select id="listing-location" x-model="form.location" @change="updateMap()" x-bind:aria-invalid="!!errors.location" placeholder="GC Main Campus" class="mt-3">
                                <option value="GC Main Campus">GC Main Campus</option>
                                <option value="GC Annex Campus">GC Annex Campus</option>
                                <option value="Olongapo City">Olongapo City</option>
                                <option value="custom">Other (custom address...)</option>
                            </x-ui.select>
                            <p x-show="errors.location" id="listing-location-error" x-text="errors.location" class="mt-1 text-xs font-medium text-red-600" role="alert"></p>

                            <div x-show="form.location === 'custom'" x-cloak class="mt-3">
                                <label for="listing-location-custom" class="mb-1 block text-sm font-bold text-gray-900">Custom Address</label>
                                <input
                                    id="listing-location-custom"
                                    type="text"
                                    x-model="form.locationCustom"
                                    @input.debounce.600ms="updateMap()"
                                    @keydown.enter.prevent="updateMap()"
                                    maxlength="160"
                                    placeholder="e.g. Gordon College Library, Olongapo City"
                                    :aria-invalid="!!errors.locationCustom"
                                    aria-describedby="listing-location-custom-error"
                                    class="w-full rounded-xl border border-gray-300 bg-transparent px-4 py-2 outline-none transition focus:border-brand focus:ring-brand"
                                >
                                <p x-show="errors.locationCustom" id="listing-location-custom-error" x-text="errors.locationCustom" class="mt-1 text-xs font-medium text-red-600" role="alert"></p>
                            </div>

                            {{-- TODO(backend): persist the chosen meet-up address with the listing. Live map is a Google Maps embed (no API key). --}}
                            <div class="mt-4 overflow-hidden rounded-xl border border-gray-200">
                                <iframe
                                    x-bind:src="mapEmbedUrl()"
                                    title="Meet-up location map"
                                    class="h-40 w-full border-0"
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"
                                    allowfullscreen
                                ></iframe>
                            </div>
                            <p class="mt-1 text-[10px] text-gray-400">Map updates when you change the location.</p>

                            {{-- Noted, like the delivery address saved at checkout --}}
                            <div class="mt-4 rounded-xl border border-brand/30 bg-brand/5 p-3">
                                <p class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-brand">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    Meet-up location (noted)
                                </p>
                                <p class="mt-1 text-sm font-semibold text-gray-900" x-text="notedLocation()"></p>
                                <p class="mt-1 text-[10px] text-gray-500">Buyers see this when they message you to coordinate the handoff.</p>
                            </div>
                        </x-ui.card>
                    </div>

                    {{-- Right Column --}}
                    <div class="lg:col-span-7">
                        <h3 class="mb-4 text-xl font-bold text-gray-900">General Information</h3>

                        <div class="space-y-5">
                            {{-- Name --}}
                            <div>
                                <label for="listing-name" class="mb-1 block text-sm font-bold text-gray-900">Product Name</label>
                                <input
                                    id="listing-name"
                                    type="text"
                                    x-model="form.name"
                                    maxlength="120"
                                    placeholder="Insert the product name"
                                    :aria-invalid="!!errors.name"
                                    aria-describedby="listing-name-error"
                                    class="w-full rounded-xl border border-gray-300 bg-transparent px-4 py-2 outline-none transition focus:border-brand focus:ring-brand"
                                >
                                <p x-show="errors.name" id="listing-name-error" x-text="errors.name" class="mt-1 text-xs font-medium text-red-600" role="alert"></p>
                            </div>

                            {{-- Description --}}
                            <div>
                                <label for="listing-description" class="mb-1 block text-sm font-bold text-gray-900">Product Description</label>
                                <textarea
                                    id="listing-description"
                                    x-model="form.description"
                                    maxlength="500"
                                    rows="4"
                                    placeholder="Product description"
                                    :aria-invalid="!!errors.description"
                                    aria-describedby="listing-description-error"
                                    class="min-h-[120px] w-full rounded-xl border border-gray-300 bg-transparent px-4 py-3 outline-none transition focus:border-brand focus:ring-brand"
                                ></textarea>
                                <div class="mt-1 flex justify-end">
                                    <span class="text-[10px] text-gray-400" x-text="(form.description || '').length + '/500'"></span>
                                </div>
                                <p x-show="errors.description" id="listing-description-error" x-text="errors.description" class="mt-1 text-xs font-medium text-red-600" role="alert"></p>
                            </div>

                            {{-- Price & Stock --}}
                            <div class="grid grid-cols-2 gap-5">
                                <div>
                                    <label for="listing-price" class="mb-1 block text-sm font-bold text-gray-900">Product Price (&#8369;)</label>
                                    <input
                                        id="listing-price"
                                        type="number"
                                        min="0"
                                        step="0.01"
                                        x-model="form.price"
                                        placeholder="Insert price"
                                        :aria-invalid="!!errors.price"
                                        aria-describedby="listing-price-error"
                                        class="w-full rounded-xl border border-gray-300 bg-transparent px-4 py-2 outline-none transition focus:border-brand focus:ring-brand"
                                    >
                                    <p x-show="errors.price" id="listing-price-error" x-text="errors.price" class="mt-1 text-xs font-medium text-red-600" role="alert"></p>
                                </div>
                                <div>
                                    <span class="mb-1 block text-sm font-bold text-gray-900">Stocks</span>
                                     <x-ui.quantity-stepper model="form.stock" :min="0" />
                                    <p x-show="errors.stock" id="listing-stock-error" x-text="errors.stock" class="mt-1 text-xs font-medium text-red-600" role="alert"></p>
                                    <p class="mt-1 text-[10px] text-gray-400">Available quantity (0 = sold out)</p>
                                </div>
                            </div>

                            {{-- Condition --}}
                            <div>
                                <label for="listing-condition" class="mb-1 block text-sm font-bold text-gray-900">Condition</label>
                                <x-ui.select id="listing-condition" x-model="form.condition" x-bind:aria-invalid="!!errors.condition" placeholder="Brand New">
                                    <option value="Brand New">Brand New</option>
                                    <option value="Like New">Like New</option>
                                    <option value="Used Once">Used Once</option>
                                    <option value="Good">Good</option>
                                    <option value="Fair">Fair</option>
                                </x-ui.select>
                                <p x-show="errors.condition" id="listing-condition-error" x-text="errors.condition" class="mt-1 text-xs font-medium text-red-600" role="alert"></p>
                            </div>

                            {{-- Tags --}}
                            <div class="space-y-4">
                                <div>
                                    <label for="listing-main-tag" class="mb-1 block text-sm font-bold text-gray-900">Main Tag</label>
                                    <input
                                        id="listing-main-tag"
                                        type="text"
                                        x-model="form.mainTag"
                                        maxlength="60"
                                        placeholder="Create a tag for your product"
                                        :aria-invalid="!!errors.mainTag"
                                        aria-describedby="listing-main-tag-error"
                                        class="w-full rounded-xl border border-gray-300 bg-transparent px-4 py-2 outline-none transition focus:border-brand focus:ring-brand"
                                    >
                                    <p x-show="errors.mainTag" id="listing-main-tag-error" x-text="errors.mainTag" class="mt-1 text-xs font-medium text-red-600" role="alert"></p>
                                </div>
                                <div>
                                    <span class="mb-1 block text-sm font-bold text-gray-900">Additional Tags</span>
                                    <div class="flex flex-wrap gap-2 rounded-xl border border-gray-300 bg-white p-2 transition focus-within:border-brand">
                                        <template x-for="(tag, index) in form.additionalTags" :key="tag + index">
                                            <span class="flex items-center gap-1 rounded-lg bg-gray-100 px-2 py-1 text-xs font-medium text-gray-700">
                                                <span x-text="tag"></span>
                                                <button
                                                    type="button"
                                                    @click="form.additionalTags.splice(index, 1)"
                                                    :aria-label="'Remove tag ' + tag"
                                                    class="text-gray-400 transition hover:text-red-500"
                                                >
                                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                </button>
                                            </span>
                                        </template>
                                        <input
                                            type="text"
                                            class="min-w-[120px] flex-1 bg-transparent px-2 py-1 text-sm outline-none"
                                            placeholder="Add tag and press Enter"
                                            @keydown.enter.prevent="addTag($event)"
                                        >
                                    </div>
                                </div>
                            </div>

                            {{-- Payment --}}
                            <div>
                                <span class="mb-1 block text-sm font-bold text-gray-900">Payment Method</span>
                                <p class="mb-3 text-xs text-gray-500">What type of method would you prefer?</p>
                                <div class="space-y-3">
                                    <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-gray-200 p-3 transition hover:bg-gray-50">
                                        <input type="checkbox" value="Cash on Meet-up" x-model="form.paymentMethods" class="rounded border-gray-300 text-brand focus:ring-brand">
                                        <span class="text-sm text-gray-700">Cash on Meet-up (Recommended)</span>
                                    </label>

                                    <div class="space-y-2">
                                        <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-gray-200 p-3 transition hover:bg-gray-50">
                                            <input type="checkbox" x-model="form.digitalPayment" @change="syncDigitalPayments()" class="rounded border-gray-300 text-brand focus:ring-brand">
                                            <span class="text-sm text-gray-700">Digital Payment Method</span>
                                        </label>

                                        <div x-show="form.digitalPayment" x-cloak class="ml-6 space-y-2 border-l-2 border-gray-100 pl-4">
                                            <label class="flex cursor-pointer items-center gap-2 text-sm text-gray-600 transition hover:text-brand">
                                                <input type="checkbox" value="GCash" x-model="form.paymentMethods" class="rounded border-gray-300 text-brand focus:ring-brand">
                                                <span>GCash</span>
                                            </label>
                                            <label class="flex cursor-pointer items-center gap-2 text-sm text-gray-600 transition hover:text-brand">
                                                <input type="checkbox" value="Maya" x-model="form.paymentMethods" class="rounded border-gray-300 text-brand focus:ring-brand">
                                                <span>Maya</span>
                                            </label>
                                            <label class="flex items-center gap-2 text-sm text-gray-400" title="Not yet supported">
                                                <input type="checkbox" disabled class="rounded border-gray-300">
                                                <span>Load</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                {{-- TODO(manual): confirm which payment methods are supported. --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="flex flex-col gap-3 border-t border-gray-200 bg-white px-5 py-4 sm:flex-row sm:items-center sm:justify-end sm:px-8 sm:py-6">
                <p x-show="demoNotice" x-cloak class="text-xs font-medium text-red-600 sm:mr-auto" role="alert" x-text="demoNotice"></p>
                <div class="flex w-full gap-3 sm:w-auto">
                    <x-ui.button variant="outline" class="w-full sm:w-auto" @click="requestClose()">Cancel</x-ui.button>
                    <x-ui.button class="w-full sm:w-auto" x-bind:disabled="isSubmitting" @click="submit()">
                        <span x-show="!isSubmitting" x-text="mode === 'edit' ? 'Confirm Update' : 'Publish Listing'"></span>
                        <span x-show="isSubmitting" x-cloak class="flex items-center gap-2">
                            <svg class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12h16"></path></svg>
                            Saving...
                        </span>
                    </x-ui.button>
                </div>
            </div>

            {{-- Discard confirmation overlay --}}
            <div
                x-show="isDiscardOpen"
                x-cloak
                class="absolute inset-0 z-10 flex items-center justify-center bg-black/40 p-4"
                role="alertdialog"
                aria-modal="true"
                aria-labelledby="discard-title"
                aria-describedby="discard-desc"
            >
                <div data-discard-panel tabindex="-1" class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-xl outline-none">
                    <h2 id="discard-title" class="text-lg font-bold text-gray-900">Discard changes?</h2>
                    <p id="discard-desc" class="mt-2 text-sm text-gray-600">Your edits will be lost if you close this form.</p>
                    <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                        <x-ui.button variant="outline" class="w-full sm:w-auto" data-discard-keep @click="keepEditing()">Keep editing</x-ui.button>
                        <button
                            type="button"
                            @click="discard()"
                            class="inline-flex w-full items-center justify-center rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-600 focus:ring-offset-2 sm:w-auto"
                        >
                            Discard
                        </button>
                    </div>
                </div>
            </div>
        </x-ui.modal>
    </div>
@endif



