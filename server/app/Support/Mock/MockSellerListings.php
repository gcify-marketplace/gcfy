<?php

// MOCK: static placeholder seller listings for the Seller Hub scaffold.
// TODO(manual): replace with controller-provided listings once the backend lands.

namespace App\Support\Mock;

class MockSellerListings
{
    public static function all(): array
    {
        return [
            ['id' => 1,  'name' => 'GC Hoodie',                    'category' => 'School Uniform',    'stock' => 45, 'price' => 450,  'status' => 'Active', 'condition' => 'Like New',  'tag' => 'GC Hoodie',    'posted' => 'Oct 20, 2026', 'description' => 'Campus hoodie in GC green, pre-washed, unisex fit.'],
            ['id' => 2,  'name' => 'Arduino Uno Kit',              'category' => 'Tech Items',        'stock' => 12, 'price' => 950,  'status' => 'Active', 'condition' => 'Good',      'tag' => 'Arduino',      'posted' => 'Oct 22, 2026', 'description' => 'Starter kit with Uno board, breadboard, jumper wires and sensors.'],
            ['id' => 3,  'name' => 'Mechanical Gaming Keyboard',   'category' => 'Tech Items',        'stock' => 3,  'price' => 750,  'status' => 'Active', 'condition' => 'Like New',  'tag' => 'Keyboard',     'posted' => 'Oct 18, 2026', 'description' => 'Tenkeyless mechanical keyboard, RGB, used for one semester.'],
            ['id' => 4,  'name' => 'Scientific Calculator FX-991',  'category' => 'Tech Items',        'stock' => 0,  'price' => 1100, 'status' => 'Sold',   'condition' => 'Good',      'tag' => 'Calculator',   'posted' => 'Oct 19, 2026', 'description' => 'Advanced functions for engineering and science students.'],
            ['id' => 5,  'name' => 'Mechanical Pencil Set',        'category' => 'School Supplies',   'stock' => 25, 'price' => 25,   'status' => 'Active', 'condition' => 'Brand New', 'tag' => 'Pencil Set',   'posted' => 'Oct 21, 2026', 'description' => 'Set of 3 professional pencils with replacement lead refills.'],
            ['id' => 6,  'name' => 'Official School Blazer',       'category' => 'School Uniform',    'stock' => 8,  'price' => 850,  'status' => 'Active', 'condition' => 'Good',      'tag' => 'Blazer',       'posted' => 'Oct 23, 2026', 'description' => 'Tailored fit, breathable fabric, available in all standard sizes.'],
            ['id' => 7,  'name' => 'Premium Hardbound Notebook',   'category' => 'School Supplies',   'stock' => 2,  'price' => 45,   'status' => 'Active', 'condition' => 'Brand New', 'tag' => 'Notebook',     'posted' => 'Oct 17, 2026', 'description' => 'A5 size, 160gsm ivory paper, perfect for journaling and sketching.'],
            ['id' => 8,  'name' => 'Architectural Drafting Set',   'category' => 'School Supplies',   'stock' => 0,  'price' => 1800, 'status' => 'Sold',   'condition' => 'Good',      'tag' => 'Drafting Set', 'posted' => 'Oct 24, 2026', 'description' => 'Complete set including T-square, triangles, and compass.'],
            ['id' => 9,  'name' => 'Portable Power Bank 10k',      'category' => 'Tech Items',        'stock' => 18, 'price' => 600,  'status' => 'Active', 'condition' => 'Brand New', 'tag' => 'Power Bank',   'posted' => 'Oct 15, 2026', 'description' => 'Fast charging, dual USB ports, slim design for portability.'],
            ['id' => 10, 'name' => 'Calculus Early Transcendentals', 'category' => 'School Books',    'stock' => 7,  'price' => 1500, 'status' => 'Sold',   'condition' => 'Like New',  'tag' => 'Calculus',     'posted' => 'Oct 22, 2026', 'description' => 'Standard engineering textbook, includes online access code.'],
        ];
    }

    // Shared deterministic placeholder visual for the same product on every page.
    // TODO(manual): swap `avatar()` for a real image lookup when images exist.
    public const AVATARS = [
        1 => ['initials' => 'GC', 'tone' => 'bg-brand/10 text-brand'],
        2 => ['initials' => 'UN', 'tone' => 'bg-violet-50 text-violet-700'],
        3 => ['initials' => 'MK', 'tone' => 'bg-emerald-50 text-emerald-700'],
        4 => ['initials' => 'FX', 'tone' => 'bg-red-50 text-red-700'],
        5 => ['initials' => 'MP', 'tone' => 'bg-blue-50 text-blue-700'],
        6 => ['initials' => 'BL', 'tone' => 'bg-cyan-50 text-cyan-700'],
        7 => ['initials' => 'NB', 'tone' => 'bg-rose-50 text-rose-700'],
        8 => ['initials' => 'AR', 'tone' => 'bg-orange-50 text-orange-700'],
        9 => ['initials' => 'PB', 'tone' => 'bg-amber-50 text-amber-700'],
        10 => ['initials' => 'CA', 'tone' => 'bg-indigo-50 text-indigo-700'],
    ];

    public static function avatar(array $listing): array
    {
        return self::AVATARS[$listing['id']] ?? ['initials' => mb_strtoupper(mb_substr($listing['name'], 0, 2)), 'tone' => 'bg-brand/10 text-brand'];
    }

    public static function listingPayload(array $listing): array
    {
        return [
            'name' => $listing['name'],
            'description' => $listing['description'],
            'price' => $listing['price'],
            'stock' => $listing['stock'],
            'category' => $listing['category'],
            'condition' => $listing['condition'],
            'mainTag' => $listing['tag'],
            'tag' => $listing['tag'],
            'location' => 'GC Main Campus',
            'status' => $listing['status'],
            // Placeholder image so the edit modal's "at least one image" rule passes in the demo.
            // TODO(backend): replace with real listing image paths when images exist.
            'images' => ['/images/placeholder.svg'],
        ];
    }
}
