{{-- $orders (this vendor's store) come from Vendor\HubController@orders (App\Support\VendorHub::orders).
     Status labels: to_pay = Pending, pending_meetup = Processing (ready for the meet-up), completed, cancelled.
     The buttons call PATCH /orders/{id}/status (OrderStatusService checks every step). --}}
@php
    $allowedStatuses = ['all', 'pending', 'processing', 'completed', 'cancelled', 'refunded'];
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
            pendingCount: @js(collect($orders)->where('status', 'Pending')->count()),
            busy: false,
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
                    Refunded: 'border-orange-200 bg-orange-100 text-orange-700',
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
                const finished = ['Completed', 'Refunded'].includes(order.status);
                const steps = [
                    { label: 'Order placed', done: true, tone: 'brand' },
                    { label: 'Processing', done: ['Processing', 'Completed', 'Refunded'].includes(order.status), tone: 'brand' },
                    { label: shipLabel + (order.meetupWhen ? ' (' + order.meetupWhen + ')' : ''), done: ['Shipped', 'Ready for pickup'].includes(order.fulfillment) || finished, tone: 'brand' },
                    { label: 'Completed', done: finished, tone: 'brand' },
                ];
                if (order.return) {
                    steps.push({ label: 'Return requested: ' + order.return.reason, done: true, tone: 'danger' });
                    if (order.return.status !== 'requested') steps.push({ label: order.return.label, done: true, tone: order.return.status === 'rejected' ? 'brand' : 'danger' });
                }
                return steps;
            },

            setStatus(order, next) {
                if (!order || order.status === next) return;
                if (order.status === 'Pending') this.pendingCount = Math.max(0, this.pendingCount - 1);
                order.status = next;
            },
            // Saves a status change: PATCH /orders/{orderId}/status (JSON). Resolves true when saved.
            saveStatus(order, to) {
                return window.gcfyApi.send('PATCH', @js(url('/orders')) + '/' + order.orderId + '/status', { status: to })
                    .then((res) => { this.$dispatch('toast', { message: res.message }); return true; })
                    .catch((error) => { this.$dispatch('toast', { message: error.message }); return false; });
            },
            async markProcessing() {
                const order = this.selected;
                if (!order || this.busy) return;
                this.busy = true;
                if (await this.saveStatus(order, 'pending_meetup')) {
                    this.setStatus(order, 'Processing');
                    order.fulfillment = 'Ready for pickup';
                    order.delivery.eta = 'Waiting for the meet-up';
                }
                this.busy = false;
            },
            markShipped() {
                // Meet-up only: Ready for pickup is the same step as confirming the order.
                return this.markProcessing();
            },
            async markCompleted() {
                const order = this.selected;
                if (!order || this.busy) return;
                this.busy = true;
                // The flow is to_pay -> pending_meetup -> completed, so a Pending order is confirmed first.
                let ok = true;
                if (order.status === 'Pending') {
                    ok = await this.saveStatus(order, 'pending_meetup');
                    if (ok) this.setStatus(order, 'Processing');
                }
                if (ok && await this.saveStatus(order, 'completed')) {
                    this.setStatus(order, 'Completed');
                    order.fulfillment = 'Ready for pickup';
                    order.delivery.eta = 'Completed';
                }
                this.busy = false;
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

        @if (session('status'))
            <div role="status" class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800">{{ session('error') }}</div>
        @endif

        {{-- KPI tiles --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 sm:gap-6">
            <x-seller.stat-card label="Total Orders" :value="number_format(count($orders))" unit="Orders" />
            <x-seller.stat-card label="Pending Orders" :value="null" bind="pendingCount" unit="Orders" tone="amber" />
            <x-seller.stat-card label="Total Order Revenue" :value="'₱'.number_format(collect($orders)->where('status', 'Completed')->sum('amount'), 2)" tone="green" />
        </div>

        <x-seller.filter-bar>
            <x-seller.search-input model="query" placeholder="Search by Order ID or customer..." aria-label="Search orders" />
            <x-seller.select model="status" aria-label="Filter by order status">
                <option value="all">All Order Status</option>
                <option value="pending">Pending</option>
                <option value="processing">Processing</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
                <option value="refunded">Refunded</option>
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
                            <template x-if="order.buyerId">
                                <a :href="@js(url('/people')) + '/' + order.buyerId" class="text-sm font-semibold text-gray-900 transition hover:text-brand hover:underline" x-text="order.customer"></a>
                            </template>
                            <template x-if="!order.buyerId">
                                <p class="text-sm font-semibold text-gray-900" x-text="order.customer"></p>
                            </template>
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

        {{-- Order details modal (saves to the server). --}}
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
                                <div x-show="selected.buyerId" class="mt-2 flex flex-wrap items-center gap-2">
                                    <a :href="selected.buyerId ? @js(url('/people')) + '/' + selected.buyerId : '#'" class="inline-flex items-center rounded-lg border border-gray-200 bg-white px-2.5 py-1 text-xs font-bold text-gray-700 transition hover:border-brand hover:text-brand">View Buyer Profile</a>
                                    <form method="POST" :action="@js(url('/orders')) + '/' + selected.orderId + '/contact-buyer'">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center rounded-lg bg-brand px-2.5 py-1 text-xs font-bold text-white transition hover:bg-brand/90">Contact Buyer</button>
                                    </form>
                                </div>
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
                            <p x-show="selected.meetupNotes" class="mt-2 text-xs text-gray-600" x-text="'Buyer note: ' + selected.meetupNotes"></p>
                            <p class="mt-1 text-xs text-gray-500" x-show="selected.fee > 0" x-text="'Platform fee: ' + money(selected.fee)"></p>

                            {{-- Reschedule: PATCH /orders/{id}/meetup (MeetupService) --}}
                            <form x-show="selected.canReschedule" method="POST" :action="@js(url('/orders')) + '/' + selected.orderId + '/meetup'" class="mt-3 grid grid-cols-1 gap-2 border-t border-gray-100 pt-3 sm:grid-cols-3">
                                @csrf
                                @method('PATCH')
                                <select name="meetup_location" aria-label="Meet-up place" class="rounded-lg border-gray-300 text-xs">
                                    @foreach ($orderForms['spots'] as $spot)
                                        <option value="{{ $spot }}" :selected="selected.meetupPlace === @js($spot)">{{ $spot }}</option>
                                    @endforeach
                                </select>
                                <input type="date" name="meetup_date" required aria-label="Meet-up date" :value="selected.meetupDate" min="{{ now()->toDateString() }}" max="{{ now()->addDays($orderForms['days'])->toDateString() }}" class="rounded-lg border-gray-300 text-xs">
                                <select name="meetup_time" required aria-label="Meet-up time" class="rounded-lg border-gray-300 text-xs">
                                    @foreach ($orderForms['slots'] as $value => $label)
                                        <option value="{{ $value }}" :selected="selected.meetupTime === @js($value)">{{ $label }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="sm:col-span-3 rounded-lg border border-brand px-3 py-1.5 text-xs font-bold text-brand hover:bg-brand hover:text-white">Save meet-up time</button>
                            </form>
                        </div>

                        {{-- Return / refund request (order_returns; PATCH /returns/{id}, ReturnService) --}}
                        <div x-show="selected.return" class="rounded-2xl border border-orange-200 bg-orange-50/40 p-4">
                            <p class="text-[11px] font-black uppercase tracking-wider text-orange-700" x-text="selected.return ? selected.return.label : ''"></p>
                            <p class="mt-1 text-sm font-bold text-gray-900" x-text="selected.return ? selected.return.reason : ''"></p>
                            <p class="text-sm text-gray-600" x-text="selected.return && selected.return.details ? selected.return.details : ''"></p>
                            <p class="mt-1 text-xs text-gray-500" x-show="selected.return && selected.return.seller_note" x-text="selected.return ? 'Your note: ' + selected.return.seller_note : ''"></p>
                            <form x-show="selected.return && selected.return.status === 'requested'" method="POST" :action="selected.return ? @js(url('/returns')) + '/' + selected.return.id : '#'" class="mt-3 space-y-2">
                                @csrf
                                @method('PATCH')
                                <input type="text" name="seller_note" maxlength="255" placeholder="Note to the buyer (required to reject)" class="w-full rounded-lg border-gray-300 text-xs">
                                <div class="flex gap-2">
                                    <button type="submit" name="action" value="approve" class="flex-1 rounded-lg bg-brand px-3 py-1.5 text-xs font-bold text-white hover:bg-brand/90">Approve return</button>
                                    <button type="submit" name="action" value="reject" class="flex-1 rounded-lg border border-red-200 bg-white px-3 py-1.5 text-xs font-bold text-red-700 hover:bg-red-50">Reject</button>
                                </div>
                            </form>
                            <form x-show="selected.return && selected.return.status === 'approved'" method="POST" :action="selected.return ? @js(url('/returns')) + '/' + selected.return.id : '#'" class="mt-3" onsubmit="return confirm('Refund the order total? Only after you got the item back.')">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="action" value="refund">
                                <button type="submit" class="w-full rounded-lg bg-green-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-green-700">Item returned: mark refunded</button>
                            </form>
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
