@php
    // Dummy Cart Data - Data Contract
    $cartItems = [
        ['id' => 1, 'name' => 'Buds 2 Pro TWS', 'variation' => 'Black', 'shop' => 'Daniel Nacionales', 'price' => 120.00, 'qty' => 1, 'stock' => 5, 'image' => '/images/productList/product-card/buds.jpg', 'url' => '#'],
        ['id' => 2, 'name' => 'Premium Notebook', 'variation' => 'Ivory Paper', 'shop' => 'EduStore Hub', 'price' => 45.00, 'qty' => 2, 'stock' => 10, 'image' => '/images/productList/product-card/notebook.jpg', 'url' => '#'],
        ['id' => 3, 'name' => 'School Blazer', 'variation' => 'Medium', 'shop' => 'Uniform Center', 'price' => 850.00, 'qty' => 1, 'stock' => 3, 'image' => '/images/productList/product-card/blazer.jpg', 'url' => '#'],
    ];
    $freeShippingThreshold = 500.00;
@endphp

<x-main-layout>
    <div class="min-h-screen bg-gray-50 pb-24"
         x-data="{
            items: {{ json_encode($cartItems) }},
            qty: {{ json_encode(collect($cartItems)->pluck('qty', 'id')) }},
            selected: {{ json_encode(collect($cartItems)->mapWithKeys(fn($i) => [$i['id'] => false])) }},
            removed: {{ json_encode(collect($cartItems)->mapWithKeys(fn($i) => [$i['id'] => false])) }},
            liked: {{ json_encode(collect($cartItems)->mapWithKeys(fn($i) => [$i['id'] => false])) }},
            editing: false,
            threshold: {{ $freeShippingThreshold }},

            get subtotal() {
                return Object.keys(this.qty)
                    .filter(id => !this.removed[id] && this.selected[id])
                    .reduce((sum, id) => sum + (this.qty[id] * this.getItemPrice(id)), 0);
            },

            get selectedCount() {
                return Object.values(this.selected).filter(v => v && !this.removed[Object.keys(this.selected).find(k => this.selected[k] === v)]).length; // simplified for example
            },

            get allSelected() {
                return Object.keys(this.selected).every(id => this.selected[id] || this.removed[id]);
            },

            toggleAll() {
                const state = !this.allSelected;
                Object.keys(this.selected).forEach(id => {
                    if(!this.removed[id]) this.selected[id] = state;
                });
            },

            getItemPrice(id) {
                const item = this.items.find(i => i.id == id);
                return item ? item.price : 0;
            }
         }">

        <div class="max-w-3xl mx-auto px-4 py-8">
            {{-- Header --}}
            <div class="flex items-center gap-4 mb-8">
                <a href="{{ route('products.index') }}" class="p-2 rounded-full hover:bg-gray-200 transition-colors text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Shopping Cart</h1>
                    <p class="text-sm text-gray-500">Good finds, Better choices</p>
                </div>
            </div>

            {{-- Cart State Check --}}
            <template x-if="Object.values(removed).filter(v => !v).length === 0">
                <div class="flex flex-col items-center justify-center py-20 text-center space-y-6">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center text-gray-300">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">Your cart is empty</h2>
                        <p class="text-gray-500 max-w-xs mx-auto mt-2">Looks like you haven't added anything to your cart yet.</p>
                    </div>
                    <a href="{{ route('products.index') }}" class="px-6 py-3 bg-brand text-white rounded-xl font-bold hover:opacity-90 transition">Browse Products</a>
                </div>
            </template>

            <template x-if="Object.values(removed).filter(v => !v).length > 0">
                <div class="space-y-6">
                    {{-- Item List Card --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        {{-- Top Bar --}}
                        <div class="flex items-center justify-between p-4 border-b border-gray-100 bg-gray-50/50">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" x-model="allSelected" @change="toggleAll()" class="w-4 h-4 rounded border-gray-300 text-brand focus:ring-brand">
                                <span class="text-sm font-medium text-gray-700">Select All</span>
                            </label>
                            <button @click="editing = !editing" class="flex items-center gap-1 text-sm font-medium text-brand hover:text-brand-dark transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.538 3.538M9 11l3 3m-3-3l3-3m-6-6l12 12"/></svg>
                                <span x-text="editing ? 'Done' : 'Edit'"></span>
                            </button>
                        </div>

                        {{-- Items --}}
                        <div class="divide-y divide-gray-50">
                            @foreach($cartItems as $item)
                                <x-cart.cart-item :item="$item" />
                            @endforeach
                        </div>

                        {{-- Edit Mode Footer --}}
                        <div x-show="editing" x-cloak class="p-4 bg-brand/5 border-t border-brand/10 flex justify-end">
                            <button @click="Object.keys(selected).forEach(id => { if(selected[id]) removed[id] = true })" class="px-4 py-2 bg-red-500 text-white text-xs font-bold rounded-lg hover:bg-red-600 transition">
                                Delete Selected
                            </button>
                        </div>
                    </div>

                    {{-- Free Shipping Banner --}}
                    <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-brand/10 text-brand flex items-center justify-center">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M8 16.5V13.5H4v-3h4V5.5L10 9l4-3.5V10.5h4v3h-4v3l-4-3-4 3z"/></svg>
                            </div>
                            <p class="text-sm text-gray-600">
                                <span x-show="subtotal < threshold">Add ₱<span x-text="(threshold - subtotal).toLocaleString('en-PH', {minimumFractionDigits: 2})"></span> more for free shipping!</span>
                                <span x-show="subtotal >= threshold" class="text-brand font-bold">You've got free shipping! 🚚</span>
                            </p>
                        </div>
                        <a href="{{ route('products.index') }}" class="text-xs font-bold text-brand hover:underline">View more details</a>
                    </div>

                    {{-- Suggestions --}}
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3.172 a4 4 0 013.172-4h10.5a4 4 0 013.172 4v10a4 4 0 01-4 4h-10a4 4 0 01-4-4V4z" clip-rule="evenodd"/></svg>
                                <h2 class="text-lg font-bold text-gray-900">You May Also Like</h2>
                            </div>
                            <a href="{{ route('products.index') }}" class="text-sm font-medium text-brand hover:underline">View More →</a>
                        </div>
                        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                            @foreach([1,2,3,4] as $i)
                                <x-cart.suggestion-card :image="'/images/productList/product-card/buds.jpg'" :name="'Suggested Item '.$i" :price="150.00" />
                            @endforeach
                        </div>
                    </div>
                </div>
            </template>

            {{-- Sticky Bottom Bar --}}
            <x-ui.sticky-action-bar>
                <div class="flex items-center justify-between w-full">
                    <div class="text-sm font-medium">
                        Selected (<span x-text="selectedCount"></span>) · Total <span class="font-bold text-lg">₱<span x-text="subtotal.toLocaleString('en-PH', {minimumFractionDigits: 2})"></span></span>
                    </div>
                    <a href="{{ route('checkout.index') }}"
                       :class="selectedCount === 0 ? 'opacity-50 cursor-not-allowed' : 'hover:bg-white/10'"
                       :aria-disabled="selectedCount === 0"
                       class="px-8 py-3 bg-white text-brand rounded-xl font-bold transition-all duration-200">
                        Check Out
                    </a>
                </div>
            </x-ui.sticky-action-bar>
        </div>
    </div>
</x-main-layout>
