@php
    // Define the shared product data in one place to ensure consistency
    // In a real app, this would come from a Controller/Database
    $products = [
        1 => [
            'name' => 'Buds 2 Pro TWS Bluetooth 5.4',
            'description' => 'Wireless Smart Earphone Touch Control Noise Reduction Wireless',
            'tag' => 'Tech Items',
            'rating' => 4.3,
            'price' => 120.00,
            'seller' => 'Daniel Nacionales',
            'seller_title' => 'College of Computer Studies',
            'seller_reviews' => 12,
            'availability' => 'In Stock',
            'qty_sold' => '500 Sold',
            'rating_qty' => '145 Ratings',
            'posted_date' => 'October 18, 2026',
            'image' => '/images/productList/product-card/buds.jpg',
            'thumbnails' => ['Thumb 1', 'Thumb 2', 'Thumb 3', 'Thumb 4', 'Thumb 5'],
        ],
        2 => [
            'name' => 'Premium Hardbound Notebook',
            'description' => 'A5 size, 160gsm ivory paper, perfect for journaling and sketching.',
            'tag' => 'School Supplies',
            'rating' => 4.8,
            'price' => 45.00,
            'seller' => 'EduStore Hub',
            'seller_title' => 'Business Administration',
            'seller_reviews' => 85,
            'availability' => 'Limited Stock',
            'qty_sold' => '1.2k Sold',
            'rating_qty' => '320 Ratings',
            'posted_date' => 'October 10, 2026',
            'image' => '/images/productList/product-card/notebook.jpg',
            'thumbnails' => ['Thumb 1', 'Thumb 2', 'Thumb 3', 'Thumb 4', 'Thumb 5'],
        ],
        3 => [
            'name' => 'Official School Blazer',
            'description' => 'Tailored fit, breathable fabric, available in all standard sizes.',
            'tag' => 'School Uniform',
            'rating' => 4.0,
            'price' => 850.00,
            'seller' => 'Uniform Center',
            'seller_title' => 'Tailoring Specialist',
            'seller_reviews' => 42,
            'availability' => 'In Stock',
            'qty_sold' => '300 Sold',
            'rating_qty' => '90 Ratings',
            'posted_date' => 'September 20, 2026',
            'image' => '/images/productList/product-card/blazer.jpg',
            'thumbnails' => ['Thumb 1', 'Thumb 2', 'Thumb 3', 'Thumb 4', 'Thumb 5'],
        ],
        4 => [
            'name' => 'Advanced Organic Chemistry',
            'description' => 'Comprehensive textbook for undergraduate studies, 2024 edition.',
            'tag' => 'School Books',
            'rating' => 4.5,
            'price' => 1200.00,
            'seller' => 'Bookish Corner',
            'seller_title' => 'Academic Bookstore',
            'seller_reviews' => 110,
            'availability' => 'In Stock',
            'qty_sold' => '150 Sold',
            'rating_qty' => '60 Ratings',
            'posted_date' => 'October 1, 2026',
            'image' => '/images/productList/product-card/chemistry.jpg',
            'thumbnails' => ['Thumb 1', 'Thumb 2', 'Thumb 3', 'Thumb 4', 'Thumb 5'],
        ],
        5 => [
            'name' => 'Mechanical Pencil Set',
            'description' => 'Set of 3 professional pencils with replacement lead refills.',
            'tag' => 'School Supplies',
            'rating' => 4.2,
            'price' => 25.00,
            'seller' => 'EduStore Hub',
            'seller_title' => 'Business Administration',
            'seller_reviews' => 85,
            'availability' => 'In Stock',
            'qty_sold' => '2k Sold',
            'rating_qty' => '410 Ratings',
            'posted_date' => 'October 12, 2026',
            'image' => '/images/productList/product-card/pencil.jpg',
            'thumbnails' => ['Thumb 1', 'Thumb 2', 'Thumb 3', 'Thumb 4', 'Thumb 5'],
        ],
        6 => [
            'name' => 'Wireless Optical Mouse',
            'description' => 'Ergonomic design, 1600 DPI, compatible with Windows and MacOS.',
            'tag' => 'Tech Items',
            'rating' => 3.9,
            'price' => 350.00,
            'seller' => 'Gadget World',
            'seller_title' => 'Electronics Expert',
            'seller_reviews' => 200,
            'availability' => 'Limited Stock',
            'qty_sold' => '800 Sold',
            'rating_qty' => '120 Ratings',
            'posted_date' => 'September 15, 2026',
            'image' => '/images/productList/product-card/mouse.jpg',
            'thumbnails' => ['Thumb 1', 'Thumb 2', 'Thumb 3', 'Thumb 4', 'Thumb 5'],
        ],
        7 => [
            'name' => 'White Laboratory Gown',
            'description' => 'High-quality cotton blend, knee-length, with two front pockets.',
            'tag' => 'School Uniform',
            'rating' => 4.7,
            'price' => 450.00,
            'seller' => 'Uniform Center',
            'seller_title' => 'Tailoring Specialist',
            'seller_reviews' => 42,
            'availability' => 'In Stock',
            'qty_sold' => '400 Sold',
            'rating_qty' => '110 Ratings',
            'posted_date' => 'October 15, 2026',
            'image' => '/images/productList/product-card/gown.jpg',
            'thumbnails' => ['Thumb 1', 'Thumb 2', 'Thumb 3', 'Thumb 4', 'Thumb 5'],
        ],
        8 => [
            'name' => 'Calculus Early Transcendentals',
            'description' => 'Standard engineering textbook, includes online access code.',
            'tag' => 'School Books',
            'rating' => 4.6,
            'price' => 1500.00,
            'seller' => 'Bookish Corner',
            'seller_title' => 'Academic Bookstore',
            'seller_reviews' => 110,
            'availability' => 'In Stock',
            'qty_sold' => '100 Sold',
            'rating_qty' => '40 Ratings',
            'posted_date' => 'August 1, 2026',
            'image' => '/images/productList/product-card/calculus.jpg',
            'thumbnails' => ['Thumb 1', 'Thumb 2', 'Thumb 3', 'Thumb 4', 'Thumb 5'],
        ],
        9 => [
            'name' => 'Portable Power Bank 10k',
            'description' => 'Fast charging, dual USB ports, slim design for portability.',
            'tag' => 'Tech Items',
            'rating' => 4.1,
            'price' => 600.00,
            'seller' => 'Gadget World',
            'seller_title' => 'Electronics Expert',
            'seller_reviews' => 200,
            'availability' => 'In Stock',
            'qty_sold' => '600 Sold',
            'rating_qty' => '180 Ratings',
            'posted_date' => 'October 18, 2026',
            'image' => '/images/productList/product-card/powerbank.jpg',
            'thumbnails' => ['Thumb 1', 'Thumb 2', 'Thumb 3', 'Thumb 4', 'Thumb 5'],
        ],
        10 => [
            'name' => 'Scientific Calculator FX-991',
            'description' => 'Advanced functions for engineering and science students.',
            'tag' => 'School Supplies',
            'rating' => 4.9,
            'price' => 1100.00,
            'seller' => 'EduStore Hub',
            'seller_title' => 'Business Administration',
            'seller_reviews' => 85,
            'availability' => 'In Stock',
            'qty_sold' => '1.2k Sold',
            'rating_qty' => '410 Ratings',
            'posted_date' => 'October 19, 2026',
            'image' => '/images/productList/product-card/calculator.jpg',
            'thumbnails' => ['Thumb 1', 'Thumb 2', 'Thumb 3', 'Thumb 4', 'Thumb 5'],
        ],
        11 => [
            'name' => 'Ergonomic Laptop Stand',
            'description' => 'Adjustable aluminum stand to prevent neck strain.',
            'tag' => 'Tech Items',
            'rating' => 4.4,
            'price' => 750.00,
            'seller' => 'Gadget World',
            'seller_title' => 'Electronics Expert',
            'seller_reviews' => 200,
            'availability' => 'In Stock',
            'qty_sold' => '800 Sold',
            'rating_qty' => '120 Ratings',
            'posted_date' => 'October 15, 2026',
            'image' => '/images/productList/product-card/stand.jpg',
            'thumbnails' => ['Thumb 1', 'Thumb 2', 'Thumb 3', 'Thumb 4', 'Thumb 5'],
        ],
        12 => [
            'name' => 'Architectural Drafting Set',
            'description' => 'Complete set including T-square, triangles, and compass.',
            'tag' => 'School Supplies',
            'rating' => 4.6,
            'price' => 1800.00,
            'seller' => 'EduStore Hub',
            'seller_title' => 'Business Administration',
            'seller_reviews' => 85,
            'availability' => 'In Stock',
            'qty_sold' => '2k Sold',
            'rating_qty' => '410 Ratings',
            'posted_date' => 'October 10, 2026',
            'image' => '/images/productList/product-card/drafting.jpg',
            'thumbnails' => ['Thumb 1', 'Thumb 2', 'Thumb 3', 'Thumb 4', 'Thumb 5'],
        ],
    ];

    // Get current product from route parameter
    $id = request()->route('id');
    $product = $products[$id] ?? $products[1];
