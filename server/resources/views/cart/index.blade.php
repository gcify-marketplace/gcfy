<x-main-layout>
    @php
        // Real cart lines from CartController (carts + cart_items); empty for guests.
        $cartItems = $cartItems ?? [];
        $preview = app()->environment('local') ? request()->query('preview') : null;
        $isEmpty = count($cartItems) === 0 || $preview === 'empty';
        $initialError = $preview === 'error';
        $sellerGroups = collect($cartItems)->groupBy('seller_id');
        $sellerIdList = $sellerGroups->map(fn ($group) => $group->pluck('id')->values()->all())->all();
        // "You May Also Like": real active listings (CartController).
        $suggestions = $suggestions ?? [];
    @endphp

    <div
        x-data="{
            editing: false,
            updating: false,
            loadError: {{ $initialError ? 'true' : 'false' }},
            items: {{ json_encode($cartItems, JSON_HEX_TAG | JSON_HEX_AMP) }},
            sellerGroups: {{ json_encode($sellerIdList) }},
            qty: {{ json_encode(collect($cartItems)->pluck('qty', 'id')->map(fn ($v) => (int) $v)) }},
            selected: {{ json_encode(collect($cartItems)->mapWithKeys(fn ($i) => [$i['id'] => ($i['availability'] ?? 'available') === 'available'])) }},
            removed: {{ json_encode(collect($cartItems)->mapWithKeys(fn ($i) => [$i['id'] => false])) }},
            liked: {{ json_encode(collect($cartItems)->mapWithKeys(fn ($i) => [$i['id'] => in_array($i['product_id'] ?? 0, \App\Services\WishlistService::ids(auth()->user()), true)])) }},
            // Promo code (vouchers): the server checks it (POST /cart/voucher) and checkout checks it again.
            // voucher = { code, store_id, type: percent|fixed, value, min_purchase } so the total follows the selection.
            voucher: @js($voucher ?? null),
            discountCode: @js($voucher['code'] ?? ''),
            discountMessage: @js(isset($voucher) ? 'Code applied: '.$voucher['title'].'.' : ''),
            discountMessageClass: 'text-brand',
            format(value) { return '&#8369;' + Number(value).toLocaleString('en-PH', { minimumFractionDigits: 2 }); },
            getItemStatus(id) { const item = this.items.find((i) => String(i.id) === String(id)); return item ? (item.availability || 'available') : 'unavailable'; },
            getItemPrice(id) { const item = this.items.find((i) => String(i.id) === String(id)); return item ? Number(item.price) : 0; },
            get activeIds() {
                return Object.keys(this.qty).filter((id) => !this.removed[id] && this.getItemStatus(id) === 'available');
            },
            get selectedIds() {
                return Object.keys(this.qty).filter((id) => this.selected[id] && !this.removed[id] && this.getItemStatus(id) === 'available');
            },
            get selectedCount() { return this.selectedIds.length; },
            get subtotal() { return this.selectedIds.reduce((sum, id) => sum + (Number(this.qty[id]) || 0) * this.getItemPrice(id), 0); },
            get voucherSubtotal() {
                if (!this.voucher) return 0;
                return this.selectedIds.reduce((sum, id) => {
                    const item = this.items.find((i) => String(i.id) === String(id));
                    if (!item || (this.voucher.store_id && String(item.seller_id) !== String(this.voucher.store_id))) return sum;
                    return sum + (Number(this.qty[id]) || 0) * Number(item.price);
                }, 0);
            },
            get discountAmount() {
                const base = this.voucherSubtotal;
                if (!this.voucher || base <= 0 || base < Number(this.voucher.min_purchase)) return 0;
                const amount = this.voucher.type === 'percent' ? base * Number(this.voucher.value) / 100 : Number(this.voucher.value);
                return Math.round(Math.min(amount, base) * 100) / 100;
            },
            get total() { return Math.max(0, this.subtotal - this.discountAmount); },
            get allSelected() { return this.activeIds.length > 0 && this.activeIds.every((id) => this.selected[id]); },
            get lineTotal() { return this.activeIds.length; },
            toggleAll() {
                const state = !this.allSelected;
                this.activeIds.forEach((id) => { this.selected[id] = state; });
            },
            sellerSubtotal(sellerId) {
                return (this.sellerGroups[sellerId] || []).reduce((sum, id) => sum + (this.removed[id] || !this.selected[id] || this.getItemStatus(id) !== 'available' ? 0 : (Number(this.qty[id]) || 0) * this.getItemPrice(id)), 0);
            },
            increaseQty(id, max) {
                const current = Number(this.qty[id]) || 1;
                this.qty[id] = Math.min(max, current + 1);
                this.saveQty(id);
            },
            decreaseQty(id) {
                const current = Number(this.qty[id]) || 1;
                this.qty[id] = Math.max(1, current - 1);
                this.saveQty(id);
            },
            saveQty(id) {
                // Saves the new quantity (PATCH /cart/items/{id}); the server checks stock and ownership.
                this.updating = true;
                window.gcfyCart.update(id, this.qty[id])
                    .catch((e) => { this.loadError = true; })
                    .finally(() => { this.updating = false; });
            },
            removeLine(id) {
                // Deletes the line on the server (DELETE /cart/items/{id}).
                this.removed[id] = true;
                this.selected[id] = false;
                window.gcfyCart.remove(id).catch((e) => { this.removed[id] = false; this.loadError = true; });
            },
            applyDiscount() {
                const code = this.discountCode.trim().toUpperCase();
                if (!code) {
                    if (this.voucher) this.removeDiscount();
                    return;
                }
                window.gcfyApi.send('POST', @js(route('cart.voucher.apply')), { code: code, cart_item_ids: this.selectedIds.map(Number) })
                    .then((data) => {
                        this.voucher = data.voucher;
                        this.discountCode = data.voucher.code;
                        this.discountMessage = data.message;
                        this.discountMessageClass = 'text-brand';
                    })
                    .catch((error) => {
                        this.voucher = null;
                        this.discountMessage = error.status === 401 ? 'Log in to use a promo code.' : error.message;
                        this.discountMessageClass = 'text-red-600';
                    });
            },
            removeDiscount() {
                window.gcfyApi.send('DELETE', @js(route('cart.voucher.remove'))).catch(() => {});
                this.voucher = null;
                this.discountCode = '';
                this.discountMessage = 'Promo code removed.';
                this.discountMessageClass = 'text-gray-500';
            }
        }"
        class="min-h-screen pb-28 lg:pb-12"
    >
        <div class="max-w-7xl mx-auto px-4 py-8">

            {{-- Header --}}
            <div class="flex items-center gap-4 mb-6">
                <a href="{{ route('products.index') }}" class="p-2 rounded-full hover:bg-gray-200 transition-colors text-gray-600" aria-label="Back to products">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Shopping Cart</h1>
                    <p class="text-sm text-gray-500">Good finds, Better choices</p>
                </div>
            </div>

            {{-- Error banner (preview/example of the failed-update state) --}}
            <div x-show="loadError" x-cloak role="alert" class="mb-4 flex items-center justify-between gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <span>Something went wrong while updating your cart.</span>
                <div class="flex items-center gap-2">
                    <button type="button" @click="loadError = false" class="rounded-lg bg-red-600 px-3 py-1 text-xs font-bold text-white hover:bg-red-700">Retry</button>
                    <button type="button" @click="loadError = false" aria-label="Dismiss" class="p-1 text-red-400 hover:text-red-600"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
                </div>
            </div>

            @if ($isEmpty)
                <x-ui.empty-state
                    title="Your cart is empty"
                    message="Add some items to get started."
                    actionLabel="Browse Products"
                    :actionUrl="route('products.index')"
                />
            @else
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    {{-- Main list card --}}
                    <section class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden" aria-label="Cart items">
                        {{-- Toolbar --}}
                        <div class="flex items-center justify-between gap-3 px-4 py-3 border-b border-gray-100 bg-gray-50/50">
                            <label class="flex items-center gap-2 cursor-pointer select-none">
                                <input type="checkbox" :checked="allSelected" @change="toggleAll()" class="w-4 h-4 rounded border-gray-300 text-brand focus:ring-brand cursor-pointer" aria-label="Select all items">
                                <span class="text-sm font-medium text-gray-700">Select All</span>
                            </label>
                            <div class="flex items-center gap-3">
                                <span x-show="updating" x-cloak class="text-[11px] font-medium text-gray-400">Updating...</span>
                                <button type="button" @click="editing = !editing" :aria-pressed="editing" class="flex items-center gap-1 text-sm font-medium text-brand hover:opacity-80 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.538 3.538M9 11l3 3m-3-3l3-3m-6-6l12 12"/></svg>
                                    <span x-text="editing ? 'Done' : 'Edit'"></span>
                                </button>
                            </div>
                        </div>

                        {{-- Runtime empty state (everything removed) --}}
                        <div x-show="lineTotal === 0" x-cloak class="flex flex-col items-center py-12 text-center">
                            <svg class="h-10 w-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            <p class="mt-3 text-sm font-semibold text-gray-900">Your cart is empty</p>
                            <a href="{{ route('products.index') }}" class="mt-2 text-sm font-bold text-brand hover:underline">Browse Products</a>
                        </div>

                        {{-- Items grouped by seller --}}
                        @foreach($sellerGroups as $sellerId => $groupItems)
                            @php $first = $groupItems->first(); @endphp
                            <div class="border-b border-gray-100 last:border-0" x-show="lineTotal > 0">
                                {{-- Seller header --}}
                                <div class="flex items-center justify-between gap-3 px-4 py-3 bg-gray-50/60 border-b border-gray-100">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand/10 text-xs font-bold text-brand" aria-hidden="true">
                                            {{ mb_strtoupper(mb_substr($first['shop'], 0, 1)) }}
                                        </div>
                                        <span class="truncate text-sm font-semibold text-gray-900">{{ $first['shop'] }}</span>
                                    </div>
                                    <span class="shrink-0 text-xs font-medium text-gray-500">
                                        Subtotal: <span class="font-bold text-gray-900" x-text="format(sellerSubtotal('{{ $sellerId }}'))"></span>
                                    </span>
                                </div>
                                @foreach($groupItems as $item)
                                    <x-cart.cart-item :item="$item" />
                                @endforeach
                            </div>
                        @endforeach

                        {{-- Bulk remove (Edit mode) --}}
                        <div x-show="editing && selectedCount > 0" x-cloak class="flex items-center justify-between gap-3 border-t border-brand/10 bg-brand/5 px-4 py-3">
                            <span class="text-xs font-medium text-gray-600"><span x-text="selectedCount"></span> selected</span>
                            <button
                                type="button"
                                @click="activeIds.filter((id) => selected[id]).forEach((id) => removeLine(id))"
                                class="rounded-lg bg-red-600 px-4 py-2 text-xs font-bold text-white transition hover:bg-red-700"
                            >
                                Remove Selected
                            </button>
                        </div>
                    </section>

                    {{-- Order summary (desktop) --}}
                    <aside class="hidden lg:block">
                        <div class="sticky top-24 bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-5">
                            <h2 class="text-lg font-bold text-gray-900">Order Summary</h2>

                            <div class="flex items-center justify-between text-sm text-gray-600">
                                <span>Selected items</span>
                                <span class="font-semibold text-gray-900" x-text="selectedCount"></span>
                            </div>
                            <div class="flex items-center justify-between text-sm text-gray-600">
                                <span>Subtotal</span>
                                <span class="font-semibold text-gray-900" x-text="format(subtotal)"></span>
                            </div>

                            {{-- Discount code --}}
                            <div>
                                <label for="cart-discount-code" class="block text-xs font-bold uppercase tracking-wider text-gray-400">Discount code</label>
                                <div class="mt-2 flex gap-2">
                                    <input
                                        id="cart-discount-code"
                                        type="text"
                                        x-model="discountCode"
                                        @keydown.enter.prevent="applyDiscount()"
                                        placeholder="e.g. GCFY10"
                                        class="w-full rounded-xl border border-gray-300 bg-transparent px-3 py-2 text-sm outline-none transition focus:border-brand focus:ring-brand"
                                    >
                                    <button type="button" @click="applyDiscount()" class="rounded-xl border border-brand px-4 text-sm font-bold text-brand transition hover:bg-brand hover:text-white">Apply</button>
                                </div>
                                <p x-show="discountMessage" x-text="discountMessage" :class="discountMessageClass" class="mt-1 text-xs font-medium" role="status"></p>
                                <button type="button" x-show="voucher" x-cloak @click="removeDiscount()" class="mt-1 text-xs font-semibold text-gray-500 underline hover:text-gray-700">Remove code</button>
                            </div>

                            <div class="flex items-center justify-between text-sm text-gray-600">
                                <span>Discount</span>
                                <span class="font-semibold text-green-700" x-text="'-' + format(discountAmount)"></span>
                            </div>

                            <div class="border-t border-gray-100 pt-4 flex items-center justify-between">
                                <span class="text-base font-bold text-gray-900">Total</span>
                                <span class="text-xl font-extrabold text-gray-900" x-text="format(total)"></span>
                            </div>

                            {{-- Checkout: the server recounts prices, stock and the promo code; it rejects your own listings (OrderService). --}}
                            <a
                                :href="@js(route('checkout.index')) + '?items=' + selectedIds.join(',')"
                                href="{{ route('checkout.index') }}"
                                :aria-disabled="selectedCount === 0"
                                :class="selectedCount === 0 ? 'pointer-events-none opacity-50' : 'hover:opacity-90'"
                                class="block w-full rounded-xl bg-brand px-4 py-3 text-center text-sm font-bold text-white transition-opacity focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2"
                            >
                                Check Out (<span x-text="selectedCount"></span>)
                            </a>
                            <p class="text-[10px] text-gray-400">Checkout counts only the selected items.</p>
                        </div>
                    </aside>
                </div>

                {{-- You May Also Like --}}
                <section class="mt-10">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-bold text-gray-900">You May Also Like</h2>
                        <a href="{{ route('products.index') }}" class="text-sm font-medium text-brand hover:underline">View More &rarr;</a>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
                        @foreach($suggestions as $suggestion)
                            <x-cart.suggestion-card
                                :id="$suggestion['id']"
                                :image="$suggestion['image']"
                                :name="$suggestion['name']"
                                :price="$suggestion['price']"
                                :cta="$suggestion['cta']"
                                :href="route('products.show', ['id' => $suggestion['id']])"
                            />
                        @endforeach
                    </div>
                </section>
            @endif
        </div>

        {{-- Order summary (pinned at the bottom on mobile) --}}
        @unless($isEmpty)
        <x-ui.sticky-action-bar class="lg:hidden">
            <div class="flex w-full items-center justify-between gap-4">
                <div class="text-sm font-medium text-white">
                    Selected (<span x-text="selectedCount"></span>)<br>
                    <span class="font-bold text-base" x-text="format(total)"></span>
                </div>
                {{-- Checkout: totals are recomputed on the server (OrderService). --}}
                <a
                    :href="@js(route('checkout.index')) + '?items=' + selectedIds.join(',')"
                    href="{{ route('checkout.index') }}"
                    :aria-disabled="selectedCount === 0"
                    :class="selectedCount === 0 ? 'pointer-events-none opacity-50' : 'hover:bg-gray-100'"
                    class="shrink-0 px-6 py-3 bg-white text-brand rounded-xl font-bold transition-colors"
                >
                    Check Out
                </a>
            </div>
        </x-ui.sticky-action-bar>
        @endunless
    </div>
</x-main-layout>
