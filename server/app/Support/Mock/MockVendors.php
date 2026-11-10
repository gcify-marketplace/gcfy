<?php

namespace App\Support\Mock;

// MOCK: single source of truth for the dummy vendor directory (/vendors)
// and the vendor profile page (/vendor/{id}). Remove when backend provides
// real vendor records. Do not duplicate this array elsewhere.
class MockVendors
{
    // Dropdown categories for the directory filter (single source for options).
    public const CATEGORY_OPTIONS = [
        'All',
        '2nd Hand Items',
        'Digital Products and Services',
        'Electronics and Computer Parts',
        'School-Partnered Vendors',
        'School Books',
    ];

    // Quick-tag chips for the directory (single source for options).
    public const TAG_OPTIONS = ['All Items', 'Printing', 'Clothes'];

    public const VENDOR_CATEGORIES = [
        ['label' => 'Print and Document Shops', 'slug' => 'printing', 'subtitle' => 'Orders print and binding documents', 'image' => 'images/vendor/categories/print.jpg'],
        ['label' => 'Uniform and Tailoring', 'slug' => 'uniform', 'subtitle' => 'Custom school uniforms and sewing', 'image' => 'images/vendor/categories/uniform.jpg'],
        ['label' => 'Tech and Repair Services', 'slug' => 'tech', 'subtitle' => 'Gadget repair and computer parts', 'image' => 'images/vendor/categories/tech.jpg'],
    ];

    public const PRODUCT_CATEGORIES = [
        'All Products',
        'School Supplies',
        'School Uniform',
        'Tech Products',
        'School Books',
        'Digital Services',
    ];

    public const PRODUCT_CONDITIONS = [
        'Brand New',
        'Like New',
        'Used Once',
        'Good',
        'Fair',
    ];

    public const VENDOR_LOCATIONS = [
        'GC Main Campus',
        'GC Annex Campus',
        'Olongapo City',
    ];

    public const PRODUCT_STATUSES = [
        'Live Stocks',
        'Reserved',
        'Sold Out',
    ];

