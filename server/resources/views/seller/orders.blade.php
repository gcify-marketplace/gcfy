<x-seller-layout>
    <x-slot name="title">Orders</x-slot>

    {{-- $orders, $totalOrders, $cashCount, $gcashCount come from Seller\OrderController (OrderPresenter::sellerRow). --}}

    <div
        x-data="{
            query: '',
            status: 'all',
            payment: 'all',
            rows: @js($orders),
            statuses: @js(collect($orders)->pluck('status', 'id')),
            get visibleCount() { return this.rows.filter((row) => this.matches(row)).length; },
            matches(order) {
                const needle = this.query.trim().toLowerCase();
                if (needle && !String(order.id).toLowerCase().includes(needle) && !String(order.customer).toLowerCase().includes(needle) && !String(order.product).toLowerCase().includes(needle)) return false;
                if (this.status !== 'all' && String(this.statuses[order.id] ?? order.status).toLowerCase() !== this.status) return false;
                if (this.payment !== 'all' && String(order.payment).toLowerCase() !== this.payment) return false;
                return true;
            },
            markCompleted(id) {
                if (id == null) return;
                document.getElementById('order-complete-' + id)?.submit();
            }
        }"
        x-on:open-mark-completed-confirmed.window="markCompleted($event.detail && $event.detail.id)"
        x-init="@if (session('status')) $nextTick(() => $dispatch('toast', { message: @js(session('status')) })) @endif"
        class="space-y-6"
    >
        <x-seller.page-header
            title="Order Management"
            subtitle="Track customer orders, payment methods, and delivery status."
        />

        @if (session('error'))
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800" role="alert">{{ session('error') }}</div>
        @endif

        {{-- Beginner note: x-data holds this page's filter state; x-show hides rows that do not match. --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 sm:gap-6">
            <x-seller.stat-card label="Total Orders" :value="$totalOrders" unit="Orders" />
            <x-seller.stat-card label="Cash Orders" :value="$cashCount" unit="Orders" />
            <x-seller.stat-card label="GCash Orders" :value="$gcashCount" unit="Orders" />
        </div>

        <x-seller.filter-bar>
            <x-seller.search-input model="query" placeholder="Search orders..." aria-label="Search orders" />
            <x-seller.select model="status" aria-label="Filter by order status">
                <option value="all">All Order Statuses</option>
                <option value="processing">Processing</option>
                <option value="completed">Completed</option>
                <option value="pending">Pending</option>
                <option value="cancelled">Cancelled</option>
                <option value="refunded">Refunded</option>
            </x-seller.select>
            <x-seller.select model="payment" aria-label="Filter by payment mode">
                <option value="all">All Payment Modes</option>
                <option value="cash">Cash</option>
                <option value="gcash">GCash</option>
            </x-seller.select>
        </x-seller.filter-bar>

        <x-seller.data-table width="lg">
            <thead class="border-b border-gray-100 bg-brand/5 text-gray-500">
                <tr>
                    <th scope="col" class="px-6 py-4 text-[11px] font-black uppercase tracking-wider">Order Details</th>
                    <th scope="col" class="px-6 py-4 text-[11px] font-black uppercase tracking-wider">Product Name</th>
                    <th scope="col" class="px-6 py-4 text-[11px] font-black uppercase tracking-wider">Payment Mode</th>
                    <th scope="col" class="px-6 py-4 text-[11px] font-black uppercase tracking-wider">Platform Fee Applied</th>
                    <th scope="col" class="px-6 py-4 text-[11px] font-black uppercase tracking-wider">Status</th>
                    <th scope="col" class="px-6 py-4 text-right text-[11px] font-black uppercase tracking-wider">Order Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($orders as $order)
                    <tr x-show='matches(rows[{{ $loop->index }}])' class="transition hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <p class="text-sm font-bold text-gray-900">{{ $order['id'] }}</p>
                            @if (! empty($order['buyer_id']))
                                <a href="{{ route('profile.show', $order['buyer_id']) }}" class="text-xs font-medium text-gray-600 transition hover:text-brand hover:underline">{{ $order['customer'] }}</a>
                            @else
                                <p class="text-xs text-gray-500">{{ $order['customer'] }}</p>
                            @endif
                            <p class="mt-0.5 text-[10px] font-medium uppercase tracking-wide text-gray-400">{{ $order['date'] }}</p>
                            <x-orders.seller-panel :order="$order" />
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $order['product'] }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $order['payment'] }}</td>
                        <td class="px-6 py-4 text-sm font-semibold text-gray-900">₱{{ number_format($order['fee'], 2) }}</td>
                        <td class="px-6 py-4">
                            <x-ui.status-badge :status="$order['status']" />
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="relative inline-block text-left" x-data="{ open: false }" @keydown.escape.window="open = false" @click.outside="open = false">
                                <button
                                    type="button"
                                    @click="open = !open"
                                    :aria-expanded="open"
                                    aria-haspopup="menu"
                                    aria-label="Actions for order {{ $order['id'] }}"
                                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-gray-500 transition hover:bg-gray-100 hover:text-gray-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand"
                                >
                                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M10 6a2 2 0 110-4 2 2 0 010 4zm0 6a2 2 0 110-4 2 2 0 010 4zm0 6a2 2 0 110-4 2 2 0 010 4z"/></svg>
                                </button>
                                <div x-show="open" x-cloak x-transition.opacity.duration.150ms role="menu" class="absolute right-0 z-20 mt-1 w-48 overflow-hidden rounded-xl border border-gray-200 bg-white py-1 text-left shadow-lg">
                                    {{-- Real actions: PATCH /orders/{order}/status (rules in OrderStatusService). --}}
                                    <p class="px-4 py-2 text-xs text-gray-500">Total <span class="font-bold text-gray-900">₱{{ number_format($order['total'], 2) }}</span>@if (! empty($order['discount'])) <span class="text-green-700">(code {{ $order['voucher'] }} -₱{{ number_format($order['discount'], 2) }})</span>@endif @if ($order['meetup'])<br>Meet-up: {{ $order['meetup'] }}@endif</p>
                                    @if (! empty($order['buyer_id']))
                                        <div class="border-y border-gray-100 py-1">
                                            <a href="{{ route('profile.show', $order['buyer_id']) }}" role="menuitem" class="block w-full px-4 py-2 text-left text-sm font-medium text-gray-700 transition hover:bg-gray-50 hover:text-brand">View Buyer Profile</a>
                                            <form method="POST" action="{{ route('orders.contact-buyer', $order['order_id']) }}">
                                                @csrf
                                                <button type="submit" role="menuitem" class="block w-full px-4 py-2 text-left text-sm font-semibold text-brand transition hover:bg-brand-50">Contact Buyer</button>
                                            </form>
                                        </div>
                                    @endif
                                    @if ($order['can']['pending_meetup'])
                                        <form method="POST" action="{{ route('orders.status', $order['order_id']) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="pending_meetup">
                                            <button type="submit" role="menuitem" class="block w-full px-4 py-2 text-left text-sm font-medium text-gray-600 transition hover:bg-gray-50 hover:text-gray-900">Confirm meet-up</button>
                                        </form>
                                    @endif
                                    @if ($order['can']['completed'])
                                        <form method="POST" action="{{ route('orders.status', $order['order_id']) }}" id="order-complete-{{ $order['order_id'] }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="completed">
                                        </form>
                                        <button type="button" role="menuitem" @click="open = false; $dispatch('open-mark-completed', { id: {{ $order['order_id'] }} })" class="block w-full px-4 py-2 text-left text-sm font-medium text-gray-600 transition hover:bg-gray-50 hover:text-gray-900">Mark as Completed</button>
                                    @endif
                                    @if ($order['can']['cancelled'])
                                        <form method="POST" action="{{ route('orders.status', $order['order_id']) }}" onsubmit="return confirm('Cancel order {{ $order['id'] }}? The stock goes back to your listing.')">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="cancelled">
                                            <button type="submit" role="menuitem" class="block w-full px-4 py-2 text-left text-sm font-medium text-red-700 transition hover:bg-red-50">Cancel order</button>
                                        </form>
                                    @endif
                                    @if (! in_array(true, $order['can'], true))
                                        <p class="px-4 py-2 text-xs text-gray-400">No actions: this order is {{ strtolower($order['status']) }}.</p>
                                    @endif
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10">
                            <x-ui.empty-state title="No orders yet" :message="($hasStore ?? true) ? 'Orders from buyers will show up here once your listings sell.' : 'You do not have a store yet. Orders appear here once you open one and your listings sell.'" icon="inbox" />
                        </td>
                    </tr>
                @endforelse
                <tr x-show="visibleCount === 0" x-cloak>
                    <td colspan="6" class="px-6 py-10 text-center">
                        <x-ui.empty-state title="No orders match" message="Try a different search or clear the filters." icon="search" />
                        <button type="button" @click="query = ''; status = 'all'; payment = 'all'" class="mt-4 inline-flex items-center justify-center rounded-xl border border-brand px-4 py-2 text-xs font-bold text-brand transition hover:bg-brand hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">Clear filters</button>
                    </td>
                </tr>
            </tbody>
            <x-slot name="footer">
                <x-seller.pagination :summary="'Showing '.count($orders).' '.\Illuminate\Support\Str::plural('order', count($orders))" :pages="[1]" :current="1" />
            </x-slot>
        </x-seller.data-table>

        <x-ui.confirm-dialog
            event="open-mark-completed"
            title="Mark this order as completed?"
            message="Only do this after the meet-up. The sale is added to your store balance."
            confirm-label="Mark completed"
        />
    </div>
</x-seller-layout>
