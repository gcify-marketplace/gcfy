{{-- $products (this vendor's listings) and $categories come from Vendor\HubController@products (App\Support\VendorHub).
     "SKU" is the product code GC-00101 (products has no SKU column). Saving posts FormData to /vendor/products. --}}
<x-layouts.vendor :title="'My Products'">
    <x-seller.page-header
        title="My Products"
        subtitle="Manage your product catalog, listings, and pricing."
    >
        <x-slot name="actions">
            <button type="button" @click="$dispatch('vendor-product-create')" class="inline-flex items-center gap-2 rounded-xl bg-brand px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add New Product
            </button>
        </x-slot>
    </x-seller.page-header>

    <div
        x-data="{
            query: '',
            status: 'all',
            type: 'all',
            products: @js($products),
            modalMode: 'create',
            modalId: null,
            form: { name: '', sku: '', type: 'Physical', price: '', category: '', description: '', image: '' },
            imageFile: null,
            saving: false,
            errors: {},

            get totalCount() { return this.products.length; },
            get activeCount() { return this.products.filter((p) => p.status === 'Active').length; },
            get filtered() {
                const needle = this.query.trim().toLowerCase();
                return this.products.filter((p) => {
                    if (needle && !String(p.name).toLowerCase().includes(needle) && !String(p.sku).toLowerCase().includes(needle)) return false;
                    if (this.status !== 'all' && p.status !== this.status) return false;
                    if (this.type !== 'all' && p.type !== this.type) return false;
                    return true;
                });
            },

            initials(name) {
                return String(name).split(' ').map((w) => w[0]).filter(Boolean).slice(0, 2).join('').toUpperCase();
            },

            openCreate() {
                this.modalMode = 'create';
                this.modalId = null;
                this.form = { name: '', sku: '', type: 'Physical', price: '', category: '', description: '', image: '' };
                this.imageFile = null;
                this.errors = {};
                this.$dispatch('open-product-modal');
            },

            openEdit(id) {
                const product = this.products.find((p) => p.id === id);
                if (!product) return;
                this.modalMode = 'edit';
                this.modalId = id;
                this.form = { ...product, price: (product.price === null || product.price === undefined) ? '' : String(product.price) };
                this.imageFile = null;
                this.errors = {};
                this.$dispatch('open-product-modal');
            },

            submit() {
                const e = {};
                if (!String(this.form.name).trim()) e.name = 'Give the product a name.';
                const price = Number(this.form.price);
                if (this.form.price === '' || !Number.isFinite(price) || price <= 0) e.price = 'Enter a price greater than zero.';
                if (!this.form.category) e.category = 'Choose a category.';
                this.errors = e;
                if (Object.keys(e).length > 0) return;

                const data = new FormData();
                ['name', 'type', 'price', 'category', 'description'].forEach((key) => data.append(key, this.form[key] == null ? '' : this.form[key]));
                if (this.imageFile) data.append('image', this.imageFile);
                const url = this.modalMode === 'edit' ? @js(url('/vendor/products')) + '/' + this.modalId : @js(route('vendor.products.store'));

                this.saving = true;
                window.gcfyApi.send('POST', url, data)
                    .then((res) => {
                        const index = this.products.findIndex((p) => p.id === res.product.id);
                        if (index > -1) this.products.splice(index, 1, res.product);
                        else this.products.unshift(res.product);
                        this.$dispatch('toast', { message: res.message });
                        this.$dispatch('close-product-modal');
                    })
                    .catch((error) => {
                        const fe = error.errors || {};
                        this.errors = { name: fe.name && fe.name[0], price: fe.price && fe.price[0], category: fe.category && fe.category[0], image: fe.image && fe.image[0] };
                        if (!Object.values(this.errors).some(Boolean)) this.$dispatch('toast', { message: error.message });
                    })
                    .finally(() => { this.saving = false; });
            },

            archive(id) {
                const product = this.products.find((p) => p.id === id);
                if (!product) return;
                window.gcfyApi.send('PATCH', @js(url('/vendor/products')) + '/' + id + '/archive')
                    .then((res) => {
                        product.status = 'Archived';
                        this.$dispatch('toast', { message: res.message });
                    })
                    .catch((error) => this.$dispatch('toast', { message: error.message }));
            }
        }"
        x-on:confirm-archive-product-confirmed.window="archive($event.detail && $event.detail.id)"
        {{-- The header "+ Add New Product" button sits outside this component, so it sends an event. --}}
        x-on:vendor-product-create.window="openCreate()"
        class="space-y-6"
    >
        {{-- KPI tiles (live from the product list) --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-6">
            <x-seller.stat-card label="Total Products" :value="null" bind="totalCount" />
            <x-seller.stat-card label="Active Listing" :value="null" bind="activeCount" />
        </div>

        {{-- Toolbar --}}
        <x-seller.filter-bar>
            <x-seller.search-input model="query" placeholder="Search by name or SKU..." aria-label="Search products" />
            <x-seller.select model="status" aria-label="Filter by status">
                <option value="all">All Status</option>
                <option value="Active">Active</option>
                <option value="Archived">Archived</option>
                <option value="Draft">Draft</option>
            </x-seller.select>
            <x-seller.select model="type" aria-label="Filter by type">
                <option value="all">All Types</option>
                <option value="Physical">Physical</option>
                <option value="Digital">Digital</option>
            </x-seller.select>
        </x-seller.filter-bar>

        {{-- Listings table --}}
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] text-left text-sm">
                    <thead class="border-b border-gray-100 bg-brand/5 text-gray-500">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-[11px] font-black uppercase tracking-wider">Product</th>
                            <th scope="col" class="px-6 py-4 text-[11px] font-black uppercase tracking-wider">SKU</th>
                            <th scope="col" class="px-6 py-4 text-[11px] font-black uppercase tracking-wider">Type</th>
                            <th scope="col" class="px-6 py-4 text-[11px] font-black uppercase tracking-wider">Price</th>
                            <th scope="col" class="px-6 py-4 text-[11px] font-black uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-4 text-right text-[11px] font-black uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <template x-for="product in filtered" :key="product.id">
                            <tr class="transition hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-brand/10 text-xs font-black text-brand" x-text="initials(product.name)"></span>
                                        <span class="min-w-0">
                                            <span class="block truncate font-bold text-gray-900" x-text="product.name"></span>
                                            <span class="block text-xs text-gray-500" x-text="product.category"></span>
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-mono text-xs text-gray-500" x-text="product.sku"></td>
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex rounded-md px-2 py-1 text-[10px] font-bold uppercase tracking-wider"
                                        :class="product.type === 'Physical' ? 'bg-gray-100 text-gray-600' : 'bg-purple-50 text-purple-600'"
                                        x-text="product.type"
                                    ></span>
                                </td>
                                <td class="px-6 py-4 font-bold text-gray-900" x-text="'₱' + Number(product.price).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })"></td>
                                <td class="px-6 py-4">
                                    <template x-if="product.status === 'Active'"><x-ui.status-badge status="Active" /></template>
                                    <template x-if="product.status === 'Archived'"><x-ui.status-badge status="Archived" /></template>
                                    <template x-if="product.status === 'Draft'"><x-ui.status-badge status="Draft" /></template>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-1">
                                        <button type="button" @click="openEdit(product.id)" aria-label="Edit product" title="Edit Product" class="rounded-lg p-2 text-gray-400 transition hover:bg-brand/5 hover:text-brand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                        </button>
                                        <button
                                            type="button"
                                            x-show="product.status !== 'Archived'"
                                            @click="$dispatch('confirm-archive-product', { id: product.id })"
                                            aria-label="Archive product"
                                            title="Archive Product"
                                            class="rounded-lg p-2 text-gray-400 transition hover:bg-red-50 hover:text-red-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand"
                                        >
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M10 4h4m-6 4v10a2 2 0 002 2h4a2 2 0 002-2V8M10 8v10m4-10v10"/></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            <div x-show="filtered.length === 0" x-cloak class="p-5 text-center">
                <x-ui.empty-state title="No products found" message="Try a different search or clear the filters." icon="search" />
                <button type="button" @click="query = ''; status = 'all'; type = 'all'" class="mt-4 inline-flex items-center justify-center rounded-xl border border-brand px-4 py-2 text-xs font-bold text-brand transition hover:bg-brand hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">Clear filters</button>
            </div>
        </div>

        <x-ui.confirm-dialog
            event="confirm-archive-product"
            title="Archive this product?"
            message="It will be hidden from buyers but kept in your catalog. This action is not persisted yet."
            confirm-label="Archive"
            :danger="true"
        />

        {{-- Add / edit product modal. --}}
        <div
            x-data="{
                isOpen: false,
                open() {
                    this.isOpen = true;
                    document.body.style.overflow = 'hidden';
                    this.$nextTick(() => this.$root.querySelector('[data-modal-panel]')?.focus());
                },
                requestClose() {
                    this.isOpen = false;
                    document.body.style.overflow = '';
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
            x-on:open-product-modal.window="open()"
            x-on:close-product-modal.window="requestClose()"
            class="contents"
        >
            <x-ui.modal max-width="max-w-2xl" :sheet="false" labelledby="product-modal-title">
                <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                    <h2 id="product-modal-title" class="text-lg font-bold text-gray-900" x-text="modalMode === 'edit' ? 'Edit Product' : 'Add New Product'"></h2>
                    <button type="button" @click="requestClose()" aria-label="Close product form" class="rounded-lg p-2 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="space-y-4 p-6">
                    <div>
                        <label for="product-name" class="mb-1 block text-sm font-bold text-gray-900">Product name <span class="text-red-500" aria-hidden="true">*</span></label>
                        <input id="product-name" type="text" x-model="form.name" :class="errors.name ? '!border-red-400 focus:!border-red-400 focus:!ring-red-200' : ''" placeholder="e.g. Handcrafted Ceramic Mug" class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm outline-none transition focus:border-brand focus:ring-brand">
                        <p x-show="errors.name" x-cloak x-text="errors.name" class="mt-1 text-xs font-semibold text-red-600"></p>
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="product-sku" class="mb-1 block text-sm font-bold text-gray-900">SKU</label>
                            <input id="product-sku" type="text" x-model="form.sku" readonly placeholder="Assigned when you save" class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 font-mono text-sm text-gray-500 outline-none">
                            <p class="mt-1 text-xs text-gray-500">Product code used in the stock CSV.</p>
                        </div>
                        <div>
                            <label for="product-type" class="mb-1 block text-sm font-bold text-gray-900">Type</label>
                            <x-ui.select id="product-type" x-model="form.type" placeholder="Physical">
                                <option value="Physical">Physical</option>
                                <option value="Digital">Digital</option>
                            </x-ui.select>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="product-price" class="mb-1 block text-sm font-bold text-gray-900">Price (₱) <span class="text-red-500" aria-hidden="true">*</span></label>
                            <input id="product-price" type="number" min="0" step="0.01" x-model="form.price" :class="errors.price ? '!border-red-400 focus:!border-red-400 focus:!ring-red-200' : ''" placeholder="0.00" class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm outline-none transition focus:border-brand focus:ring-brand">
                            <p x-show="errors.price" x-cloak x-text="errors.price" class="mt-1 text-xs font-semibold text-red-600"></p>
                        </div>
                        <div>
                            <label for="product-category" class="mb-1 block text-sm font-bold text-gray-900">Category <span class="text-red-500" aria-hidden="true">*</span></label>
                            <x-ui.select id="product-category" x-model="form.category" placeholder="Select a category">
                                <option value="">Select a category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category }}">{{ $category }}</option>
                                @endforeach
                            </x-ui.select>
                            <p x-show="errors.category" x-cloak x-text="errors.category" class="mt-1 text-xs font-semibold text-red-600"></p>
                        </div>
                    </div>
                    <div>
                        <label for="product-description" class="mb-1 block text-sm font-bold text-gray-900">Description</label>
                        <textarea id="product-description" rows="3" x-model="form.description" placeholder="Tell buyers what this product is about." class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm outline-none transition focus:border-brand focus:ring-brand"></textarea>
                    </div>
                    <div>
                        <label for="product-image" class="mb-1 block text-sm font-bold text-gray-900">Product photo</label>
                        <input id="product-image" type="file" accept="image/png,image/jpeg,image/webp" @change="imageFile = $event.target.files[0] || null" class="block w-full text-sm text-gray-600 file:mr-3 file:rounded-lg file:border-0 file:bg-brand/10 file:px-3 file:py-2 file:text-sm file:font-bold file:text-brand">
                        <p class="mt-1 text-xs text-gray-500" x-text="form.image && !imageFile ? 'Leave empty to keep the current photo.' : 'JPG, PNG or WebP, up to 5 MB.'"></p>
                        <p x-show="errors.image" x-cloak x-text="errors.image" class="mt-1 text-xs font-semibold text-red-600"></p>
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-gray-100 px-6 py-4 sm:flex-row sm:justify-end">
                    <x-ui.button variant="outline" class="w-full sm:w-auto" @click="requestClose()">Cancel</x-ui.button>
                    <button type="button" @click="submit()" :disabled="saving" class="inline-flex w-full items-center justify-center rounded-md bg-brand px-4 py-2 text-sm font-medium text-white transition hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-brand focus:ring-offset-2 disabled:opacity-50 sm:w-auto" x-text="saving ? 'Saving...' : (modalMode === 'edit' ? 'Save changes' : 'Add product')"></button>
                </div>
            </x-ui.modal>
        </div>
    </div>
</x-layouts.vendor>
