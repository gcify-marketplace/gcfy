{{-- DUMMY DATA: remove when the controller passes $inventory. --}}
@php
    $inventory = [
        ['id' => 1, 'name' => 'Handcrafted Ceramic Mug', 'sku' => 'MUG-CER-001', 'category' => 'Home & Decor', 'location' => 'Aisle 3, Shelf B', 'stock' => 145, 'price' => 550.00],
        ['id' => 2, 'name' => 'Organic Cotton T-Shirt', 'sku' => 'TSH-ORG-002', 'category' => 'Clothing', 'location' => 'Aisle 1, Rack C', 'stock' => 8, 'price' => 850.00],
        ['id' => 3, 'name' => 'Digital Knitting Pattern', 'sku' => 'DIG-PAT-009', 'category' => 'Digital Services', 'location' => 'Digital Delivery', 'stock' => 0, 'price' => 320.00],
        ['id' => 4, 'name' => 'Vintage Leather Journal', 'sku' => 'JRN-LTH-012', 'category' => 'School Supplies', 'location' => 'Aisle 5, Shelf A', 'stock' => 32, 'price' => 1200.00],
        ['id' => 5, 'name' => 'Print-on-Demand Poster', 'sku' => 'POST-PRT-001', 'category' => 'Digital Services', 'location' => 'Digital Delivery', 'stock' => 6, 'price' => 150.00],
        ['id' => 6, 'name' => 'Hand-painted Tote Bag', 'sku' => 'TOT-HND-004', 'category' => 'Accessories', 'location' => 'Aisle 2, Bin D', 'stock' => 3, 'price' => 480.00],
        ['id' => 7, 'name' => 'Ceramic Planter Set', 'sku' => 'PLN-CER-007', 'category' => 'Home & Decor', 'location' => 'Aisle 4, Shelf C', 'stock' => 0, 'price' => 720.00],
        ['id' => 8, 'name' => 'Woven Macrame Wall Art', 'sku' => 'MAC-WVN-013', 'category' => 'Home & Decor', 'location' => 'Aisle 6, Shelf A', 'stock' => 21, 'price' => 950.00],
    ];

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

                item.stock = normalized;
                this.draft[id] = normalized;
                this.$dispatch('toast', { message: item.name + ' stock updated to ' + item.stock + ' units.' });
            }
        }"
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
                    <select
                        id="stock-status-filter"
                        x-model="stockFilter"
                        class="h-11 rounded-xl border border-gray-200 bg-white py-0 pl-4 pr-9 text-sm text-gray-700 outline-none focus:border-brand focus:ring-brand"
                    >
                        <option value="all">All</option>
                        <option value="in">In Stock</option>
                        <option value="low">Low Stock</option>
                        <option value="out">Out of Stock</option>
                    </select>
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

        {{-- Bulk update modal (UI only). --}}
        <div
            x-data="{
                isOpen: false,
                dragging: false,
                file: '',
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
                    this.file = selected ? selected.name : '';
                },
                drop(event) {
                    this.dragging = false;
                    const dropped = event.dataTransfer && event.dataTransfer.files && event.dataTransfer.files[0];
                    if (dropped) this.file = dropped.name;
                },
                apply() {
                    // TODO(backend): parse the uploaded CSV/XLSX and apply bulk stock updates.
                    this.$dispatch('toast', { message: 'Bulk stock update queued (UI only).' });
                    this.requestClose();
                }
            }"
            x-on:open-bulk-stock-modal.window="open()"
            x-on:close-bulk-stock-modal.window="requestClose()"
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
                    <p class="text-sm text-gray-500">Upload a CSV or XLSX file with SKU and new stock count columns. Updates are preview only for now.</p>

                    <label
                        class="flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed px-6 py-8 text-center transition"
                        :class="dragging ? 'border-brand bg-brand/5' : 'border-gray-300 bg-gray-50 hover:border-brand/60 hover:bg-brand/5'"
                        @dragover.prevent="dragging = true"
                        @dragleave.prevent="dragging = false"
                        @drop.prevent="drop($event)"
                    >
                        <input
                            type="file"
                            accept=".csv,.xlsx,text/csv,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
                            class="sr-only"
                            @change="choose($event)"
                        >
                        <svg class="h-9 w-9 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 16V4m0 0L8 8m4-4l4 4M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2"/></svg>
                        <p class="mt-3 text-sm font-bold text-gray-900">Drag &amp; drop your file here</p>
                        <p class="mt-1 text-xs text-gray-500">or click to browse &mdash; CSV or XLSX</p>
                        <p x-show="file" x-cloak class="mt-3 inline-flex items-center gap-1 rounded-full bg-brand/10 px-3 py-1 text-xs font-bold text-brand" x-text="file"></p>
                    </label>

                    <div class="flex items-center justify-between gap-3 rounded-xl border border-gray-200 bg-white px-4 py-3">
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-gray-900">Need a starting point?</p>
                            <p class="text-xs text-gray-500">Use the template so every column maps correctly.</p>
                        </div>
                        <button
                            type="button"
                            disabled
                            title="Coming soon"
                            class="inline-flex shrink-0 items-center gap-2 rounded-lg border border-gray-200 bg-gray-100 px-3 py-2 text-xs font-bold text-gray-400 cursor-not-allowed"
                        >
                            Download template
                            <span class="rounded-full bg-white px-2 py-0.5 text-[10px] font-black uppercase tracking-wider text-gray-400">Soon</span>
                        </button>
                    </div>

                    {{-- TODO(backend): parse the uploaded CSV/XLSX and apply bulk stock updates. --}}
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-gray-100 px-6 py-4 sm:flex-row sm:justify-end">
                    <x-ui.button variant="outline" class="w-full sm:w-auto" @click="requestClose()">Cancel</x-ui.button>
                    <button type="button" @click="apply()" class="inline-flex w-full items-center justify-center rounded-md bg-brand px-4 py-2 text-sm font-medium text-white transition hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-brand focus:ring-offset-2 sm:w-auto">Apply</button>
                </div>
            </x-ui.modal>
        </div>
    </div>
</x-layouts.vendor>
