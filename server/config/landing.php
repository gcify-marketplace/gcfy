<?php

// Landing page copy and picture tiles (marketing text, not marketplace data).
// Moved from app/Support/Mock/MockLanding.php on 2026-11-25. The live parts (vendors, flash deals,
// stats, recent meet-ups) come from the database: App\Support\LandingPresenter.
// partner_row.cards.*.image are paths under public/ (the controller wraps them in asset()).

return [
    'categories' => [
        0 => [
            'slug' => 'School Uniform',
            'title' => 'School Uniform',
            'description' => 'Official College Unif, PE uniforms, and department orgs shirts.',
            'cta' => 'Browse Uniform',
            'image' => 'images/landingPage/shops-whats-avail/Gc_UNIF.png',
        ],
        1 => [
            'slug' => 'Tech Items',
            'title' => 'Electronics',
            'description' => 'Laptops, peripherals, calculators, and study gadgets.',
            'cta' => 'Browse Tech',
            'image' => 'images/landingPage/shops-whats-avail/Tech_Items.png',
        ],
        2 => [
            'slug' => 'School Books',
            'title' => 'Books',
            'description' => 'Course textbooks, reference guides, and reading materials.',
            'cta' => 'Browse Book',
            'image' => 'images/landingPage/shops-whats-avail/NursingBook.png',
        ],
        3 => [
            'slug' => 'School Supplies',
            'title' => 'School Supplies',
            'description' => 'Notebooks, drafting tools, art sets, and everyday stationery.',
            'cta' => 'Browse Supply',
            'image' => 'images/landingPage/shops-whats-avail/SchoolSupplies.png',
        ],
    ],
    'how_it_works' => [
        0 => [
            'id' => '01',
            'title' => 'Browse or Post',
            'desc' => 'Find uniforms, books, and electronics from fellow GC students, or list your own good gear with your verified GC email in under a minute.',
            'img' => 'images/landingPage/how-step-1.jpg',
            'img_pos' => 'center center',
        ],
        1 => [
            'id' => '02',
            'title' => 'Chat and Pick a Spot',
            'desc' => 'Message the seller in the app. Agree on a time at the GC Atrium, Gordon College Main Campus, or Pag Asa Market at Olongapo City.',
            'img' => 'images/landingPage/how-step-2.jpg',
            'img_pos' => '55% 40%',
        ],
        2 => [
            'id' => '03',
            'title' => 'Inspect and Hand-Off',
            'desc' => 'Meet face-to-face, check the item, and settle up with the seller. Prefer not to meet? Arrange delivery instead.',
            'img' => 'images/landingPage/how-step-3.jpg',
            'img_pos' => 'center 65%',
        ],
    ],
    'feature_strip' => [
        'items' => [
            0 => [
                'icon' => 'headset',
                'label' => 'Admin Support',
                'href' => '/support/contact',
            ],
            1 => [
                'icon' => 'flag',
                'label' => 'Starting Local',
                'href' => '/about',
            ],
            2 => [
                'icon' => 'shield-check',
                'label' => 'GC Domain Only',
                'href' => '/academic-integrity',
                'guest_href' => '/register',
            ],
            3 => [
                'icon' => 'handshake',
                'label' => 'Safe Campus Meetups',
                'href' => '#campus-map',
            ],
        ],
        'ariaLabel' => 'Platform highlights',
        'durationMs' => 45000,
    ],
    'vendor_categories' => [
        'print' => 'Print shops',
        'alteration' => 'Alterations',
        'repair' => 'Repair shops',
        'tailoring' => 'Tailoring',
        'binding' => 'Bookbinding',
    ],
    'partner_row' => [
        'heading' => 'Sell everywhere people shop. Online and in person. Across campus and on social.',
        'linkLabel' => 'Explore Now >',
        'linkHref' => '/products',
        'cards' => [
            0 => [
                'image' => 'images/landingPage/gcSchool.jpg',
                'alt' => 'Gordon College campus building',
            ],
            1 => [
                'image' => 'images/landingPage/online-shopping-1.jpg',
                'alt' => 'Student shopping on a phone',
            ],
            2 => [
                'image' => 'images/landingPage/image3.png',
                'alt' => 'GC Marketplace website',
            ],
        ],
    ],
];