    public static function products(): array
    {
        return [
            // Vendor 1: GC MarketPlace
            ['id' => 101, 'vendor_id' => 1, 'name' => 'Hardbound Thesis Printing', 'description' => 'Premium hardbound binding with gold stamping. High-quality archival paper.', 'tag' => 'Printing & Document', 'category' => 'Digital Services', 'condition' => null, 'image' => '/images/vendor/products/thesis-hard.jpg', 'rating' => 4.8, 'created' => '2026-09-12', 'reviews' => 67, 'status' => 'Live Stocks', 'price' => 450.00, 'location' => 'Gordon College Main Campus'],
            ['id' => 102, 'vendor_id' => 1, 'name' => 'Soft-bound Research Paper', 'description' => 'Standard soft-bound binding for term papers and reports.', 'tag' => 'Printing & Document', 'category' => 'Digital Services', 'condition' => null, 'image' => '/images/vendor/products/thesis-soft.jpg', 'rating' => 4.5, 'created' => '2026-09-25', 'reviews' => 32, 'status' => 'Live Stocks', 'price' => 120.00, 'location' => 'Gordon College Main Campus'],

            // Vendor 2: Gordon College Bookstore
            ['id' => 201, 'vendor_id' => 2, 'name' => 'Official School Uniform Set', 'description' => 'Complete set including polo and slacks. High-quality fabric.', 'tag' => 'Uniform', 'category' => 'School Uniform', 'condition' => 'Brand New', 'image' => '/images/vendor/products/uniform-set.jpg', 'rating' => 4.7, 'created' => '2026-08-30', 'reviews' => 45, 'status' => 'Live Stocks', 'price' => 1200.00, 'location' => 'Gordon College Annex Building Entrance'],
            ['id' => 202, 'vendor_id' => 2, 'name' => 'CCS Department T-Shirt', 'description' => 'Official CCS department shirt. Cotton blend, breathable.', 'tag' => 'Uniform', 'category' => 'School Uniform', 'condition' => 'Brand New', 'image' => '/images/vendor/products/ccs-shirt.jpg', 'rating' => 4.9, 'created' => '2026-07-14', 'reviews' => 88, 'status' => 'Reserved', 'price' => 350.00, 'location' => 'Gordon College Annex Building Entrance'],

            // Vendor 3: Digital Design Hub
            ['id' => 301, 'vendor_id' => 3, 'name' => 'Tarpaulin Layout & Print', 'description' => 'High-resolution layout and print for events and orgs.', 'tag' => 'Printing & Document', 'category' => 'Digital Services', 'condition' => null, 'image' => '/images/vendor/products/tarp-print.jpg', 'rating' => 4.6, 'created' => '2026-10-05', 'reviews' => 21, 'status' => 'Live Stocks', 'price' => 800.00, 'location' => 'Gordon College Main Campus'],
            ['id' => 302, 'vendor_id' => 3, 'name' => 'ID Lace Custom Design', 'description' => 'Customized Lanyard design and printing for organizations.', 'tag' => 'Printing & Document', 'category' => 'Digital Services', 'condition' => null, 'image' => '/images/vendor/products/id-lace.jpg', 'rating' => 4.4, 'created' => '2026-09-18', 'reviews' => 15, 'status' => 'Live Stocks', 'price' => 150.00, 'location' => 'Gordon College Main Campus'],

            // Vendor 4: Campus Tech Gear
            ['id' => 401, 'vendor_id' => 4, 'name' => 'Laptop Screen Replacement', 'description' => 'Professional screen replacement for various laptop models.', 'tag' => 'Tech Repair', 'category' => 'Tech Products', 'condition' => 'Brand New', 'image' => '/images/vendor/products/screen-fix.jpg', 'rating' => 4.3, 'created' => '2026-08-21', 'reviews' => 12, 'status' => 'Live Stocks', 'price' => 2500.00, 'location' => 'Gordon College Annex Building Entrance'],
            ['id' => 402, 'vendor_id' => 4, 'name' => 'Refurbished Mechanical Keyboard', 'description' => 'Cleaned and tested mechanical keyboard. Blue switches.', 'tag' => 'Tech Gear', 'category' => 'Tech Products', 'condition' => 'Like New', 'image' => '/images/vendor/products/kb-refurb.jpg', 'rating' => 4.1, 'created' => '2026-10-09', 'reviews' => 8, 'status' => 'Sold Out', 'price' => 1100.00, 'location' => 'Gordon College Annex Building Entrance'],

            // Vendor 5: GC Print & Copy
            ['id' => 501, 'vendor_id' => 5, 'name' => 'Bulk Photocopying Service', 'description' => 'Fast and affordable bulk copying for student reviewers.', 'tag' => 'Printing & Document', 'category' => 'Digital Services', 'condition' => null, 'image' => '/images/vendor/products/copy-service.jpg', 'rating' => 4.7, 'created' => '2026-09-08', 'reviews' => 110, 'status' => 'Live Stocks', 'price' => 2.00, 'location' => 'Gordon College Main Campus'],
            ['id' => 502, 'vendor_id' => 5, 'name' => 'Lamination Service', 'description' => 'High-quality lamination for IDs and important documents.', 'tag' => 'Printing & Document', 'category' => 'Digital Services', 'condition' => null, 'image' => '/images/vendor/products/lamination.jpg', 'rating' => 4.9, 'created' => '2026-08-11', 'reviews' => 40, 'status' => 'Live Stocks', 'price' => 25.00, 'location' => 'Gordon College Main Campus'],

            // Vendor 6: Student Thrift Shop
            ['id' => 601, 'vendor_id' => 6, 'name' => 'Pre-loved PE Uniform', 'description' => 'Cleaned PE uniform, slightly used. Medium size.', 'tag' => 'Uniform', 'category' => 'School Uniform', 'condition' => 'Good', 'image' => '/images/vendor/products/pe-thrift.jpg', 'rating' => 4.2, 'created' => '2026-10-12', 'reviews' => 14, 'status' => 'Live Stocks', 'price' => 200.00, 'location' => 'Gordon College Main Campus'],
            ['id' => 602, 'vendor_id' => 6, 'name' => 'Used Drafting Set', 'description' => 'Complete drafting set for architecture students.', 'tag' => 'School Supplies', 'category' => 'School Supplies', 'condition' => 'Used Once', 'image' => '/images/vendor/products/draft-set.jpg', 'rating' => 4.6, 'created' => '2026-07-27', 'reviews' => 7, 'status' => 'Reserved', 'price' => 500.00, 'location' => 'Gordon College Main Campus'],
        ];
    }

