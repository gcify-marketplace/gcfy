<?php

// MOCK: remove when backend provides real data

namespace App\Support\Mock;

class MockLanding
{
    public static function categories(): array
    {
        return [
            ['slug' => 'uniforms', 'title' => 'School Uniform', 'description' => 'Official College Unif, PE uniforms, and department orgs shirts.', 'cta' => 'Browse Uniform', 'image' => 'images/landingPage/shops-whats-avail/Gc_UNIF.png'],
            ['slug' => 'electronics', 'title' => 'Electronics', 'description' => 'Laptops, peripherals, calculators, and study gadgets.', 'cta' => 'Browse Tech', 'image' => 'images/landingPage/shops-whats-avail/Tech_Items.png'],
            ['slug' => 'books', 'title' => 'Books', 'description' => 'Course textbooks, reference guides, and reading materials.', 'cta' => 'Browse Book', 'image' => 'images/landingPage/shops-whats-avail/NursingBook.png'],
            ['slug' => 'supplies', 'title' => 'School Supplies', 'description' => 'Notebooks, drafting tools, art sets, and everyday stationery.', 'cta' => 'Browse Supply', 'image' => 'images/landingPage/shops-whats-avail/SchoolSupplies.png'],
        ];
    }

    public static function vendorCategories(): array
    {
        return [
            'print' => 'Print shops',
            'alteration' => 'Alterations',
            'repair' => 'Repair shops',
            'tailoring' => 'Tailoring',
            'binding' => 'Bookbinding',
        ];
    }

    public static function vendors(): array
    {
        $raw = [
            ['name' => 'Rizal Print and Copy', 'type' => 'Print shop', 'category' => 'print'],
            ['name' => 'Tiny Stitch Alterations', 'type' => 'Seamstress', 'category' => 'alteration'],
            ['name' => 'FixIt Phone Lab', 'type' => 'Repair shop', 'category' => 'repair'],
            ['name' => 'Pag Asa Tailoring', 'type' => 'Tailor', 'category' => 'tailoring'],
            ['name' => 'Bind and Bound', 'type' => 'Bookbinding', 'category' => 'binding'],
            ['name' => 'Annex Copy Center', 'type' => 'Copy center', 'category' => 'print'],
        ];

        return array_map(function ($v) {
            $words = explode(' ', $v['name']);
            $initials = mb_strtoupper(mb_substr($words[0], 0, 1).(isset($words[1]) ? mb_substr($words[1], 0, 1) : ''));

            return array_merge($v, ['initials' => $initials]);
        }, $raw);
    }

    public static function flashDeals(): array
    {
        return [
            ['slug' => 'anatomy-textbook', 'title' => 'Anatomy Textbook', 'price' => 250, 'original_price' => 380, 'seller' => 'Aira S.', 'secs' => 2 * 3600 + 14 * 60 + 36, 'image' => 'images/landingPage/deal-textbook.jpg'],
            ['slug' => 'desk-lamp-dorm', 'title' => 'Desk Lamp for Dorm', 'price' => 300, 'original_price' => 450, 'seller' => 'Jomar D.', 'secs' => 5 * 3600 + 40 * 60 + 12, 'image' => 'images/landingPage/deal-lamp.jpg'],
            ['slug' => 'used-laptop-8gb', 'title' => 'Used Laptop, 8GB RAM', 'price' => 11900, 'original_price' => 14500, 'seller' => 'Paolo C.', 'secs' => 11 * 3600 + 5 * 60 + 48, 'image' => 'images/landingPage/deal-laptop.jpg'],
            ['slug' => 'casio-fx-991', 'title' => 'Casio FX-991 Calculator', 'price' => 480, 'original_price' => 650, 'seller' => 'Kyla M.', 'secs' => 52 * 60 + 9, 'image' => 'images/landingPage/deal-calculator.jpg'],
        ];
    }

    public static function stats(): array
    {
        return [
            ['value' => '500+', 'label' => 'Product Listing'],
            ['value' => '1,200', 'label' => 'Student Active User'],
            ['value' => '10', 'label' => 'Product Category'],
        ];
    }

    public static function partnerRow(): array
    {
        return [
            'heading' => 'Sell everywhere people shop. Online and in person. Across campus and on social.',
            'linkLabel' => 'Explore Now >',
            'linkHref' => '#',
            'cards' => [
                ['image' => asset('images/landingPage/gcSchool.jpg'), 'alt' => '[School building alt]'],
                ['image' => asset('images/landingPage/online-shopping-1.jpg'), 'alt' => '[Phone shopping alt]'],
                ['image' => asset('images/landingPage/image3.png'), 'alt' => '[Website screenshot alt]'],
            ],
        ];
    }

    public static function featureStrip(): array
    {
        return [
            'items' => [
                ['icon' => 'headset', 'label' => 'Admin Support'],
                ['icon' => 'flag', 'label' => 'Starting Local'],
                ['icon' => 'shield-check', 'label' => 'GC Domain Only'],
                ['icon' => 'handshake', 'label' => 'Safe Campus Meetups'],
            ],
            'ariaLabel' => '[Strip aria-label]',
            'durationMs' => 45000,
        ];
    }

    public static function meetups(): array
    {
        // TODO(backend): replace with real meetup data.
        return ['#GC2050', '#GC2049', '#GC2048', '#GC2047', '#GC2046'];
    }
    public static function howItWorks(): array
    {
        return [
            ['id' => '01', 'title' => 'Browse or Post', 'desc' => 'Find uniforms, books, and electronics from fellow GC students, or list your own good gear with your verified GC email in under a minute.', 'img' => 'images/landingPage/how-step-1.jpg'],
            ['id' => '02', 'title' => 'Chat and Pick a Spot', 'desc' => 'Message the seller in the app. Agree on a time at the GC Atrium, Gordon College Main Campus, or Pag Asa Market at Olongapo City.', 'img' => 'images/landingPage/how-step-2.jpg'],
            ['id' => '03', 'title' => 'Inspect and Hand-Off', 'desc' => 'Meet face-to-face, check the item, and settle up with the seller. Prefer not to meet? Arrange delivery instead.', 'img' => 'images/landingPage/how-step-3.jpg'],
        ];
    }
}

