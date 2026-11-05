@php
    $products = [
        [
            'id' => 1,
            'name' => 'Buds 2 Pro TWS Bluetooth 5.4',
            'description' => 'Wireless Smart Earphone Touch Control Noise Reduction Wireless',
            'tag' => 'Tech Items',
            'rating' => 4.3,
            'price' => 120.00,
            'seller' => 'Daniel Nacionales',
        ],
        [
            'id' => 2,
            'name' => 'Premium Hardbound Notebook',
            'description' => 'A5 size, 160gsm ivory paper, perfect for journaling and sketching.',
            'tag' => 'School Supplies',
            'rating' => 4.8,
            'price' => 45.00,
            'seller' => 'EduStore Hub',
        ],
        [
            'id' => 3,
            'name' => 'Official School Blazer',
            'description' => 'Tailored fit, breathable fabric, available in all standard sizes.',
            'tag' => 'School Uniform',
            'rating' => 4.0,
            'price' => 850.00,
            'seller' => 'Uniform Center',
        ],
        [
            'id' => 4,
            'name' => 'Advanced Organic Chemistry',
            'description' => 'Comprehensive textbook for undergraduate studies, 2024 edition.',
            'tag' => 'School Books',
            'rating' => 4.5,
            'price' => 1200.00,
            'seller' => 'Bookish Corner',
        ],
        [
            'id' => 5,
            'name' => 'Mechanical Pencil Set',
            'description' => 'Set of 3 professional pencils with replacement lead refills.',
            'tag' => 'School Supplies',
            'rating' => 4.2,
            'price' => 25.00,
            'seller' => 'EduStore Hub',
        ],
        [
            'id' => 6,
            'name' => 'Wireless Optical Mouse',
            'description' => 'Ergonomic design, 1600 DPI, compatible with Windows and MacOS.',
            'tag' => 'Tech Items',
            'rating' => 3.9,
            'price' => 350.00,
            'seller' => 'Gadget World',
        ],
        [
            'id' => 7,
            'name' => 'White Laboratory Gown',
            'description' => 'High-quality cotton blend, knee-length, with two front pockets.',
            'tag' => 'School Uniform',
            'rating' => 4.7,
            'price' => 450.00,
            'seller' => 'Uniform Center',
        ],
        [
            'id' => 8,
            'name' => 'Calculus Early Transcendentals',
            'description' => 'Standard engineering textbook, includes online access code.',
            'tag' => 'School Books',
            'rating' => 4.6,
            'price' => 1500.00,
            'seller' => 'Bookish Corner',
        ],
        [
            'id' => 9,
            'name' => 'Portable Power Bank 10k',
            'description' => 'Fast charging, dual USB ports, slim design for portability.',
            'tag' => 'Tech Items',
            'rating' => 4.1,
            'price' => 600.00,
            'seller' => 'Gadget World',
        ],
    ];
@endphp
<div class="grid grid-cols-1 tablet:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($products as $product)
        <x-products.product-card :product="$product" />
    @endforeach
</div>