    public static function all(): array
    {
        return [
            1 => [
                'id' => 1,
                'name' => 'GC MarketPlace',
                'category' => '2nd Hand Items',
                'tags' => ['Clothes'],
                'chatKey' => 'samantha',
                'rating' => 4.5,
                'review_count' => 67,
                'banner_image' => 'images/productList/productListBanner.jpg',
                'logo' => 'images/landingPage/LOGO/gc.png',
                'description' => 'High-quality second hand items for Gordon College students. Verified physical meet up location for stock inspection & pickup.',
                'meetup_location' => 'Gordon College Main Campus',
                'meetup_address' => 'Olongapo City Sports Complex, Gordon College, Olongapo City, Zambales',
                'map_url' => 'https://www.google.com/maps/search/?api=1&query=Gordon+College+Main+Campus',
                'showcase_images' => [
                    'images/landingPage/LOGO/gc.png',
                    'images/landingPage/gcBuilding.png',
                    'images/landingPage/gcSchool.jpg',
                ],
                'contacts' => [
                    [
                        'role' => 'Primary Seller',
                        'name' => 'Samantha Manalac',
                        'location' => 'Morong, Bataan',
                        'phone' => '+63903944856',
                        'email' => 'samanthalmanalac@example.com',
                    ],
                    [
                        'role' => 'Secondary Seller',
                        'name' => 'Samantha Manalac',
                        'location' => 'Morong, Bataan',
                        'phone' => '+63903944857',
                    ],
                ],
                'products' => [
                    ['id' => 1, 'name' => 'Buds 2 Pro TWS Bluetooth 5.4', 'rating' => 4.5, 'reviews' => 67, 'sold' => 56, 'price' => 120.00, 'image' => '/images/productList/product-card/buds.jpg', 'url' => route('products.show', 1), 'description' => 'Wireless earphones with noise reduction.', 'tag' => 'Tech Items', 'seller' => 'GC MarketPlace'],
                    ['id' => 2, 'name' => 'Premium Notebook', 'rating' => 4.5, 'reviews' => 67, 'sold' => 16, 'price' => 45.00, 'image' => '/images/productList/product-card/notebook.jpg', 'url' => route('products.show', 2), 'description' => 'Durable 200-page ivory notebook.', 'tag' => 'School Supplies', 'seller' => 'GC MarketPlace'],
                    ['id' => 5, 'name' => 'Mechanical Pencil Set', 'rating' => 4.5, 'reviews' => 67, 'sold' => 56, 'price' => 25.00, 'image' => '/images/productList/product-card/pencil.jpg', 'url' => route('products.show', 5), 'description' => '0.5mm mechanical pencils with erasers.', 'tag' => 'School Supplies', 'seller' => 'GC MarketPlace'],
                ],
            ],
            2 => [
                'id' => 2,
                'name' => 'Gordon College Bookstore',
                'category' => 'School Books',
                'tags' => [],
                'chatKey' => 'mia',
                'rating' => 4.2,
                'review_count' => 52,
                'banner_image' => 'images/productList/productListBanner.jpg',
                'logo' => 'images/landingPage/LOGO/ccs.png',
                'description' => 'Affordable reviewers, textbooks and school supplies for CCS students. Pick-up only, no shipping.',
                'meetup_location' => 'Gordon College Annex Building Entrance',
                'meetup_address' => 'Annex Building, Gordon College, Olongapo City, Zambales',
                'map_url' => 'https://www.google.com/maps/search/?api=1&query=Gordon+College+Annex',
                'showcase_images' => [
                    'images/landingPage/gcBuilding.png',
                    'images/landingPage/gcSchool.jpg',
                ],
                'contacts' => [
                    [
                        'role' => 'Primary Seller',
                        'name' => 'Mia Santos',
                        'location' => 'Olongapo City',
                        'phone' => '+63917111111',
                        'email' => 'mia.santos@example.com',
                    ],
                ],
                'products' => [
                    ['id' => 8, 'name' => 'Calculus Early Transcendentals', 'rating' => 4.2, 'reviews' => 31, 'sold' => 20, 'price' => 1500.00, 'image' => '/images/productList/product-card/calculus.jpg', 'url' => route('products.show', 8), 'description' => '8th edition, gently used.', 'tag' => 'School Books', 'seller' => 'Gordon College Bookstore'],
                    ['id' => 10, 'name' => 'Scientific Calculator FX-991', 'rating' => 4.6, 'reviews' => 42, 'sold' => 18, 'price' => 1100.00, 'image' => '/images/productList/product-card/calculator.jpg', 'url' => route('products.show', 10), 'description' => 'Exam-legal, all buttons working.', 'tag' => 'Tech Items', 'seller' => 'Gordon College Bookstore'],
                    ['id' => 6, 'name' => 'Wireless Optical Mouse', 'rating' => 4.0, 'reviews' => 15, 'sold' => 12, 'price' => 350.00, 'image' => '/images/productList/product-card/mouse.jpg', 'url' => route('products.show', 6), 'description' => '2.4GHz silent click mouse.', 'tag' => 'Tech Items', 'seller' => 'Gordon College Bookstore'],
                ],
            ],
            3 => [
                'id' => 3,
                'name' => 'Digital Design Hub',
                'category' => 'Digital Products and Services',
                'tags' => ['Printing'],
                'chatKey' => 'daniel',
                'rating' => 4.7,
                'review_count' => 67,
                'banner_image' => 'images/productList/productListBanner.jpg',
                'logo' => 'images/vendor/logo-3.png',
                'description' => 'Design services, ID layouts and tarpaulin prints for student orgs. Turnaround in 2-3 days.',
                'meetup_location' => 'Gordon College Main Campus',
                'meetup_address' => 'Gordon College Main Campus, Olongapo City, Zambales',
                'map_url' => 'https://www.google.com/maps/search/?api=1&query=Gordon+College+Main+Campus',
                'showcase_images' => [
                    'images/landingPage/gcBuilding.png',
                    'images/landingPage/gcSchool.jpg',
                ],
                'contacts' => [
                    [
                        'role' => 'Primary Seller',
                        'name' => 'Dianne Cruz',
                        'location' => 'Olongapo City',
                        'phone' => '+63917100003',
                        'email' => 'designhub@example.com',
                    ],
                ],
                'products' => [
                    ['id' => 10, 'name' => 'Scientific Calculator FX-991', 'rating' => 4.7, 'reviews' => 30, 'sold' => 25, 'price' => 1050.00, 'image' => '/images/productList/product-card/calculator.jpg', 'url' => route('products.show', 10), 'description' => 'Design-lab bundle calculator, exam-legal.', 'tag' => 'Tech Items', 'seller' => 'Digital Design Hub'],
                ],
            ],
            4 => [
                'id' => 4,
                'name' => 'Campus Tech Gear',
                'category' => 'Electronics and Computer Parts',
                'tags' => [],
                'chatKey' => 'daniel',
                'rating' => 4.3,
                'review_count' => 52,
                'banner_image' => 'images/productList/productListBanner.jpg',
                'logo' => 'images/vendor/logo-4.png',
                'description' => 'Second-hand laptops, peripherals and computer parts. Every unit is bench-tested before release.',
                'meetup_location' => 'Gordon College Annex Building Entrance',
                'meetup_address' => 'Annex Building, Gordon College, Olongapo City, Zambales',
                'map_url' => 'https://www.google.com/maps/search/?api=1&query=Gordon+College+Annex',
                'showcase_images' => [
                    'images/landingPage/gcSchool.jpg',
                    'images/landingPage/gcBuilding.png',
                ],
                'contacts' => [
                    [
                        'role' => 'Primary Seller',
                        'name' => 'Marco Reyes',
                        'location' => 'Olongapo City',
                        'phone' => '+63917100004',
                        'email' => 'techgear@example.com',
                    ],
                ],
                'products' => [
                    ['id' => 1, 'name' => 'Buds 2 Pro TWS Bluetooth 5.4', 'rating' => 4.3, 'reviews' => 40, 'sold' => 33, 'price' => 499.00, 'image' => '/images/productList/product-card/buds.jpg', 'url' => route('products.show', 1), 'description' => 'Second-hand TWS, tested and cleaned.', 'tag' => 'Tech Items', 'seller' => 'Campus Tech Gear'],
                    ['id' => 6, 'name' => 'Wireless Optical Mouse', 'rating' => 4.2, 'reviews' => 20, 'sold' => 15, 'price' => 300.00, 'image' => '/images/productList/product-card/mouse.jpg', 'url' => route('products.show', 6), 'description' => 'Wireless mouse, silent click.', 'tag' => 'Tech Items', 'seller' => 'Campus Tech Gear'],
                ],
            ],
            5 => [
                'id' => 5,
                'name' => 'GC Print & Copy',
                'category' => 'School-Partnered Vendors',
                'tags' => ['Printing'],
                'chatKey' => 'edustore',
                'rating' => 4.6,
                'review_count' => 120,
                'banner_image' => 'images/productList/productListBanner.jpg',
                'logo' => 'images/vendor/logo-5.png',
                'description' => 'Campus print shop: soft binding, lamination, photocopying and print-to-order thesis files.',
                'meetup_location' => 'Gordon College Main Campus',
                'meetup_address' => 'Gordon College Main Campus, Olongapo City, Zambales',
                'map_url' => 'https://www.google.com/maps/search/?api=1&query=Gordon+College+Main+Campus',
                'showcase_images' => [
                    'images/landingPage/gcBuilding.png',
                    'images/landingPage/gcSchool.jpg',
                ],
                'contacts' => [
                    [
                        'role' => 'Primary Seller',
                        'name' => 'Karen Lim',
                        'location' => 'Olongapo City',
                        'phone' => '+63917100005',
                        'email' => 'printcopy@example.com',
                    ],
                ],
                'products' => [
                    ['id' => 2, 'name' => 'Premium Notebook', 'rating' => 4.6, 'reviews' => 90, 'sold' => 78, 'price' => 45.00, 'image' => '/images/productList/product-card/notebook.jpg', 'url' => route('products.show', 2), 'description' => 'PU-leather notebook, 200 pages.', 'tag' => 'School Supplies', 'seller' => 'GC Print & Copy'],
                    ['id' => 5, 'name' => 'Mechanical Pencil Set', 'rating' => 4.4, 'reviews' => 64, 'sold' => 52, 'price' => 25.00, 'image' => '/images/productList/product-card/pencil.jpg', 'url' => route('products.show', 5), 'description' => '0.5mm pencil set with erasers.', 'tag' => 'School Supplies', 'seller' => 'GC Print & Copy'],
                ],
            ],
            6 => [
                'id' => 6,
                'name' => 'Student Thrift Shop',
                'category' => '2nd Hand Items',
                'tags' => ['Clothes'],
                'chatKey' => 'samantha',
                'rating' => 4.9,
                'review_count' => 210,
                'banner_image' => 'images/productList/productListBanner.jpg',
                'logo' => 'images/vendor/logo-6.png',
                'description' => 'Pre-loved uniforms, PE shirts and department orgs shirts. All items washed and ready to wear.',
                'meetup_location' => 'Gordon College Main Campus',
                'meetup_address' => 'Gordon College Atrium, Olongapo City, Zambales',
                'map_url' => 'https://www.google.com/maps/search/?api=1&query=Gordon+College+Atrium',
                'showcase_images' => [
                    'images/landingPage/gcSchool.jpg',
                    'images/landingPage/gcBuilding.png',
                ],
                'contacts' => [
                    [
                        'role' => 'Primary Seller',
                        'name' => 'Grace Villanueva',
                        'location' => 'Olongapo City',
                        'phone' => '+63917100006',
                        'email' => 'thriftshop@example.com',
                    ],
                ],
                'products' => [
                    ['id' => 2, 'name' => 'Premium Notebook', 'rating' => 4.9, 'reviews' => 120, 'sold' => 96, 'price' => 40.00, 'image' => '/images/productList/product-card/notebook.jpg', 'url' => route('products.show', 2), 'description' => 'Classic 2nd hand notebook, unused.', 'tag' => 'School Supplies', 'seller' => 'Student Thrift Shop'],
                    ['id' => 5, 'name' => 'Mechanical Pencil Set', 'rating' => 4.8, 'reviews' => 110, 'sold' => 88, 'price' => 20.00, 'image' => '/images/productList/product-card/pencil.jpg', 'url' => route('products.show', 5), 'description' => 'Pre-loved pencil set, complete.', 'tag' => 'School Supplies', 'seller' => 'Student Thrift Shop'],
                ],
            ],
            7 => [
                'id' => 7,
                'name' => 'EduStore Supplies',
                'category' => 'School-Partnered Vendors',
                'tags' => [],
                'chatKey' => 'edustore',
                'rating' => 4.2,
                'review_count' => 38,
                'banner_image' => 'images/productList/productListBanner.jpg',
                'logo' => 'images/vendor/logo-7.png',
                'description' => 'School-partnered school supplies store. Uniforms, reviewers and laboratory materials at student prices.',
                'meetup_location' => 'Gordon College Main Campus',
                'meetup_address' => 'Gordon College Main Campus, Olongapo City, Zambales',
                'map_url' => 'https://www.google.com/maps/search/?api=1&query=Gordon+College+Main+Campus',
                'showcase_images' => [
                    'images/landingPage/gcBuilding.png',
                    'images/landingPage/gcSchool.jpg',
                ],
                'contacts' => [
                    [
                        'role' => 'Primary Seller',
                        'name' => 'Paolo Mendoza',
                        'location' => 'Olongapo City',
                        'phone' => '+63917100007',
                        'email' => 'edustore@example.com',
                    ],
                ],
                'products' => [
                    ['id' => 8, 'name' => 'Calculus Early Transcendentals', 'rating' => 4.2, 'reviews' => 25, 'sold' => 19, 'price' => 1450.00, 'image' => '/images/productList/product-card/calculus.jpg', 'url' => route('products.show', 8), 'description' => '8th edition, gently used.', 'tag' => 'School Books', 'seller' => 'EduStore Supplies'],
                    ['id' => 10, 'name' => 'Scientific Calculator FX-991', 'rating' => 4.5, 'reviews' => 30, 'sold' => 27, 'price' => 1100.00, 'image' => '/images/productList/product-card/calculator.jpg', 'url' => route('products.show', 10), 'description' => 'Exam-legal scientific calculator.', 'tag' => 'Tech Items', 'seller' => 'EduStore Supplies'],
                ],
            ],
            8 => [
                'id' => 8,
                'name' => 'Creative Prints',
                'category' => 'Digital Products and Services',
                'tags' => ['Printing'],
                'chatKey' => 'daniel',
                'rating' => 4.1,
                'review_count' => 45,
                'banner_image' => 'images/productList/productListBanner.jpg',
                'logo' => 'images/vendor/logo-8.png',
                'description' => 'Large-format printing, stickers, tarpaulins and org merch. Walk-in or online order, pick-up at campus.',
                'meetup_location' => 'Gordon College Annex Building Entrance',
                'meetup_address' => 'Annex Building, Gordon College, Olongapo City, Zambales',
                'map_url' => 'https://www.google.com/maps/search/?api=1&query=Gordon+College+Annex',
                'showcase_images' => [
                    'images/landingPage/gcSchool.jpg',
                    'images/landingPage/gcBuilding.png',
                ],
                'contacts' => [
                    [
                        'role' => 'Primary Seller',
                        'name' => 'Jose Ramon Dela Cruz',
                        'location' => 'Olongapo City',
                        'phone' => '+63917100008',
                        'email' => 'creativeprints@example.com',
                    ],
                ],
                'products' => [
                    ['id' => 5, 'name' => 'Mechanical Pencil Set', 'rating' => 4.1, 'reviews' => 33, 'sold' => 28, 'price' => 25.00, 'image' => '/images/productList/product-card/pencil.jpg', 'url' => route('products.show', 5), 'description' => 'Sketch-grade pencil set.', 'tag' => 'School Supplies', 'seller' => 'Creative Prints'],
                ],
            ],
            9 => [
                'id' => 9,
                'name' => 'Gadget Rescue',
                'category' => 'Electronics and Computer Parts',
                'tags' => [],
                'chatKey' => 'daniel',
                'rating' => 4.8,
                'review_count' => 89,
                'banner_image' => 'images/productList/productListBanner.jpg',
                'logo' => 'images/vendor/logo-9.png',
                'description' => 'Phone repair, laptop re-pasting, and pre-owned gadgets with 30-day shop warranty.',
                'meetup_location' => 'Gordon College Main Campus',
                'meetup_address' => 'Gordon College Main Campus, Olongapo City, Zambales',
                'map_url' => 'https://www.google.com/maps/search/?api=1&query=Gordon+College+Main+Campus',
                'showcase_images' => [
                    'images/landingPage/gcBuilding.png',
                    'images/landingPage/gcSchool.jpg',
                ],
                'contacts' => [
                    [
                        'role' => 'Primary Seller',
                        'name' => 'Leo Santos',
                        'location' => 'Olongapo City',
                        'phone' => '+63917100009',
                        'email' => 'gadgetrescue@example.com',
                    ],
                ],
                'products' => [
                    ['id' => 1, 'name' => 'Buds 2 Pro TWS Bluetooth 5.4', 'rating' => 4.8, 'reviews' => 60, 'sold' => 44, 'price' => 520.00, 'image' => '/images/productList/product-card/buds.jpg', 'url' => route('products.show', 1), 'description' => 'Refurbished TWS, cleaned and tested.', 'tag' => 'Tech Items', 'seller' => 'Gadget Rescue'],
                    ['id' => 6, 'name' => 'Wireless Optical Mouse', 'rating' => 4.7, 'reviews' => 50, 'sold' => 36, 'price' => 325.00, 'image' => '/images/productList/product-card/mouse.jpg', 'url' => route('products.show', 6), 'description' => 'Refurbished optical mouse.', 'tag' => 'Tech Items', 'seller' => 'Gadget Rescue'],
                ],
            ],
        ];
    }
}
