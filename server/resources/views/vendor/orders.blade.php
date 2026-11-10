{{-- DUMMY DATA: remove when the controller passes $orders. --}}
@php
    $orders = [
        [
            'id' => 'ORD-9482',
            'customer' => 'Sarah Jenkins',
            'date' => '2026-10-24',
            'dateLabel' => 'Oct 24, 2026',
            'amount' => 74.98,
            'status' => 'Processing',
            'fulfillment' => 'Unfulfilled',
            'delivery' => [
                'type' => 'Delivery',
                'label' => 'Campus delivery',
                'address' => 'Gordon College, Main Gate, Olongapo City',
                'eta' => 'Est. arrival Oct 26, 2026',
            ],
            'items' => [
                ['name' => 'Handcrafted Ceramic Mug', 'qty' => 2, 'price' => 24.99],
                ['name' => 'Organic Cotton T-Shirt', 'qty' => 1, 'price' => 25.00],
            ],
        ],
        [
            'id' => 'ORD-9481',
            'customer' => 'Michael Scott',
            'date' => '2026-10-23',
            'dateLabel' => 'Oct 23, 2026',
            'amount' => 32.00,
            'status' => 'Completed',
            'fulfillment' => 'Shipped',
            'delivery' => [
                'type' => 'Delivery',
                'label' => 'Courier delivery',
                'address' => '12 Rizal Street, Olongapo City',
                'eta' => 'Delivered Oct 23, 2026',
            ],
            'items' => [
                ['name' => 'Digital Knitting Pattern', 'qty' => 1, 'price' => 32.00],
            ],
        ],
        [
            'id' => 'ORD-9483',
            'customer' => 'Juan Dela Cruz',
            'date' => '2026-10-22',
            'dateLabel' => 'Oct 22, 2026',
            'amount' => 120.00,
            'status' => 'Pending',
            'fulfillment' => 'Unfulfilled',
            'delivery' => [
                'type' => 'Pickup',
                'label' => 'Campus meet-up',
                'address' => 'Gordon College Library steps, Olongapo City',
                'eta' => 'Meet-up Oct 25, 2026, 3:00 PM',
            ],
            'items' => [
                ['name' => 'Vintage Leather Journal', 'qty' => 1, 'price' => 120.00],
            ],
        ],
        [
            'id' => 'ORD-9484',
            'customer' => 'Ana Lopez',
            'date' => '2026-10-21',
            'dateLabel' => 'Oct 21, 2026',
            'amount' => 45.50,
            'status' => 'Processing',
            'fulfillment' => 'Ready for pickup',
            'delivery' => [
                'type' => 'Pickup',
                'label' => 'Campus meet-up',
                'address' => 'Gordon College Cafeteria, Olongapo City',
                'eta' => 'Ready since Oct 22, 2026',
            ],
            'items' => [
                ['name' => 'Print-on-Demand Poster', 'qty' => 2, 'price' => 15.00],
                ['name' => 'Hand-painted Tote Bag', 'qty' => 1, 'price' => 15.50],
            ],
        ],
        [
            'id' => 'ORD-9485',
            'customer' => 'Carlos Villanueva',
            'date' => '2026-10-20',
            'dateLabel' => 'Oct 20, 2026',
            'amount' => 18.00,
            'status' => 'Cancelled',
            'fulfillment' => 'Unfulfilled',
            'delivery' => [
                'type' => 'Delivery',
                'label' => 'Campus delivery',
                'address' => 'Gordon College, Dormitory B, Olongapo City',
                'eta' => 'Cancelled by buyer',
            ],
            'items' => [
                ['name' => 'Sticker Pack', 'qty' => 3, 'price' => 6.00],
            ],
        ],
    ];

    $allowedStatuses = ['all', 'pending', 'processing', 'completed', 'cancelled'];
    $initialStatus = strtolower((string) request()->query('status', 'all'));
    if (! in_array($initialStatus, $allowedStatuses, true)) {
        $initialStatus = 'all';
    }

    $allowedFulfillments = ['all', 'unfulfilled', 'shipped', 'ready for pickup'];
    $initialFulfillment = strtolower((string) request()->query('fulfillment', 'all'));
    if (! in_array($initialFulfillment, $allowedFulfillments, true)) {
        $initialFulfillment = 'all';
    }
@endphp