@endphp
<x-main-layout>
    <x-products.page-banner />
    <div class="max-w-7xl mx-auto px-4 py-8">
        {{-- Breadcrumb with Home and Product List links --}}
        <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
            <a href="{{ route('home') }}" class="hover:text-brand transition">Home</a>
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ route('products.index') }}" class="hover:text-brand transition">Marketplace</a>
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="font-medium text-gray-900">{{ $product['name'] }}</span>
        </nav>

        {{-- Product Overview --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden p-6" x-data="{ activeThumb: 0, qty: 1 }">
            <div class="flex flex-col md:flex-row gap-8">
                <div class="w-full md:w-1/2 space-y-4">
                    <div class="aspect-square bg-gray-200 rounded-xl flex items-center justify-center relative overflow-hidden">
                        <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="w-full h-full object-cover">
                    </div>
                    <div class="flex gap-2 overflow-x-auto pb-2">
                        @foreach($product['thumbnails'] as $index => $thumb)
                            <button @click="activeThumb = {{ $index }}"
                                    :class="activeThumb === {{ $index }} ? 'ring-2 ring-brand border-transparent' : 'border-gray-200'"
                                    class="w-16 h-16 rounded-lg bg-gray-200 border flex-shrink-0 overflow-hidden transition">
                                <span class="text-[8px] text-gray-400 flex items-center justify-center h-full">{{ $thumb }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="w-full md:w-1/2 flex flex-col">
                    <h1 class="text-2xl font-bold text-gray-900 leading-tight mb-2">{{ $product['name'] }}</h1>
                    <div class="flex items-center gap-2 mb-4">
                        <span class="text-sm text-gray-500">Ratings: {{ $product['rating'] }}</span>
                        <div class="flex items-center gap-0.5">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-3 h-3 {{ $i <= floor($product['rating']) ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.462a1 1 0 00.95-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                        </div>
                    </div>
                    <p class="text-gray-600 text-sm mb-6 leading-relaxed">{{ $product['description'] }}</p>
                    <div class="flex flex-wrap gap-2 mb-6">
                        <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs font-medium rounded-full border border-gray-200">{{ $product['tag'] }}</span>
                        <span class="px-2 py-1 bg-brand/10 text-brand text-xs font-bold rounded-full">{{ $product['availability'] }}</span>
                    </div>
                    <div class="mt-auto">
                        <div class="text-2xl font-bold text-gray-900 mb-4">Price: &#8369;{{ number_format($product['price'], 2) }}</div>
                        <div class="flex items-center gap-4 mb-6">
                            <span class="text-sm font-medium text-gray-700">Quantity:</span>
                            <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden">
                                <button @click="qty > 1 ? qty-- : null" class="px-3 py-1 bg-gray-50 hover:bg-gray-100 text-gray-600 border-r">-</button>
                                <span class="px-4 py-1 text-sm font-semibold w-12 text-center" x-text="qty"></span>
                                <button @click="qty++" class="px-3 py-1 bg-gray-50 hover:bg-gray-100 text-gray-600 border-l">+</button>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            @auth
                                <x-ui.button class="w-full py-3 rounded-xl">Buy Now</x-ui.button>
                                <a href="#" class="w-full py-3 px-4 bg-teal-500 text-white rounded-xl text-sm font-semibold text-center hover:opacity-90 transition">Add to Cart</a>
                            @endauth
                            @guest
                                <a href="{{ route('login') }}" class="w-full py-3 rounded-xl text-center bg-brand text-white font-semibold hover:opacity-90 transition">Login to Buy</a>
                                <a href="{{ route('login') }}" class="w-full py-3 px-4 bg-teal-500 text-white rounded-xl text-sm font-semibold text-center hover:opacity-90 transition">Login to Cart</a>
                            @endguest
                            <x-ui.button variant="outline" class="w-full py-3 rounded-xl">Reviews</x-ui.button>
                            <a href="#" class="w-full py-3 px-4 bg-teal-500 text-white rounded-xl text-sm font-semibold text-center hover:opacity-90 transition">View Seller</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-8">
            {{-- Product Summary --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Product Summary</h2>
                <div class="space-y-3">
                    <div class="flex justify-between items-center py-2 border-b border-gray-50 last:border-0">
                        <span class="text-sm text-gray-500">Availability</span>
                        <span class="text-sm font-semibold text-gray-900">{{ $product['availability'] }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-50 last:border-0">
                        <span class="text-sm text-gray-500">Quantity Sold</span>
                        <span class="text-sm font-semibold text-gray-900">{{ $product['qty_sold'] }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-50 last:border-0">
                        <span class="text-sm text-gray-500">Product Rating</span>
                        <div class="flex items-center gap-1">
                            <span class="text-sm font-semibold text-gray-900 mr-1">{{ $product['rating'] }}</span>
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-3 h-3 {{ $i <= floor($product['rating']) ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.462a1 1 0 00.95-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                        </div>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-50 last:border-0">
                        <span class="text-sm text-gray-500">Rating Quantity</span>
                        <span class="text-sm font-semibold text-gray-900">{{ $product['rating_qty'] }}</span>
                    </div>
                </div>
            </div>

            {{-- Product Information --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Product Information</h2>
                <div class="space-y-3">
                    <div class="flex flex-col py-2 border-b border-gray-50 last:border-0">
                        <span class="text-xs text-gray-400 uppercase tracking-wider font-semibold">Product Name</span>
                        <span class="text-sm font-medium text-gray-900 mt-1">{{ $product['name'] }}</span>
                    </div>
                    <div class="flex flex-col py-2 border-b border-gray-50 last:border-0">
                        <span class="text-xs text-gray-400 uppercase tracking-wider font-semibold">Product Main Tag</span>
                        <span class="text-sm font-medium text-gray-900 mt-1">{{ $product['tag'] }}</span>
                    </div>
                    <div class="flex flex-col py-2 border-b border-gray-50 last:border-0">
                        <span class="text-xs text-gray-400 uppercase tracking-wider font-semibold">Product Price</span>
                        <span class="text-sm font-medium text-gray-900 mt-1">&#8369;{{ number_format($product['price'], 2) }}</span>
                    </div>
                    <div class="flex flex-col py-2 border-b border-gray-50 last:border-0">
                        <span class="text-xs text-gray-400 uppercase tracking-wider font-semibold">Product Description</span>
                        <span class="text-sm font-medium text-gray-900 mt-1">{{ $product['description'] }}</span>
                    </div>
                    <div class="flex flex-col py-2 border-b border-gray-50 last:border-0">
                        <span class="text-xs text-gray-400 uppercase tracking-wider font-semibold">Product Posted Date</span>
                        <span class="text-sm font-medium text-gray-900 mt-1">{{ $product['posted_date'] }}</span>
                    </div>
                </div>
            </div>
        </div>

        <x-products.meetup-location />

        {{-- Custom Seller Account Component to avoid external component issues --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mt-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-full bg-gray-200 flex-shrink-0 flex items-center justify-center text-[10px] text-gray-400">Avatar</div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">{{ $product['seller'] }}</h3>
                        <p class="text-sm text-gray-500">{{ $product['seller_title'] }}</p>
                        <div class="flex items-center gap-1 mt-1">
                            <span class="text-xs font-semibold text-gray-700">{{ $product['rating'] }}</span>
                            <div class="flex items-center gap-0.5">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-2 h-2 {{ $i <= 4 ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.462a1 1 0 00.95-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                            </div>
                            <span class="text-xs text-gray-400 ml-1">({{ $product['seller_reviews'] }} Ratings)</span>
                        </div>
                    </div>
                </div>
                <a href="#" class="px-4 py-2 border border-gray-300 rounded-lg text-xs font-semibold text-gray-700 hover:bg-gray-50 transition">View Seller Profile</a>
            </div>
        </div>

        <x-products.reviews />
    </div>
</x-main-layout>