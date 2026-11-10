{{-- DUMMY DATA: remove when controller passes $products. --}}
@php
    $products = [
        ['id' => 1, 'name' => 'Handcrafted Ceramic Mug', 'sku' => 'MUG-CER-001', 'type' => 'Physical', 'price' => 550.00, 'category' => 'Home & Decor', 'status' => 'Active', 'description' => 'A beautiful hand-thrown ceramic mug with a matte glaze.', 'image' => ''],
        ['id' => 2, 'name' => 'Organic Cotton T-Shirt', 'sku' => 'TSH-ORG-002', 'type' => 'Physical', 'price' => 850.00, 'category' => 'Clothing', 'status' => 'Active', 'description' => 'Eco-friendly, 100% organic cotton tee in a classic fit.', 'image' => ''],
        ['id' => 3, 'name' => 'Digital Knitting Pattern', 'sku' => 'DIG-PAT-009', 'type' => 'Digital', 'price' => 320.00, 'category' => 'Digital Services', 'status' => 'Archived', 'description' => 'A detailed PDF pattern for a cozy winter scarf.', 'image' => ''],
        ['id' => 4, 'name' => 'Vintage Leather Journal', 'sku' => 'JRN-LTH-012', 'type' => 'Physical', 'price' => 1200.00, 'category' => 'School Supplies', 'status' => 'Active', 'description' => 'Hand-stitched leather journal with recycled paper.', 'image' => ''],
        ['id' => 5, 'name' => 'Print-on-Demand Poster', 'sku' => 'POST-PRT-001', 'type' => 'Digital', 'price' => 150.00, 'category' => 'Digital Services', 'status' => 'Draft', 'description' => 'High-res digital poster for campus events.', 'image' => ''],
    ];
@endphp

<x-layouts.vendor :title="'My Products'">
    <x-seller.page-header
        title="My Products"
        subtitle="Manage your product catalog, listings, and pricing."
    >
        <x-slot name="actions">
            <button type="button" @click="openCreate()" class="inline-flex items-center gap-2 rounded-xl bg-brand px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                + Add New Product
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
                this.errors = {};
                this.$dispatch('open-product-modal');
            },

            openEdit(id) {
                const product = this.products.find((p) => p.id === id);
                if (!product) return;
                this.modalMode = 'edit';
                this.modalId = id;
                this.form = { ...product };
                this.errors = {};
                this.$dispatch('open-product-modal');
            },

            submit() {
                const e = {};
                if (!String(this.form.name).trim()) e.name = 'Give the product a name.';
                if (!String(this.form.sku).trim()) {
                    e.sku = 'SKU is required.';
                } else {
                    const duplicate = this.products.some((p) => p.sku.trim().toLowerCase() === String(this.form.sku).trim().toLowerCase() && p.id !== this.modalId);
                    if (duplicate) e.sku = 'This SKU is already used. SKUs must be unique.';
                }
                const price = Number(this.form.price);
                if (this.form.price === '' || !Number.isFinite(price) || price < 0) e.price = 'Enter a valid price (0 or more).';
                this.errors = e;
                if (Object.keys(e).length > 0) return;

                // TODO(backend): POST new products / PUT updates to the real endpoint; local-only for the scaffold.
                if (this.modalMode === 'edit') {
                    const index = this.products.findIndex((p) => p.id === this.modalId);
                    if (index > -1) this.products[index] = { ...this.products[index], ...this.form, price };
                    this.$dispatch('toast', { message: 'Product updated.' });
                } else {
                    const newId = Math.max(0, ...this.products.map((p) => p.id)) + 1;
                    this.products.push({ ...this.form, price, id: newId, status: 'Active' });
                    this.$dispatch('toast', { message: 'Product added.' });
                }
                this.$dispatch('close-product-modal');
            },

            archive(id) {
                const product = this.products.find((p) => p.id === id);
                if (!product) return;
                product.status = 'Archived';
                this.$dispatch('toast', { message: 'Product archived.' });
            }
        }"
        x-on:confirm-archive-product-confirmed.window="archive($event.detail && $event.detail.id)"
        class="space-y-6"
    >
        {{-- KPI tiles (live from the dummy list) --}}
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
                            <label for="product-sku" class="mb-1 block text-sm font-bold text-gray-900">SKU <span class="text-red-500" aria-hidden="true">*</span></label>
                            <input id="product-sku" type="text" x-model="form.sku" :class="errors.sku ? '!border-red-400 focus:!border-red-400 focus:!ring-red-200' : ''" placeholder="e.g. MUG-CER-001" class="w-full rounded-xl border border-gray-300 px-4 py-2.5 font-mono text-sm outline-none transition focus:border-brand focus:ring-brand">
                            <p x-show="errors.sku" x-cloak x-text="errors.sku" class="mt-1 text-xs font-semibold text-red-600"></p>
                        </div>
                        <div>
                            <label for="product-type" class="mb-1 block text-sm font-bold text-gray-900">Type</label>
                            <select id="product-type" x-model="form.type" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm outline-none transition focus:border-brand focus:ring-brand">
                                <option value="Physical">Physical</option>
                                <option value="Digital">Digital</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="product-price" class="mb-1 block text-sm font-bold text-gray-900">Price (₱) <span class="text-red-500" aria-hidden="true">*</span></label>
                            <input id="product-price" type="number" min="0" step="0.01" x-model="form.price" :class="errors.price ? '!border-red-400 focus:!border-red-400 focus:!ring-red-200' : ''" placeholder="0.00" class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm outline-none transition focus:border-brand focus:ring-brand">
                            <p x-show="errors.price" x-cloak x-text="errors.price" class="mt-1 text-xs font-semibold text-red-600"></p>
                        </div>
                        <div>
                            <label for="product-category" class="mb-1 block text-sm font-bold text-gray-900">Category</label>
                            <input id="product-category" type="text" x-model="form.category" placeholder="e.g. Home & Decor" class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm outline-none transition focus:border-brand focus:ring-brand">
                        </div>
                    </div>
                    <div>
                        <label for="product-description" class="mb-1 block text-sm font-bold text-gray-900">Description</label>
                        <textarea id="product-description" rows="3" x-model="form.description" placeholder="Tell buyers what this product is about." class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm outline-none transition focus:border-brand focus:ring-brand"></textarea>
                    </div>
                    <div>
                        <label for="product-image" class="mb-1 block text-sm font-bold text-gray-900">Image URL</label>
                        <input id="product-image" type="text" x-model="form.image" placeholder="https://..." class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm outline-none transition focus:border-brand focus:ring-brand">
                        <p class="mt-1 text-xs text-gray-500">UI-only for now.</p>
                        {{-- TODO(backend): real image upload + storage. --}}
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-gray-100 px-6 py-4 sm:flex-row sm:justify-end">
                    <x-ui.button variant="outline" class="w-full sm:w-auto" @click="requestClose()">Cancel</x-ui.button>
                    <button type="button" @click="submit()" class="inline-flex w-full items-center justify-center rounded-md bg-brand px-4 py-2 text-sm font-medium text-white transition hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-brand focus:ring-offset-2 sm:w-auto" x-text="modalMode === 'edit' ? 'Save changes' : 'Add product'"></button>
                </div>
            </x-ui.modal>
        </div>
    </div>
</x-layouts.vendor>