<x-layouts.vendor :title="'Orders'">
    <div
        x-data="{
            query: '',
            status: @js($initialStatus),
            fulfillment: @js($initialFulfillment),
            date: '',
            orders: @js($orders),
            pendingCount: 5,
            selectedId: null,
            isOpen: false,
            _prev: null,

            matches(order) {
                const needle = this.query.trim().toLowerCase();
                if (needle && !String(order.id).toLowerCase().includes(needle) && !String(order.customer).toLowerCase().includes(needle)) return false;
                if (this.status !== 'all' && String(order.status).toLowerCase() !== this.status) return false;
                if (this.fulfillment !== 'all' && String(order.fulfillment).toLowerCase() !== this.fulfillment) return false;
                if (this.date && order.date !== this.date) return false;
                return true;
            },
            get filtered() {
                return this.orders.filter((order) => this.matches(order));
            },
            get selected() {
                return this.orders.find((order) => order.id === this.selectedId) || null;
            },

            money(value) {
                return '₱' + Number(value || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            },
            statusTone(status) {
                const tones = {
                    Pending: 'border-yellow-200 bg-yellow-100 text-yellow-700',
                    Processing: 'border-blue-200 bg-blue-100 text-blue-700',
                    Completed: 'border-green-200 bg-green-100 text-green-700',
                    Cancelled: 'border-red-200 bg-red-100 text-red-700',
                };
                return tones[status] || 'border-gray-200 bg-gray-100 text-gray-700';
            },
            fulfillmentTone(state) {
                const tones = {
                    Unfulfilled: 'border-red-200 bg-red-100 text-red-700',
                    Shipped: 'border-green-200 bg-green-100 text-green-700',
                    'Ready for pickup': 'border-blue-200 bg-blue-100 text-blue-700',
                };
                return tones[state] || 'border-gray-200 bg-gray-100 text-gray-700';
            },
            timelineFor(order) {
                if (!order) return [];
                if (order.status === 'Cancelled') {
                    return [
                        { label: 'Order placed', done: true, tone: 'brand' },
                        { label: 'Cancelled', done: true, tone: 'danger' },
                    ];
                }
                const shipLabel = order.delivery.type === 'Pickup' ? 'Ready for pickup' : 'Shipped';
                return [
                    { label: 'Order placed', done: true, tone: 'brand' },
                    { label: 'Processing', done: ['Processing', 'Completed'].includes(order.status), tone: 'brand' },
                    { label: shipLabel, done: ['Shipped', 'Ready for pickup'].includes(order.fulfillment) || order.status === 'Completed', tone: 'brand' },
                    { label: 'Completed', done: order.status === 'Completed', tone: 'brand' },
                ];
            },

            setStatus(order, next) {
                if (!order || order.status === next) return;
                if (order.status === 'Pending') this.pendingCount = Math.max(0, this.pendingCount - 1);
                order.status = next;
            },
            markProcessing() {
                const order = this.selected;
                if (!order) return;
                this.setStatus(order, 'Processing');
                this.$dispatch('toast', { message: order.id + ' marked as Processing.' });
            },
            markShipped() {
                const order = this.selected;
                if (!order) return;
                if (order.status !== 'Completed') this.setStatus(order, 'Processing');
                order.fulfillment = order.delivery.type === 'Pickup' ? 'Ready for pickup' : 'Shipped';
                this.$dispatch('toast', { message: order.id + ' marked as ' + order.fulfillment + '.' });
            },
            markCompleted() {
                const order = this.selected;
                if (!order) return;
                this.setStatus(order, 'Completed');
                order.fulfillment = order.delivery.type === 'Pickup' ? 'Ready for pickup' : 'Shipped';
                this.$dispatch('toast', { message: order.id + ' marked as Completed.' });
            },

            clearFilters() {
                this.query = '';
                this.status = 'all';
                this.fulfillment = 'all';
                this.date = '';
            },

            openDetails(id) {
                this.selectedId = id;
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
                const nodes = Array.from(scope.querySelectorAll('a[href],button:not([disabled]),input:not([disabled]),select:not([disabled]),textarea:not([disabled]),[tabindex]:not([tabindex=\'-1\'])')).filter((node) => node.offsetParent !== null);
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
        class="space-y-6"
    >
        <x-seller.page-header
            title="Customer Orders"
            subtitle="View incoming purchases and fulfillment status."
        />

        {{-- KPI tiles --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 sm:gap-6">
            <x-seller.stat-card label="Total Orders" value="1,248" unit="Orders" />
            <x-seller.stat-card label="Pending Orders" :value="null" bind="pendingCount" unit="Orders" tone="amber" />
            <x-seller.stat-card label="Total Order Revenue" value="₱42,300.00" tone="green" />
        </div>

        <x-seller.filter-bar>
            <x-seller.search-input model="query" placeholder="Search by Order ID or customer..." aria-label="Search orders" />
            <x-seller.select model="status" aria-label="Filter by order status">
                <option value="all">All Order Status</option>
                <option value="pending">Pending</option>
                <option value="processing">Processing</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
            </x-seller.select>
            <x-seller.select model="fulfillment" aria-label="Filter by fulfillment status">
                <option value="all">All Fulfillment</option>
                <option value="unfulfilled">Unfulfilled</option>
                <option value="shipped">Shipped</option>
                <option value="ready for pickup">Ready for pickup</option>
            </x-seller.select>
            <input
                type="date"
                x-model="date"
                aria-label="Filter by order date"
                class="h-11 rounded-xl border border-gray-200 bg-white px-4 text-sm text-gray-700 outline-none focus:border-brand focus:ring-brand"
            >
        </x-seller.filter-bar>

        <x-seller.data-table width="lg">
            <thead class="border-b border-gray-100 bg-brand/5 text-gray-500">
                <tr>
                    <th scope="col" class="px-6 py-4 text-[11px] font-black uppercase tracking-wider">Order ID</th>
                    <th scope="col" class="px-6 py-4 text-[11px] font-black uppercase tracking-wider">Customer</th>
                    <th scope="col" class="px-6 py-4 text-[11px] font-black uppercase tracking-wider">Date</th>
                    <th scope="col" class="px-6 py-4 text-[11px] font-black uppercase tracking-wider">Amount</th>
                    <th scope="col" class="px-6 py-4 text-[11px] font-black uppercase tracking-wider">Order Status</th>
                    <th scope="col" class="px-6 py-4 text-[11px] font-black uppercase tracking-wider">Fulfillment</th>
                    <th scope="col" class="px-6 py-4 text-right text-[11px] font-black uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <template x-for="order in filtered" :key="order.id">
                    <tr class="transition hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <p class="text-sm font-bold text-brand" x-text="order.id"></p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm font-semibold text-gray-900" x-text="order.customer"></p>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm text-gray-600" x-text="order.dateLabel"></span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm font-bold text-gray-900" x-text="money(order.amount)"></span>
                        </td>
                        <td class="px-6 py-4">
                            <span
                                class="inline-flex rounded-full border px-2 py-0.5 text-[10px] font-bold"
                                :class="statusTone(order.status)"
                                x-text="order.status"
                            ></span>
                        </td>
                        <td class="px-6 py-4">
                            <span
                                class="inline-flex rounded-full border px-2 py-0.5 text-[10px] font-bold"
                                :class="fulfillmentTone(order.fulfillment)"
                                x-text="order.fulfillment"
                            ></span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <button
                                type="button"
                                @click="openDetails(order.id)"
                                class="inline-flex items-center gap-1 rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-bold text-gray-700 transition hover:border-brand hover:text-brand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand"
                            >
                                View details
                            </button>
                        </td>
                    </tr>
                </template>
                <tr x-show="filtered.length === 0" x-cloak>
                    <td colspan="7" class="px-6 py-10 text-center">
                        <x-ui.empty-state title="No orders match" message="Try a different search or clear the filters." icon="search" />
                        <button type="button" @click="clearFilters()" class="mt-4 inline-flex items-center justify-center rounded-xl border border-brand px-4 py-2 text-xs font-bold text-brand transition hover:bg-brand hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">Clear filters</button>
                    </td>
                </tr>
            </tbody>
            <x-slot name="footer">
                <div class="flex flex-col gap-1 border-t border-gray-100 px-6 py-4 text-xs text-gray-500 sm:flex-row sm:items-center sm:justify-between">
                    <span>Showing <span class="font-bold text-gray-700" x-text="filtered.length"></span> of <span class="font-bold text-gray-700" x-text="orders.length"></span> orders</span>
                    <span>Page 1 of 1</span>
                </div>
            </x-slot>
        </x-seller.data-table>

        {{-- Order details modal (UI only). --}}
        <x-ui.modal max-width="max-w-3xl" :sheet="false" labelledby="order-details-title">
            <template x-if="selected">
                <div class="flex flex-col">
                    <div class="flex items-start justify-between gap-4 border-b border-gray-100 px-6 py-4">
                        <div class="min-w-0">
                            <h2 id="order-details-title" class="text-lg font-bold text-gray-900" x-text="selected.id"></h2>
                            <p class="text-xs text-gray-500" x-text="'Placed ' + selected.dateLabel + ' \u00b7 ' + selected.customer"></p>
                        </div>
                        <button type="button" @click="requestClose()" aria-label="Close order details" class="rounded-lg p-2 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="max-h-[58vh] space-y-6 overflow-y-auto p-6">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <p class="text-[11px] font-black uppercase tracking-wider text-gray-400">Customer</p>
                                <p class="text-sm font-bold text-gray-900" x-text="selected.customer"></p>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="inline-flex rounded-full border px-2.5 py-1 text-[10px] font-bold" :class="statusTone(selected.status)" x-text="selected.status"></span>
                                <span class="inline-flex rounded-full border px-2.5 py-1 text-[10px] font-bold" :class="fulfillmentTone(selected.fulfillment)" x-text="selected.fulfillment"></span>
                            </div>
                        </div>

                        <div class="overflow-hidden rounded-2xl border border-gray-200">
                            <div class="border-b border-gray-100 bg-gray-50 px-4 py-2">
                                <p class="text-[11px] font-black uppercase tracking-wider text-gray-500">Line items</p>
                            </div>
                            <ul class="divide-y divide-gray-100">
                                <template x-for="(item, index) in selected.items" :key="index">
                                    <li class="flex items-center justify-between gap-3 px-4 py-3">
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-semibold text-gray-900" x-text="item.name"></p>
                                            <p class="text-xs text-gray-500" x-text="'Qty ' + item.qty + ' \u00d7 ' + money(item.price)"></p>
                                        </div>
                                        <p class="text-sm font-bold text-gray-900" x-text="money(item.qty * item.price)"></p>
                                    </li>
                                </template>
                            </ul>
                            <div class="flex items-center justify-between border-t border-gray-100 px-4 py-3">
                                <span class="text-sm font-bold text-gray-900">Total</span>
                                <span class="text-base font-black text-brand" x-text="money(selected.amount)"></span>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-gray-200 p-4">
                            <p class="text-[11px] font-black uppercase tracking-wider text-gray-400" x-text="selected.delivery.type === 'Pickup' ? 'Campus meet-up' : 'Delivery details'"></p>
                            <p class="mt-1 text-sm font-bold text-gray-900" x-text="selected.delivery.label"></p>
                            <p class="text-sm text-gray-600" x-text="selected.delivery.address"></p>
                            <p class="mt-1 text-xs text-gray-500" x-text="selected.delivery.eta"></p>
                        </div>

                        <div>
                            <p class="text-[11px] font-black uppercase tracking-wider text-gray-400">Status timeline</p>
                            <ol class="mt-3 space-y-3">
                                <template x-for="(step, index) in timelineFor(selected)" :key="index">
                                    <li class="flex items-start gap-3">
                                        <span
                                            class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full border"
                                            :class="step.done ? (step.tone === 'danger' ? 'border-red-200 bg-red-100 text-red-600' : 'border-brand bg-brand/10 text-brand') : 'border-gray-200 bg-white text-gray-300'"
                                        >
                                            <svg x-show="step.done" class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                        </span>
                                        <span class="text-sm font-semibold" :class="step.done ? (step.tone === 'danger' ? 'text-red-600' : 'text-gray-900') : 'text-gray-400'" x-text="step.label"></span>
                                    </li>
                                </template>
                            </ol>
                        </div>
                    </div>

                    <div class="flex flex-col gap-2 border-t border-gray-100 px-6 py-4 sm:flex-row sm:flex-wrap sm:justify-end">
                        <x-ui.button variant="outline" class="w-full sm:w-auto" @click="requestClose()">Close</x-ui.button>
                        <button
                            type="button"
                            @click="markProcessing()"
                            :disabled="!selected || selected.status !== 'Pending'"
                            class="inline-flex w-full items-center justify-center rounded-md border border-brand px-4 py-2 text-sm font-medium text-brand transition hover:bg-brand hover:text-white focus:outline-none focus:ring-2 focus:ring-brand focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto"
                        >
                            Mark as Processing
                        </button>
                        <button
                            type="button"
                            @click="markShipped()"
                            :disabled="!selected || selected.status === 'Cancelled' || selected.status === 'Completed' || selected.fulfillment !== 'Unfulfilled'"
                            class="inline-flex w-full items-center justify-center rounded-md bg-brand px-4 py-2 text-sm font-medium text-white transition hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-brand focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto"
                            x-text="selected && selected.delivery.type === 'Pickup' ? 'Mark as Ready for pickup' : 'Mark as Shipped'"
                        ></button>
                        <button
                            type="button"
                            @click="markCompleted()"
                            :disabled="!selected || selected.status === 'Cancelled' || selected.status === 'Completed'"
                            class="inline-flex w-full items-center justify-center rounded-md bg-green-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto"
                        >
                            Mark as Completed
                        </button>
                    </div>
                </div>
            </template>
        </x-ui.modal>
    </div>
</x-layouts.vendor>
