<x-seller-layout>
    <x-slot name="title">Orders</x-slot>

    @php
        // DUMMY DATA: remove when controller passes $orders.
        $orders = [
            ['id' => 'ORD-1001', 'customer' => 'Juan Dela Cruz', 'product' => 'GC Hoodie', 'payment' => 'Online', 'fee' => 15.00, 'status' => 'Processing', 'date' => 'Nov 7, 2026'],
            ['id' => 'ORD-1002', 'customer' => 'Maria Santos', 'product' => 'Iced Tea', 'payment' => 'F2F', 'fee' => 0.00, 'status' => 'Completed', 'date' => 'Nov 7, 2026'],
            ['id' => 'ORD-1003', 'customer' => 'Kyle Apan', 'product' => 'Arduino Uno Kit', 'payment' => 'Online', 'fee' => 25.00, 'status' => 'Pending', 'date' => 'Nov 6, 2026'],
            ['id' => 'ORD-1004', 'customer' => 'Ana Lopez', 'product' => 'Premium Hardbound Notebook', 'payment' => 'Online', 'fee' => 15.00, 'status' => 'Processing', 'date' => 'Nov 6, 2026'],
            ['id' => 'ORD-1005', 'customer' => 'Rico Reyes', 'product' => 'Mechanical Pencil Set', 'payment' => 'F2F', 'fee' => 0.00, 'status' => 'Completed', 'date' => 'Nov 5, 2026'],
            ['id' => 'ORD-1006', 'customer' => 'Carlos Villanueva', 'product' => 'Portable Power Bank 10k', 'payment' => 'Online', 'fee' => 20.00, 'status' => 'Cancelled', 'date' => 'Nov 5, 2026'],
        ];
        $totalOrders = 156;
        $f2fCount = 89;
        $onlineCount = 67;
    @endphp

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
                this.statuses[id] = 'Completed';
                this.$dispatch('toast', { message: 'Order marked as completed.' });
            }
        }"
        x-on:open-mark-completed-confirmed.window="markCompleted($event.detail && $event.detail.id)"
        class="space-y-6"
    >
        <x-seller.page-header
            title="Order Management"
            subtitle="Track customer orders, payment methods, and delivery status."
        />

        {{-- Beginner note: x-data holds this page's filter state; x-show hides rows that do not match. --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 sm:gap-6">
            <x-seller.stat-card label="Total Orders" :value="$totalOrders" unit="Orders" />
            <x-seller.stat-card label="Total F2F Count" :value="$f2fCount" unit="Orders" />
            <x-seller.stat-card label="Total Online Count" :value="$onlineCount" unit="Orders" />
        </div>

        <x-seller.filter-bar>
            <x-seller.search-input model="query" placeholder="Search orders..." aria-label="Search orders" />
            <x-seller.select model="status" aria-label="Filter by order status">
                <option value="all">All Order Statuses</option>
                <option value="processing">Processing</option>
                <option value="completed">Completed</option>
                <option value="pending">Pending</option>
                <option value="cancelled">Cancelled</option>
            </x-seller.select>
            <x-seller.select model="payment" aria-label="Filter by payment mode">
                <option value="all">All Payment Modes</option>
                <option value="online">Online</option>
                <option value="f2f">F2F</option>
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
                            <p class="text-xs text-gray-500">{{ $order['customer'] }}</p>
                            <p class="mt-0.5 text-[10px] font-medium uppercase tracking-wide text-gray-400">{{ $order['date'] }}</p>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $order['product'] }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $order['payment'] }}</td>
                        <td class="px-6 py-4 text-sm font-semibold text-gray-900">₱{{ number_format($order['fee'], 2) }}</td>
                        <td class="px-6 py-4">
                            <template x-if="statuses['{{ $order['id'] }}'] === 'Completed'">
                                <x-ui.status-badge status="Completed" />
                            </template>
                            <template x-if="statuses['{{ $order['id'] }}'] !== 'Completed'">
                                <x-ui.status-badge :status="$order['status']" />
                            </template>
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
                                    {{-- TODO(backend): wire these actions to real order routes; local stubs below. --}}
                                    <button type="button" role="menuitem" @click="open = false; $dispatch('toast', { message: 'Order details go live once the backend is wired.' })" class="block w-full px-4 py-2 text-left text-sm font-medium text-gray-600 transition hover:bg-gray-50 hover:text-gray-900">View details</button>
                                    <button type="button" role="menuitem" @click="open = false; $dispatch('toast', { message: 'Payment mode changes go live once the backend is wired.' })" class="block w-full px-4 py-2 text-left text-sm font-medium text-gray-600 transition hover:bg-gray-50 hover:text-gray-900">Edit Payment Mode</button>
                                    <button type="button" role="menuitem" @click="open = false; $dispatch('toast', { message: 'Status changes go live once the backend is wired.' })" class="block w-full px-4 py-2 text-left text-sm font-medium text-gray-600 transition hover:bg-gray-50 hover:text-gray-900">Edit Status</button>
                                    <button
                                        type="button"
                                        role="menuitem"
                                        :disabled="statuses['{{ $order['id'] }}'] === 'Completed'"
                                        @click="open = false; $dispatch('open-mark-completed', { id: '{{ $order['id'] }}' })"
                                        class="block w-full px-4 py-2 text-left text-sm font-medium text-gray-600 transition hover:bg-gray-50 hover:text-gray-900 disabled:cursor-not-allowed disabled:opacity-50"
                                    >
                                        Mark as Completed
                                    </button>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10">
                            <x-ui.empty-state title="No orders yet" message="Orders from buyers will show up here once your listings sell." icon="inbox" />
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
                <x-seller.pagination summary="Showing 1–6 of 156 orders" :pages="[1, 2, 3]" :current="1" />
            </x-slot>
        </x-seller.data-table>

        <x-ui.confirm-dialog
            event="open-mark-completed"
            title="Mark this order as completed?"
            message="The order badge will change to Completed for this session. It is not persisted yet."
            confirm-label="Mark completed"
        />
    </div>
</x-seller-layout>
