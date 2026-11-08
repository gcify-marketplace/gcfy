<?php

// MOCK: remove when backend provides real data

namespace App\Support\Mock;

class MockSellers
{
    public static function all(): array
    {
        return [
            ['id' => 1, 'name' => 'Daniel Nacionales', 'title' => 'College of Computer Studies', 'reviews' => 12, 'age' => 21, 'status' => 'Verified Student', 'bio' => 'Computer Studies student selling quality gadgets and accessories.', 'banner_color' => '#0B5D34', 'avatar' => null],
            ['id' => 2, 'name' => 'EduStore Hub', 'title' => 'Business Administration', 'reviews' => 85],
            ['id' => 3, 'name' => 'Uniform Center', 'title' => 'Tailoring Specialist', 'reviews' => 42],
            ['id' => 4, 'name' => 'Bookish Corner', 'title' => 'Academic Bookstore', 'reviews' => 110],
            ['id' => 5, 'name' => 'Gadget World', 'title' => 'Gadget Store', 'reviews' => 60],
            ['id' => 6, 'name' => 'Campus Thrift', 'title' => 'Student Seller', 'reviews' => 0],
        ];
    }

    public static function find(int $id): ?array
    {
        foreach (self::all() as $seller) {
            if ($seller['id'] === $id) {
                return $seller;
            }
        }

        return null;
    }
}
