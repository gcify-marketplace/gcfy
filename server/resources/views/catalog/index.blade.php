{{--
    SAMPLE PAGE: use this as the template for new pages.
    1. Wrap everything in the layout:  <x-main-layout> ... </x-main-layout>
    2. Build the page from small components (<x-ui.button>, <x-product-listing.listing-card>)
    3. Use Tailwind classes for style and Alpine (x-data) for small interactions
--}}
<x-main-layout>
    {{-- Sample data. Later the controller will send real listings in $listings. --}}
    @php
        $listings = [
            ['title' => 'Casio FX-991ES Calculator', 'price' => 450, 'condition' => 'Good', 'seller' => 'Maria', 'category' => 'Electronics'],
            ['title' => 'Nursing Textbook Bundle', 'price' => 1200, 'condition' => 'Like new', 'seller' => 'Jose', 'category' => 'Secondhand'],
            ['title' => 'Poster Design (digital)', 'price' => 150, 'condition' => 'Digital', 'seller' => 'Ana', 'category' => 'Services'],
            ['title' => 'Arduino Starter Kit', 'price' => 900, 'condition' => 'Good', 'seller' => 'Paolo', 'category' => 'Electronics'],
            ['title' => 'GC Org Shirt', 'price' => 350, 'condition' => 'New', 'seller' => 'GC Store', 'category' => 'Partner vendor'],
            ['title' => 'Thesis Formatting Help', 'price' => 300, 'condition' => 'Service', 'seller' => 'Liza', 'category' => 'Services'],
        ];
        $categories = ['All', 'Secondhand', 'Electronics', 'Services', 'Partner vendor'];
    @endphp

    {{-- x-data keeps the selected category. This is plain Alpine, no backend needed. --}}
    <section class="max-w-7xl mx-auto px-4 py-8" x-data="{ category: 'All' }">
        <h1 class="text-2xl font-bold text-gray-900">Catalog</h1>

        {{-- Category filter buttons --}}
        <div class="mt-4 flex flex-wrap gap-2">
            @foreach ($categories as $name)
                <button type="button" @click="category = '{{ $name }}'"
                    :class="category === '{{ $name }}' ? 'bg-brand text-white' : 'bg-white text-gray-700'"
                    class="px-3 py-1 rounded-full text-sm border border-gray-300">
                    {{ $name }}
                </button>
            @endforeach
        </div>

        {{-- Responsive grid: 1 column on phones, 2 on tablets, 3 on laptops --}}
        <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($listings as $listing)
                <div x-show="category === 'All' || category === '{{ $listing['category'] }}'">
                    <x-product-listing.listing-card :listing="$listing" />
                </div>
            @endforeach
        </div>
    </section>
</x-main-layout>
