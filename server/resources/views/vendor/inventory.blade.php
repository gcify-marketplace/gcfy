{{-- $inventory (active / sold-out products of this vendor) comes from Vendor\HubController@inventory (App\Support\VendorHub).
     Stock saves with PATCH /listings/{id}/stock; Bulk Update Stock imports a CSV (InventoryImportService). --}}
@php
    $initialDraft = [];
    foreach ($inventory as $item) {
        $initialDraft[$item['id']] = $item['stock'];
    }
@endphp

<x-layouts.vendor :title="'Inventory'">
    <div
        x-data="{
            stockFilter: 'all',
            inventory: @js($inventory),
            draft: @js($initialDraft),

            // Single source of truth for the stock-status thresholds.
            STOCK_RULE: [
                { upTo: 0, label: 'Out of Stock', tone: 'border-red-200 bg-red-100 text-red-700' },
                { upTo: 9, label: 'Low Stock', tone: 'border-amber-200 bg-amber-100 text-amber-700' },
                { upTo: Infinity, label: 'In Stock', tone: 'border-green-200 bg-green-100 text-green-700' },
            ],

            clampStock(value) {
                const n = Number(value);
                return Number.isFinite(n) ? Math.max(0, Math.trunc(n)) : 0;
            },
            statusOf(stock) {
                const n = this.clampStock(stock);
                return this.STOCK_RULE.find((band) => n <= band.upTo);
            },

            get filtered() {
                return this.inventory.filter((item) => {
                    if (this.stockFilter === 'all') return true;
                    const status = this.statusOf(item.stock).label;
                    if (this.stockFilter === 'in') return status === 'In Stock';
                    if (this.stockFilter === 'low') return status === 'Low Stock';
                    if (this.stockFilter === 'out') return status === 'Out of Stock';
                    return true;
                });
            },
            get totalValue() {
                const total = this.inventory.reduce((sum, item) => sum + this.clampStock(item.stock) * (Number(item.price) || 0), 0);
                return '₱' + total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            },
            get lowCount() {
                return this.inventory.filter((item) => this.statusOf(item.stock).label === 'Low Stock').length;
            },
            get outCount() {
                return this.inventory.filter((item) => this.statusOf(item.stock).label === 'Out of Stock').length;
            },

            initials(name) {
                return String(name).split(' ').map((word) => word[0]).filter(Boolean).slice(0, 2).join('').toUpperCase();
            },

            commit(id) {
                const item = this.inventory.find((row) => row.id === id);
                if (!item) return;

                const raw = this.draft[id];
                const next = Number(raw);
                const valid = raw !== '' && raw !== null && Number.isFinite(next) && next >= 0;

                if (!valid) {
                    this.draft[id] = item.stock;
                    this.$dispatch('toast', { message: 'Invalid quantity - restored the previous stock for ' + item.name + '.' });
                    return;
                }

                const normalized = Math.trunc(next);
                if (normalized === item.stock) {
                    this.draft[id] = item.stock;
                    return;
                }

                const previous = item.stock;
                item.stock = normalized;
                this.draft[id] = normalized;
                window.gcfyApi.send('PATCH', @js(url('/listings')) + '/' + id + '/stock', { stock: normalized })
                    .then(() => this.$dispatch('toast', { message: item.name + ' stock updated to ' + item.stock + ' units.' }))
                    .catch((error) => {
                        item.stock = previous;
                        this.draft[id] = previous;
                        this.$dispatch('toast', { message: error.message });
                    });
            },
            applyImport(updated) {
                (updated || []).forEach((row) => {
                    const item = this.inventory.find((i) => i.id === row.id);
                    if (item) { item.stock = row.stock; this.draft[row.id] = row.stock; }
                });
            }
        }"
        x-on:stock-imported.window="applyImport($event.detail.updated)"
        class="space-y-6"
    >
        <x-seller.page-header
            title="Inventory Management"
            subtitle="Track real-time stock levels and warehouse allocation."
        >
            <x-slot name="actions">
                <button
                    type="button"
                    @click="$dispatch('open-bulk-stock-modal')"
                    class="inline-flex items-center gap-2 rounded-xl bg-brand px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 16V4m0 0L8 8m4-4l4 4M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2"/></svg>
                    Bulk Update Stock
                </button>
            </x-slot>
        </x-seller.page-header>

        {{-- KPI tiles (computed live from the table) --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 sm:gap-6">
            <x-seller.stat-card label="Total Inventory Value" :value="null" bind="totalValue" />
            <x-seller.stat-card label="Low Stock Alert" :value="null" bind="lowCount" unit="items" tone="amber" />
            <x-seller.stat-card label="Out of Stock" :value="null" bind="outCount" unit="items" tone="danger" />
        </div>

        {{-- Stock levels card --}}
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-gray-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="min-w-0">
                    <h2 class="text-base font-bold text-gray-900">Stock Levels per Product</h2>
                    <p class="text-xs text-gray-500">Quick adjust updates the row, status and totals instantly.</p>
                </div>
                <div class="flex items-center gap-2">
                    <label for="stock-status-filter" class="whitespace-nowrap text-[11px] font-black uppercase tracking-wider text-gray-500">Filter by Stock Status</label>
                    <div class="w-full md:w-56">
                        <x-ui.select id="stock-status-filter" x-model="stockFilter" size="compact" placeholder="All" aria-label="Filter by stock status">
                            <option value="all">All</option>
                            <option value="in">In Stock</option>
                            <option value="low">Low Stock</option>
                            <option value="out">Out of Stock</option>
                        </x-ui.select>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[860px] text-left text-sm">
                    <thead class="border-b border-gray-100 bg-brand/5 text-gray-500">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-[11px] font-black uppercase tracking-wider">Product</th>
                            <th scope="col" class="px-6 py-4 text-[11px] font-black uppercase tracking-wider">SKU</th>
                            <th scope="col" class="px-6 py-4 text-[11px] font-black uppercase tracking-wider">Warehouse Location</th>
                            <th scope="col" class="px-6 py-4 text-[11px] font-black uppercase tracking-wider">Stock Level</th>
                            <th scope="col" class="px-6 py-4 text-[11px] font-black uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-4 text-right text-[11px] font-black uppercase tracking-wider">Quick Adjust</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <template x-for="item in filtered" :key="item.id">
                            <tr class="transition hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-brand/10 text-xs font-black text-brand" x-text="initials(item.name)"></span>
                                        <span class="min-w-0">
                                            <span class="block truncate font-bold text-gray-900" x-text="item.name"></span>
                                            <span class="block text-xs text-gray-500" x-text="item.category"></span>
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-mono text-xs text-gray-500" x-text="item.sku"></td>
                                <td class="px-6 py-4 text-gray-600" x-text="item.location"></td>
                                <td class="px-6 py-4 font-bold text-gray-900" x-text="item.stock + ' units'"></td>
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex rounded-full border px-2 py-0.5 text-[10px] font-bold"
                                        :class="statusOf(item.stock).tone"
                                        x-text="statusOf(item.stock).label"
                                    ></span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <input
                                        type="number"
                                        min="0"
                                        step="1"
                                        inputmode="numeric"
                                        x-model.number="draft[item.id]"
                                        @keydown.enter.prevent="commit(item.id)"
                                        @blur="commit(item.id)"
                                        :aria-label="'Quick adjust stock for ' + item.name"
                                        class="h-11 w-24 rounded-lg border border-gray-300 bg-white px-3 text-right text-sm font-semibold text-gray-900 outline-none transition focus:border-brand focus:ring-brand"
                                    >
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            <div x-show="filtered.length === 0" x-cloak class="p-5 text-center">
                <x-ui.empty-state title="No products match" message="Try a different stock status filter." icon="search" />
            </div>
        </div>

        {{-- Bulk update modal (saves to the server). --}}
        <div
            x-data="{
                isOpen: false,
                dragging: false,
                file: '',
                upload: null,
                errors: [],
                sending: false,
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
                },
                choose(event) {
                    const selected = event.target.files && event.target.files[0];
                    this.upload = selected || null;
                    this.file = selected ? selected.name : '';
                    this.errors = [];
                },
                drop(event) {
                    this.dragging = false;
                    const dropped = event.dataTransfer && event.dataTransfer.files && event.dataTransfer.files[0];
                    if (dropped) { this.upload = dropped; this.file = dropped.name; this.errors = []; }
                },
                apply() {
                    if (!this.upload) { this.errors = ['Choose a CSV file first.']; return; }
                    const data = new FormData();
                    data.append('file', this.upload);
                    this.sending = true;
                    window.gcfyApi.send('POST', @js(route('vendor.inventory.import')), data)
                        .then((res) => {
                            this.$dispatch('stock-imported', { updated: res.updated });
                            this.$dispatch('toast', { message: res.message });
                            this.upload = null;
                            this.file = '';
                            this.requestClose();
                        })
                        .catch((error) => { this.errors = (error.errors && error.errors.file) || [error.message]; })
                        .finally(() => { this.sending = false; });
                }
            }"
            x-on:open-bulk-stock-modal.window="open()"
            class="contents"
        >
            <x-ui.modal max-width="max-w-lg" :sheet="false" labelledby="bulk-stock-title">
                <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                    <h2 id="bulk-stock-title" class="text-lg font-bold text-gray-900">Bulk Update Stock</h2>
                    <button type="button" @click="requestClose()" aria-label="Close bulk update dialog" class="rounded-lg p-2 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="space-y-4 p-6">
                    <p class="text-sm text-gray-500">Upload a CSV file with <span class="font-semibold">sku</span> and <span class="font-semibold">stock</span> columns (SKU = the product code, e.g. GC-00101). If any row is wrong, nothing is changed.</p>

                    <label
                        class="flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed px-6 py-8 text-center transition"
                        :class="dragging ? 'border-brand bg-brand/5' : 'border-gray-300 bg-gray-50 hover:border-brand/60 hover:bg-brand/5'"
                        @dragover.prevent="dragging = true"
                        @dragleave.prevent="dragging = false"
                        @drop.prevent="drop($event)"
                    >
                        <input
                            type="file"
                            accept=".csv,text/csv"
                            class="sr-only"
                            @change="choose($event)"
                        >
                        <svg class="h-9 w-9 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 16V4m0 0L8 8m4-4l4 4M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2"/></svg>
                        <p class="mt-3 text-sm font-bold text-gray-900">Drag &amp; drop your file here</p>
                        <p class="mt-1 text-xs text-gray-500">or click to browse &mdash; CSV (Excel: Save As &gt; CSV)</p>
                        <p x-show="file" x-cloak class="mt-3 inline-flex items-center gap-1 rounded-full bg-brand/10 px-3 py-1 text-xs font-bold text-brand" x-text="file"></p>
                    </label>

                    <div class="flex items-center justify-between gap-3 rounded-xl border border-gray-200 bg-white px-4 py-3">
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-gray-900">Need a starting point?</p>
                            <p class="text-xs text-gray-500">Use the template so every column maps correctly.</p>
                        </div>
                        <a
                            href="{{ route('vendor.inventory.template') }}"
                            class="inline-flex shrink-0 items-center gap-2 rounded-lg border border-brand px-3 py-2 text-xs font-bold text-brand transition hover:bg-brand hover:text-white"
                        >
                            Download template
                        </a>
                    </div>

                    <ul x-show="errors.length" x-cloak class="space-y-1 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-semibold text-red-700" role="alert">
                        <template x-for="message in errors" :key="message"><li x-text="message"></li></template>
                    </ul>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-gray-100 px-6 py-4 sm:flex-row sm:justify-end">
                    <x-ui.button variant="outline" class="w-full sm:w-auto" @click="requestClose()">Cancel</x-ui.button>
                    <button type="button" @click="apply()" :disabled="sending" class="inline-flex w-full items-center justify-center rounded-md bg-brand px-4 py-2 text-sm font-medium text-white transition hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-brand focus:ring-offset-2 disabled:opacity-50 sm:w-auto" x-text="sending ? 'Updating...' : 'Apply'">Apply</button>
                </div>
            </x-ui.modal>
        </div>
    </div>
</x-layouts.vendor>
