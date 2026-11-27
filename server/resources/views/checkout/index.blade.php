{{-- Checkout page. Data comes from CheckoutController (mock order for now). --}}
<x-main-layout>
    {{-- Wrapper gets bottom padding so the fixed sticky bar never hides content. --}}
    {{-- bg transparent: the global fixed bg-pattern layer from layouts/base shows through; cards stay solid white. --}}
    <div class="min-h-screen pb-24">
        <div class="max-w-7xl mx-auto px-4 py-8">

            {{-- Flash message after the store stub redirects back. --}}
            <x-auth-session-status :status="session('status')" class="mb-4" />

            {{-- Header --}}
            <div class="flex items-center gap-4 mb-8">
                <a href="{{ route('cart.index') }}" aria-label="Back to cart"
                   class="p-2 rounded-full hover:bg-gray-200 btn-lift text-gray-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Checkout</h1>
                    <p class="text-sm text-gray-500">Complete your order and get ready to enjoy!</p>
                </div>
            </div>

            {{-- One form for the whole page; the sticky bar's submit button lives inside it. --}}
            {{-- Entry points: Cart passes the selected items, Buy Now passes one item; --}}
            {{-- both arrive as $order['items'] with keys id, name, price, quantity, seller_name. --}}
            {{-- x-data holds the Alpine state: item quantities, removed flags, summary open/closed, meetup selection. --}}
            @php
                $justPlaced = str_starts_with((string) session('status'), 'Order placed!');
            @endphp
            @if ($justPlaced && empty($order['items']))
                <x-ui.card class="mx-auto max-w-2xl p-8 text-center">
                    <div class="mx-auto mb-5 flex h-14 w-14 items-center justify-center rounded-full bg-brand/10 text-brand" aria-hidden="true">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">Order placed</h2>
                    <p class="mt-2 text-sm text-gray-500">Your items are on their way. Track the order and meet-up details in My Purchases.</p>
                    <div class="mt-6 flex flex-wrap justify-center gap-3">
                        <a href="{{ route('profile.edit', ['tab' => 'purchases']) }}" class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-brand px-6 py-3 text-sm font-bold text-white transition hover:bg-brand/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2">Track in My Purchases</a>
                        <a href="{{ route('products.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-gray-200 px-6 py-3 text-sm font-bold text-gray-700 transition hover:bg-gray-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">Continue shopping</a>
                    </div>
                </x-ui.card>
            @else
            <form id="checkout-form" method="POST" action="{{ route('checkout.store') }}"
                  class="grid grid-cols-1 lg:grid-cols-3 gap-6"
                  x-data="{
                      items: @js($order['items']),
                      qty: @js(collect($order['items'])->mapWithKeys(fn ($i) => [$i['id'] => (int) $i['quantity']])),
                      removed: @js(collect($order['items'])->mapWithKeys(fn ($i) => [$i['id'] => false])),
                      shippingFee: {{ (float) $order['shipping_fee'] }},
                      discount: {{ (float) $order['gc_discount'] }},
                      isSummaryOpen: (typeof window !== 'undefined' && window.innerWidth >= 1024),
                      placing: false,
                      flashSubtotal: false,
                      flashTotal: false,
                      mapVisible: true,
                      meetupSpots: @js($meetupSpots),
                      meetupIndex: 0,
                      payment: @js($paymentOptions[0]['value'] ?? 'cash'),
                      hasServerErrors: @js($errors->any()),
                      format(value) { return Number(value).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); },
                      get subtotal() {
                          return this.items.reduce((sum, item) => this.removed[item.id] ? sum : sum + (Number(item.price) * (Number(this.qty[item.id]) || 0)), 0);
                      },
                      get total() { return (this.subtotal + this.shippingFee) - this.discount; },
                      get allRemoved() { return this.items.every((item) => this.removed[item.id]); },
                      get visibleCount() { return this.items.filter((item) => !this.removed[item.id]).length; },
                      get selectedSpot() { return this.meetupSpots[this.meetupIndex] ?? this.meetupSpots[0]; },
                      get hasMap() { return !!(this.selectedSpot && this.selectedSpot.name); },
                      sellerSubtotal(ids) {
                          return ids.reduce((sum, id) => {
                              if (this.removed[id]) { return sum; }
                              const item = this.items.find((i) => i.id === id);
                              return sum + (item ? Number(item.price) * (Number(this.qty[id]) || 0) : 0);
                          }, 0);
                      },
                      embedUrl() {
                          if (!this.hasMap) { return ''; }
                          return 'https://www.google.com/maps?q=' + encodeURIComponent(this.selectedSpot.name + ', Gordon College, Olongapo City') + '&t=k&z=17&output=embed';
                      },
                      onMeetupChanged(event) {
                          this.meetupIndex = event.target.selectedIndex;
                          this.mapVisible = false; // fade the iframe out; it fades back in on load
                      },
                      flash(key) {
                          this[key] = true;
                          setTimeout(() => { this[key] = false; }, 600);
                      },
                      init() {
                          this.$watch('subtotal', () => this.flash('flashSubtotal'));
                          this.$watch('total', () => this.flash('flashTotal'));
                          if (this.hasServerErrors) {
                              this.$nextTick(() => {
                                  const el = this.$root.querySelector('ul.text-sm.text-red-600');
                                  if (el) { el.scrollIntoView({ behavior: 'smooth', block: 'center' }); }
                              });
                          }
                      },
                  }"
                  @submit="placing = true">
                @csrf {{-- backend lead: action posts to checkout.store --}}
                {{-- The lines still shown and their quantities (the server saves them before ordering). --}}
                <template x-for="item in items.filter((i) => !removed[i.id])" :key="'line-' + item.id">
                    <input type="hidden" :name="'lines[' + item.id + ']'" :value="qty[item.id]">
                </template>

                {{-- ============ Card 1: Buyer Information (GCfy has no shipping: every order is a campus meet-up) ============ --}}
                {{-- order-1 keeps it first on mobile; on lg it takes the left 2/3 column. --}}
                <div class="order-1 lg:col-span-2 lg:col-start-1 lg:row-start-1 self-start">
                <x-checkout.step-card :number="1" title="Buyer Information">
                    @if ($profileComplete)
                        {{-- ROLE: verified buyer --}}
                        {{-- State A: profile already complete, read-only rows. --}}
                        {{-- Username reads $user['name']; Location reads $user['campus']; Delivery Location reads $user['delivery_location']. --}}
                        <dl class="divide-y divide-gray-100">
                            <div class="flex items-center justify-between gap-4 py-3">
                                <dt class="text-xs font-bold uppercase tracking-wider text-gray-400">Username</dt>
                                <dd class="text-sm font-semibold text-gray-900 truncate">{{ $user['name'] }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4 py-3">
                                <dt class="text-xs font-bold uppercase tracking-wider text-gray-400">Location</dt>
                                <dd class="text-sm font-semibold text-gray-900">{{ $user['campus'] }} Campus</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4 py-3">
                                <dt class="text-xs font-bold uppercase tracking-wider text-gray-400">Hand-off</dt>
                                <dd class="text-sm font-semibold text-gray-900 truncate">Campus meet-up (no shipping)</dd>
                            </div>
                        </dl>
                        <div class="mt-4 flex justify-end">
                            <a href="{{ route('profile.edit') }}" class="text-sm font-bold text-brand hover:underline hover:-translate-y-0.5 active:scale-95 btn-lift focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand rounded">Change</a>
                        </div>
                    @else
                        {{-- State B: profile incomplete, inline form. Same card position as State A. --}}
                        <p class="text-xs text-gray-500 mb-4">Complete your details once; we'll save them to your profile.</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div class="sm:col-span-2">
                                <x-input-label for="username" value="Username" />
                                <x-text-input id="username" name="username" type="text" class="mt-1 w-full" :value="old('username', $user['name'] ?? '')" />
                                <x-input-error :messages="$errors->get('username')" class="mt-2" />
                            </div>
                            <div>
                                {{-- Red asterisk marks required fields. --}}
                                <x-input-label for="phone" value="Phone Number *" />
                                <x-text-input id="phone" name="phone" type="tel" class="mt-1 w-full" :value="old('phone', $user['phone'] ?? '')" required />
                                <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="email" value="Email Address *" />
                                {{-- Email stays read-only: it is the verified school email. --}}
                                <x-text-input id="email" name="email" type="email" readonly class="mt-1 w-full bg-gray-50 cursor-not-allowed" :value="old('email', $user['email'] ?? '')" required />
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="campus" value="Campus *" />
                                <div class="mt-1">
                                    <x-ui.select id="campus" name="campus" placeholder="Select campus" required :error="$errors->has('campus')">
                                        <option value="Annex" @selected(old('campus', $user['campus'] ?? 'Annex') === 'Annex')>Annex</option>
                                        <option value="Main" @selected(old('campus', $user['campus'] ?? '') === 'Main')>Main</option>
                                    </x-ui.select>
                                </div>
                                <x-input-error :messages="$errors->get('campus')" class="mt-2" />
                            </div>
                            <p class="sm:col-span-2 text-xs text-gray-500">Hand-off: campus meet-up at a safe zone (no shipping). Pick the spot and time below.</p>
                        </div>
                    @endif
                </x-checkout.step-card>
                </div>

                {{-- ============ Card 2: Order Summary (collapsible) ============ --}}
                {{-- order-2 on mobile (between Shipping and Payment); sticky right column on lg, capped to the visible area. --}}
                {{-- flex-col so the header and totals stay pinned while the item list scrolls inside. --}}
                <div class="order-2 lg:col-start-3 lg:row-start-1 lg:row-span-3 self-start lg:sticky lg:top-24 lg:max-h-[calc(100vh-11rem)] bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden flex flex-col">
                    {{-- Header: always shows item count and total; total visible on mobile too. Site header is h-20, so lg:top-24 leaves a 16px gap. --}}
                    <button type="button" @click="isSummaryOpen = !isSummaryOpen" :aria-expanded="isSummaryOpen"
                            aria-label="Toggle order summary"
                            class="shrink-0 w-full flex items-center justify-between gap-3 p-5 sm:p-6 min-h-[44px] bg-gray-50/50 border-b border-gray-100 hover:bg-gray-100 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-brand">
                        <span class="text-sm font-bold text-gray-900 truncate">Order Summary <span class="text-gray-400 font-semibold" x-text="'(' + visibleCount + ')'"></span></span>
                        <span class="flex items-center gap-3 shrink-0">
                            <span class="text-sm font-black text-gray-900">₱<span x-text="format(total)"></span></span>
                            <svg class="w-5 h-5 text-gray-500 transition-transform duration-200 motion-reduce:transition-none" :class="isSummaryOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </span>
                    </button>

                    {{-- x-cloak hides the panel until Alpine boots; x-collapse animates its height (@alpinejs/collapse). --}}
                    <div x-show="isSummaryOpen" x-cloak x-collapse.duration.250ms
                         class="p-5 sm:p-6 lg:flex-1 lg:min-h-0 flex flex-col gap-4">
                        @if (collect($order['items'])->groupBy('seller_name')->count() > 1)
                            <p class="shrink-0 text-[11px] text-gray-500 bg-gray-50 border border-gray-100 rounded-lg px-3 py-2">Orders from different sellers may be handled as separate transactions.</p>
                        @endif

                        {{-- Scrollable item list; Subtotal..Total stay pinned below it. --}}
                        <div class="overflow-y-auto min-h-0 max-h-96 lg:max-h-none lg:flex-1 px-1 -mx-1">

                        {{-- Empty state once every line is removed. --}}
                        <div x-show="allRemoved" x-cloak class="py-6 text-center">
                            <p class="text-sm font-semibold text-gray-900">Your order is empty</p>
                            <a href="{{ route('cart.index') }}" class="mt-2 inline-block text-sm font-bold text-brand hover:underline">Back to Cart</a>
                        </div>

                        {{-- Rows are rendered with Blade @foreach so Blade components are reused; Alpine state is keyed by item id. --}}
                        @foreach (collect($order['items'])->groupBy('seller_name') as $sellerName => $sellerItems)
                            {{-- Hide the whole seller group when all of its lines are removed. --}}
                            <div x-show="[{{ $sellerItems->pluck('id')->implode(',') }}].some(id => !removed[id])" x-cloak
                                 x-transition:leave="transition ease-in duration-200 motion-reduce:transition-none"
                                 x-transition:leave-start="opacity-100"
                                 x-transition:leave-end="opacity-0">
                                {{-- Seller header --}}
                                <div class="flex items-center gap-2 px-3 py-2 rounded-lg bg-brand/5 border border-brand/10 mb-2">
                                    <svg class="w-4 h-4 text-brand shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 10l1.5-6h13L20 10M4 10h16M4 10v9a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-9M9.5 20v-5h5v5"/></svg>
                                    <span class="truncate text-xs font-bold text-gray-900">{{ $sellerName }}</span>
                                    <span class="ml-auto shrink-0 text-[11px] font-semibold text-gray-500">Subtotal: <span class="text-gray-900" x-text="'₱' + format(sellerSubtotal([{{ $sellerItems->pluck('id')->implode(',') }}]))"></span></span>
                                </div>

                                <ul class="divide-y divide-gray-100">
                                    @foreach ($sellerItems as $item)
                                        @php $itemId = (int) $item['id']; @endphp
                                        <li x-show="!removed[{{ $itemId }}]" x-cloak
                                            x-transition:leave="transition ease-in duration-200 motion-reduce:transition-none"
                                            x-transition:leave-start="opacity-100"
                                            x-transition:leave-end="opacity-0"
                                            class="relative flex items-start gap-3 py-2 pr-11">
                                            {{-- Image with placeholder fallback; links to the product page in a new tab so this page keeps its state. --}}
                                            @if (!empty($item['url']))
                                                <a href="{{ $item['url'] }}" target="_blank" rel="noopener"
                                                   aria-label="View {{ $item['name'] }} product page"
                                                   class="group/img relative shrink-0 block w-16 h-16 rounded-lg overflow-hidden bg-gray-100 ring-inset transition-shadow duration-200 motion-reduce:transition-none hover:ring-2 hover:ring-brand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-brand">
                                                    <img src="{{ $item['image'] ?? '/images/placeholder.svg' }}"
                                                         alt="{{ $item['name'] }}"
                                                         width="64" height="64" loading="lazy" decoding="async"
                                                         onerror="this.onerror=null;this.src='/images/placeholder.svg'"
                                                         class="w-16 h-16 object-cover transition-transform duration-300 motion-reduce:transform-none group-hover/img:scale-105">
                                                    <span class="absolute inset-x-0 bottom-0 bg-gray-900/60 text-white text-[10px] font-semibold text-center py-0.5 opacity-0 group-hover/img:opacity-100 group-focus-visible/img:opacity-100 transition-opacity duration-200 motion-reduce:transition-none" aria-hidden="true">View product</span>
                                                </a>
                                            @else
                                                <img src="{{ $item['image'] ?? '/images/placeholder.svg' }}"
                                                     alt="{{ $item['name'] }}"
                                                     width="64" height="64" loading="lazy" decoding="async"
                                                     onerror="this.onerror=null;this.src='/images/placeholder.svg'"
                                                     class="w-16 h-16 rounded-lg object-cover bg-gray-100 shrink-0">
                                            @endif
                                            <div class="flex-1 min-w-0">
                                                @if (!empty($item['url']))
                                                    <a href="{{ $item['url'] }}" target="_blank" rel="noopener"
                                                       class="block text-xs font-bold text-gray-900 line-clamp-2 leading-snug hover:text-brand transition-colors duration-200 motion-reduce:transition-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand rounded">{{ $item['name'] }}</a>
                                                @else
                                                    <p class="text-xs font-bold text-gray-900 line-clamp-2 leading-snug">{{ $item['name'] }}</p>
                                                @endif
                                                <p class="text-[10px] text-gray-500 mt-0.5">@if (!empty($item['variation'])){{ $item['variation'] }} &middot; @endif₱{{ number_format($item['price'], 2) }}</p>
                                                {{-- Quantity stepper and line total on one line. --}}
                                                <div class="mt-1.5 flex items-center justify-between gap-2">
                                                    <x-ui.quantity-stepper :model="'qty[' . $itemId . ']'" :min="1" :max="$item['stock'] ?? null" />
                                                    <span class="text-xs font-bold text-gray-900 whitespace-nowrap">₱<span x-text="format({{ (float) $item['price'] }} * (Number(qty[{{ $itemId }}]) || 0))"></span></span>
                                                </div>
                                                @if (!empty($item['stock']))
                                                    {{-- Stock-limit hint, shown when the stepper hits the max. --}}
                                                    <p x-show="Number(qty[{{ $itemId }}]) >= {{ (int) $item['stock'] }}" x-cloak class="mt-1 text-[10px] font-medium text-gray-500">Only {{ (int) $item['stock'] }} in stock — that's the limit.</p>
                                                @endif
                                            </div>
                                            {{-- × remove button pinned to the top-right of the row. --}}
                                            <button type="button" @click="removed[{{ $itemId }}] = true"
                                                    aria-label="Remove {{ $item['name'] }}"
                                                    class="absolute top-2 right-0 p-2 min-w-[44px] min-h-[44px] flex items-center justify-center text-gray-400 hover:text-red-500 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand rounded-lg">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            </button>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                        </div>{{-- /scrollable item list --}}

                        {{-- Totals: all computed in Alpine, nothing hardcoded. Pinned below the scroll area. --}}
                        <div class="shrink-0 pt-4 border-t border-gray-100 space-y-2" x-show="!allRemoved" x-cloak>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Subtotal</span>
                                <span class="font-medium transition-colors duration-500 motion-reduce:transition-none" :class="flashSubtotal ? 'text-brand' : 'text-gray-900'">₱<span x-text="format(subtotal)"></span></span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Hand-off</span>
                                <span class="font-medium text-green-700">Free campus meet-up</span>
                            </div>
                            @if ($order['gc_discount'] > 0)
                                <div class="flex justify-between text-sm text-brand">
                                    <span class="font-medium">Promo code{{ $order['voucher_code'] ? ' '.$order['voucher_code'] : '' }}</span>
                                    <span class="font-bold">-₱<span x-text="format(discount)"></span></span>
                                </div>
                            @endif
                            <div class="flex justify-between items-center pt-3 border-t border-gray-100">
                                <span class="font-bold text-gray-900">Total</span>
                                <span class="text-xl font-black transition-colors duration-500 motion-reduce:transition-none" :class="flashTotal ? 'text-brand' : 'text-gray-900'">₱<span x-text="format(total)"></span></span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ============ Card 3: Payment Mode ============ --}}
                <div class="order-3 lg:col-span-2 lg:col-start-1 lg:row-start-2 self-start">
                <x-checkout.step-card :number="2" title="Payment Mode">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3" role="radiogroup" aria-label="Payment mode">
                        {{-- Real radio inputs inside labels; the selected option shows a brand-filled dot (peer is a direct sibling of the circle). --}}
                        @foreach ($paymentOptions as $index => $option)
                            <label class="relative flex items-center gap-3 p-4 min-h-[44px] rounded-xl border-2 transition-all duration-200 motion-reduce:transition-none cursor-pointer
                                          border-gray-200 bg-white hover:border-gray-300 has-[:checked]:border-brand has-[:checked]:bg-brand/10
                                          has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-brand has-[:focus-visible]:ring-offset-2">
                                <input type="radio" name="payment_mode" value="{{ $option['value'] }}"
                                       class="sr-only peer"
                                       @checked($index === 0)
                                       @change="payment = $event.target.value">
                                {{-- Direct sibling of the peer input, so peer-checked: applies. Thick border renders the filled dot. --}}
                                <span class="w-5 h-5 shrink-0 rounded-full border-2 border-gray-300 peer-checked:border-brand peer-checked:border-[6px] transition-all duration-150" aria-hidden="true"></span>
                                <span class="text-sm font-semibold text-gray-700">{{ $option['label'] }}</span>
                            </label>
                        @endforeach
                    </div>
                    <x-input-error :messages="$errors->get('payment_mode')" class="mt-2" />
                    {{-- Cash instruction, shown only while Cash on Meet-up is selected. --}}
                    <p x-show="payment === 'cash'" x-cloak role="status" class="mt-3 text-xs text-gray-600 bg-brand/5 border border-brand/10 rounded-lg px-3 py-2">Pay in cash when you meet the seller. Nothing is charged now.</p>
                    {{-- GCash instruction, shown only while GCash is selected. --}}
                    <p x-show="payment === 'gcash'" x-cloak role="status" class="mt-3 text-xs text-gray-600 bg-brand/5 border border-brand/10 rounded-lg px-3 py-2">After placing the order, the seller's GCash name and number appear in Profile &gt; My Purchases. Send the payment there; the seller confirms it before the meet-up.</p>
                </x-checkout.step-card>
                </div>

                {{-- ============ Card 4: Meet Up Location ============ --}}
                <div class="order-4 lg:col-span-2 lg:col-start-1 lg:row-start-3 self-start">
                <x-checkout.step-card :number="3" title="Meet-up Place and Time">
                    <x-input-label for="meetup_location" value="Select a campus meet-up spot" />
                    {{-- @change keeps meetupIndex in sync with the chosen spot (value submitted is the spot name). --}}
                    <div class="mt-1">
                        <x-ui.select id="meetup_location" name="meetup_location" @change="onMeetupChanged($event)" placeholder="Select a meet-up spot" :error="$errors->has('meetup_location')">
                            @foreach ($meetupSpots as $index => $spot)
                                <option value="{{ $spot['name'] }}" @selected($index === 0)>{{ $spot['name'] }}</option>
                            @endforeach
                        </x-ui.select>
                    </div>
                    <x-input-error :messages="$errors->get('meetup_location')" class="mt-2" />

                    {{-- Map: same Google Maps embed pattern as the product listing form (satellite, no API key). --}}
                    {{-- Spots with no name fall back to the gray pin placeholder. --}}
                    <div x-show="hasMap" x-cloak class="mt-4 h-40 sm:h-56 w-full rounded-xl border border-gray-200 overflow-hidden transition-opacity duration-200 motion-reduce:transition-none" :class="mapVisible ? 'opacity-100' : 'opacity-0'">
                        <iframe :src="embedUrl()"
                                title="Meet-up location map"
                                class="w-full h-full border-0"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                allowfullscreen
                                @load="mapVisible = true"></iframe>
                    </div>
                    <div x-show="!hasMap" x-cloak class="mt-4 h-40 sm:h-56 w-full rounded-xl bg-gray-100 border border-gray-200 flex flex-col items-center justify-center text-center px-4 py-3 relative overflow-hidden">
                        <div class="w-10 h-10 rounded-full bg-brand text-white flex items-center justify-center mb-2" aria-hidden="true">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg>
                        </div>
                        <p class="text-xs sm:text-sm font-bold text-gray-700" x-text="selectedSpot.name"></p>
                        <p class="text-[11px] text-gray-400 mt-1" x-text="selectedSpot.address_text"></p>
                    </div>

                    <div class="mt-3 flex justify-end">
                        <a :href="'https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(selectedSpot.name)"
                           target="_blank" rel="noopener"
                           class="inline-flex items-center gap-1 text-xs font-bold text-brand hover:underline hover:-translate-y-0.5 active:scale-95 btn-lift focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand rounded">
                            Open in Maps
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        </a>
                    </div>

                    {{-- Preferred meet-up time -> meetup_details.scheduled_at (MeetupService). The seller confirms or reschedules it. --}}
                    <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="meetup_date" value="Preferred date" />
                            <input id="meetup_date" name="meetup_date" type="date" value="{{ old('meetup_date', now()->addDay()->toDateString()) }}"
                                   min="{{ now()->toDateString() }}" max="{{ now()->addDays($meetupDays)->toDateString() }}"
                                   class="mt-1 w-full min-h-[44px] rounded-lg border-gray-300 text-sm focus:border-brand focus:ring-brand">
                            <x-input-error :messages="$errors->get('meetup_date')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="meetup_time" value="Preferred time" />
                            <select id="meetup_time" name="meetup_time" class="mt-1 w-full min-h-[44px] rounded-lg border-gray-300 text-sm focus:border-brand focus:ring-brand">
                                @foreach ($meetupSlots as $value => $label)
                                    <option value="{{ $value }}" @selected(old('meetup_time', '10:00') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('meetup_time')" class="mt-2" />
                        </div>
                        <div class="sm:col-span-2">
                            <x-input-label for="meetup_notes" value="Note for the seller (optional)" />
                            <textarea id="meetup_notes" name="meetup_notes" rows="2" maxlength="500" placeholder="e.g. I'll wear a blue CCS shirt; I'm free after 3 PM"
                                      class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-brand focus:ring-brand">{{ old('meetup_notes') }}</textarea>
                            <x-input-error :messages="$errors->get('meetup_notes')" class="mt-2" />
                        </div>
                        <p class="sm:col-span-2 text-xs text-gray-500">Meet-ups happen on campus between {{ \Illuminate\Support\Arr::first($meetupSlots) }} and {{ \Illuminate\Support\Arr::last($meetupSlots) }}. The seller confirms the time, and either of you can reschedule from your orders page.</p>
                    </div>
                </x-checkout.step-card>
                </div>

                {{-- ============ Sticky bottom bar ============ --}}
                <x-ui.sticky-action-bar>
                    <div class="flex items-center justify-between w-full gap-4">
                        {{-- Total on the left; hidden on very small screens to avoid crowding. --}}
                        <div class="hidden sm:block text-sm font-medium text-white">
                            Total to pay:
                            <span class="font-bold text-lg ml-1">₱<span x-text="format(total)"></span></span>
                        </div>
                        {{-- Server validation belongs to the backend lead; disabling here only prevents a double submit. --}}
                        <button type="submit"
                                :disabled="placing" :aria-busy="placing"
                                class="inline-flex items-center justify-center w-full sm:w-auto min-h-[44px] px-10 py-3 bg-white text-brand rounded-xl font-black uppercase tracking-widest card-lift shadow-sm hover:shadow-md disabled:opacity-75 disabled:cursor-not-allowed disabled:hover:translate-y-0 disabled:hover:shadow-sm disabled:active:scale-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-brand">
                            <span x-show="!placing">PLACE TO ORDER</span>
                            <span x-show="placing" x-cloak>Placing order...</span>
                        </button>
                    </div>
                </x-ui.sticky-action-bar>
            </form>
            @endif
        </div>
    </div>
</x-main-layout>

