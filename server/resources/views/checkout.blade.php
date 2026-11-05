@php
    // Dummy Order Data - Data Contract
    $order = [
        'items' => [
            ['id' => 1, 'name' => 'Buds 2 Pro TWS', 'variation' => 'Black', 'price' => 120.00, 'qty' => 1, 'image' => '/images/productList/product-card/buds.jpg'],
            ['id' => 2, 'name' => 'Premium Notebook', 'variation' => 'Ivory', 'price' => 45.00, 'qty' => 2, 'image' => '/images/productList/product-card/notebook.jpg'],
        ],
        'shipping_fee_pickup' => 0.00,
        'shipping_fee_courier' => 20.00,
        'gc_discount' => 10.00,
        'free_shipping_threshold' => 500.00,
    ];

    $meetup = [
        'name' => 'Gordon College-Annex Building Entrance',
        'address_text' => 'Annex Bldg, GC Campus, Olongapo City',
        'maps_query' => 'Gordon College Annex Building Entrance Olongapo City',
    ];

    $courierEnabled = true; // Toggle to disable courier option globally
@endphp

<x-main-layout>
    <div class="min-h-screen bg-gray-50 pb-24"
         x-data="{
            delivery: 'pickup',
            payment: 'cod',
            isSummaryOpen: true,
            items: {{ json_encode($order['items']) }},
            shippingPickup: {{ $order['shipping_fee_pickup'] }},
            shippingCourier: {{ $order['shipping_fee_courier'] }},
            discount: {{ $order['gc_discount'] }},

            get shippingFee() {
                return this.delivery === 'pickup' ? this.shippingPickup : this.shippingCourier;
            },

            get subtotal() {
                return this.items.reduce((sum, item) => sum + (item.price * item.qty), 0);
            },

            get total() {
                return (this.subtotal + this.shippingFee) - this.discount;
            }
         }">

        <div class="max-w-7xl mx-auto px-4 py-8">
            {{-- Header --}}
            <div class="flex items-center gap-4 mb-8">
                <a href="{{ route('cart.index') }}" class="p-2 rounded-full hover:bg-gray-200 transition-colors text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Checkout</h1>
                    <p class="text-sm text-gray-500">Complete your order and get ready to enjoy!</p>
                </div>
            </div>

            {{-- Main Layout: 2 Columns on LG+ --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                {{-- Left Column: Form (2/3) --}}
                <form method="POST" action="#" class="lg:col-span-2 space-y-6">
                    @csrf {{-- backend lead: set action to the checkout store route --}}

                    {{-- Step 1: Shipping --}}
                    <x-checkout.step-card :number="1" title="Shipping Information">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div class="sm:col-span-2">
                                <x-input-label for="username" value="Full Name *" />
                                <x-text-input id="username" name="username" type="text"
                                    value="{{ auth()->user()->name ?? '' }}"
                                    class="w-full" required />
                                <x-input-error :messages="$errors->get('username')" class="mt-2" />
                            </div>

                            <div class="flex flex-col gap-4 sm:col-span-1">
                                <x-input-label for="phone" value="Phone Number *" />
                                <x-text-input id="phone" name="phone" type="tel" class="w-full" required />
                                <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                            </div>

                            <div class="flex flex-col gap-4 sm:col-span-1">
                                <x-input-label for="email" value="Email Address *" />
                                <x-text-input id="email" name="email" type="email"
                                    value="{{ auth()->user()->email ?? '' }}"
                                    readonly class="bg-gray-50 cursor-not-allowed" required />
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>
                        </div>

                        <div class="mt-8">
                            <x-input-label value="Delivery Method *" class="mb-3" />
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <x-checkout.option-radio
                                    name="delivery_method" value="pickup" label="GC Campus Pickup"
                                    :checked="true"
                                    x-model="delivery"
                                    @click="delivery = 'pickup'"
                                />
                                @if($courierEnabled)
                                    <x-checkout.option-radio
                                        name="delivery_method" value="courier" label="Courier Delivery"
                                        x-model="delivery"
                                        @click="delivery = 'courier'"
                                    />
                                @endif
                            </div>
                        </div>

                        {{-- Conditional Fields: Campus Pickup --}}
                        <div x-show="delivery === 'pickup'" x-cloak class="mt-6 space-y-6 p-4 bg-gray-50 rounded-xl border border-gray-100">
                            <div class="flex items-center gap-3 mb-4">
                                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Meet-up Details</span>
                                <div class="h-px flex-1 bg-gray-200"></div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div class="sm:col-span-2">
                                    <x-input-label for="meetup_fullname" value="Full Name (for verification) *" />
                                    <x-text-input id="meetup_fullname" name="meetup_fullname" class="w-full" required />
                                </div>
                                <div class="sm:col-span-2">
                                    <x-input-label for="meetup_phone" value="Contact Phone *" />
                                    <x-text-input id="meetup_phone" name="meetup_phone" type="tel" class="w-full" required />
                                </div>
                                <div class="sm:col-span-2">
                                    <div class="flex items-center gap-4 mb-3">
                                        <x-input-label value="Pickup Location *" class="mb-0" />
                                        <div class="flex items-center gap-2 ml-auto">
                                            <span class="text-xs text-gray-500">School Premise</span>
                                            <input type="checkbox" name="meetup_outside" class="w-4 h-4 rounded border-gray-300 text-brand focus:ring-brand" x-model="meetupOutside">
                                            <span class="text-xs text-gray-500">Outside School</span>
                                        </div>
                                    </div>
                                    <x-text-input id="meetup_location" name="meetup_location"
                                        placeholder="Building, Floor, or Specific Landmark"
                                        class="w-full" required />
                                </div>
                            </div>
                        </div>

                        {{-- Conditional Fields: Courier --}}
                        <div x-show="delivery === 'courier'" x-cloak class="mt-6 space-y-6 p-4 bg-gray-50 rounded-xl border border-gray-100">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div class="sm:col-span-2">
                                    <x-input-label for="shipping_address" value="Complete Shipping Address *" />
                                    <x-text-input id="shipping_address" name="shipping_address" class="w-full" required />
                                </div>
                                <div>
                                    <x-input-label for="city" value="City *" />
                                    <select name="city" id="city" class="w-full rounded-lg border-gray-300 text-sm focus:ring-brand focus:border-brand">
                                        <option value="Olongapo">Olongapo City</option>
                                        <option value="Subic">Subic</option>
                                        <option value="Zambales">Other Zambales Area</option>
                                    </select>
                                </div>
                                <div>
                                    <x-input-label for="postal_code" value="Postal Code *" />
                                    <x-text-input id="postal_code" name="postal_code" class="w-full" required />
                                </div>
                            </div>
                        </div>
                    </x-checkout.step-card>

                    {{-- Step 2: Payment --}}
                    <x-checkout.step-card :number="2" title="Payment Method">
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <x-checkout.option-radio
                                name="payment_method" value="cod" label="Cash on Meet-up/Delivery"
                                :checked="true"
                                x-model="payment"
                                @click="payment = 'cod'"
                            />
                            <x-checkout.option-radio
                                name="payment_method" value="gcash" label="GCash"
                                hint="Instructions after order"
                                x-model="payment"
                                @click="payment = 'gcash'"
                            />
                            <x-checkout.option-radio
                                name="payment_method" value="card" label="Credit / Debit Card"
                                x-model="payment"
                                @click="payment = 'card'"
                            />
                        </div>
                    </x-checkout.step-card>
                </form>
            </div>

            {{-- Right Column: Summary (1/3) --}}
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <button @click="isSummaryOpen = !isSummaryOpen"
                            class="w-full flex items-center justify-between p-5 bg-gray-50 border-b border-gray-100 hover:bg-gray-100 transition-colors">
                        <span class="font-bold text-gray-900">Order Summary</span>
                        <svg class="w-5 h-5 transition-transform duration-200" :class="isSummaryOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>

                    <div x-show="isSummaryOpen" x-cloak class="p-5 space-y-4">
                        <div class="max-h-60 overflow-y-auto space-y-3 pr-2">
                            @foreach($order['items'] as $item)
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-lg bg-gray-100 overflow-hidden flex-shrink-0">
                                        <img src="{{ $item['image'] }}" class="w-full h-full object-cover">
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-xs font-bold text-gray-900 truncate">{{ $item['name'] }}</p>
                                        <p class="text-[10px] text-gray-500">{{ $item['variation'] }} x {{ $item['qty'] }}</p>
                                    </div>
                                    <span class="text-xs font-semibold text-gray-900">₱{{ number_format($item['price'] * $item['qty'], 2) }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="pt-4 border-t border-gray-100 space-y-2">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Subtotal</span>
                                <span class="font-medium text-gray-900">₱<span x-text="subtotal.toLocaleString('en-PH', {minimumFractionDigits: 2})"></span></span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Shipping Fee</span>
                                <span class="font-medium text-gray-900">₱<span x-text="shippingFee.toLocaleString('en-PH', {minimumFractionDigits: 2})"></span></span>
                            </div>
                            <div class="flex justify-between text-sm text-brand">
                                <span class="font-medium">GC Discount</span>
                                <span class="font-bold">-₱{{ number_format($order['gc_discount'], 2) }}</span>
                            </div>
                            <div class="flex justify-between items-center pt-3 border-t border-gray-100">
                                <span class="font-bold text-gray-900">Total</span>
                                <span class="text-xl font-black text-gray-900">₱<span x-text="total.toLocaleString('en-PH', {minimumFractionDigits: 2})"></span></span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Meetup Location Card (Pickup Only) --}}
                <div x-show="delivery === 'pickup'" x-cloak class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold text-gray-900">Meet Up Location</h3>
                        <a href="https://www.google.com/maps/search/{{ urlencode($meetup['maps_query']) }}"
                           target="_blank" rel="noopener"
                           class="text-xs font-bold text-brand hover:underline">Open in Maps →</a>
                    </div>
                    <div class="aspect-video max-h-48 bg-gray-100 rounded-xl border border-gray-200 flex flex-col items-center justify-center text-center p-4 relative overflow-hidden">
                        <div class="w-8 h-8 rounded-full bg-brand text-white flex items-center justify-center mb-2 z-10">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg>
                        </div>
                        <span class="text-xs font-bold text-gray-600 z-10">{{ $meetup['name'] }}</span>
                        {{-- Simple map-like pattern placeholder --}}
                        <div class="absolute inset-0 opacity-20 pointer-events-none" style="background-image: radial-gradient(#cbd5e1 1px, transparent 1px); background-size: 20px 20px;"></div>
                    </div>
                    <p class="text-[11px] text-gray-400 text-center italic">{{ $meetup['address_text'] }}</p>
                </div>
            </div>
        </div>

        {{-- Sticky Bottom Bar --}}
        <x-ui.sticky-action-bar>
            <div class="flex items-center justify-between w-full">
                <div class="hidden sm:block text-sm font-medium">
                    Total to pay: <span class="font-bold text-lg ml-1">₱<span x-text="total.toLocaleString('en-PH', {minimumFractionDigits: 2})"></span></span>
                </div>
                <button type="submit"
                        class="w-full sm:w-auto px-10 py-3 bg-white text-brand rounded-xl font-black uppercase tracking-widest hover:bg-gray-50 transition-all duration-200 shadow-sm">
                    PLACE TO ORDER
                </button>
            </div>
        </x-ui.sticky-action-bar>
    </div>
</x-main-layout>
