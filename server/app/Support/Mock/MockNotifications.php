<?php

// MOCK: remove when backend provides real data

namespace App\Support\Mock;

class MockNotifications
{
    // Text-only notification placeholders, newest first.
    // read: unread notifications render a dot and bold title.
    public static function items(): array
    {
        return [
            ['id' => 1, 'title' => 'Order ready for meet-up', 'message' => 'EduStore Hub marked your Mechanical Pencil Set as ready for meet-up.', 'href' => '/profile?tab=purchases', 'time' => '10m', 'read' => false],
            ['id' => 2, 'title' => 'Blazer delivered', 'message' => 'Uniform Center confirmed your Official School Blazer was handed over.', 'href' => '/profile?tab=purchases', 'time' => '2h', 'read' => false],
            ['id' => 3, 'title' => 'New message from Gadget World', 'message' => 'Gadget World asked about pickup time for your Wireless Optical Mouse.', 'href' => '/profile?tab=messages', 'time' => '4h', 'read' => false],
            ['id' => 4, 'title' => 'Price dropped', 'message' => 'Buds 2 Pro TWS is now ₱120 — 12% off what you saved it at.', 'href' => '/products/1', 'time' => '1d', 'read' => true],
            ['id' => 5, 'title' => 'Meet-up reminder', 'message' => 'Your meet-up for the Scientific Calculator is tomorrow after class.', 'href' => '/profile?tab=purchases', 'time' => '2d', 'read' => true],
            ['id' => 6, 'title' => '40% off uniforms this week', 'message' => 'Uniform Center runs a campus-wide 40% discount until Sunday.', 'href' => '/products?category=School Uniform', 'time' => '3d', 'read' => true],
            ['id' => 7, 'title' => 'Weekly digest', 'message' => '5 new Tech Items were listed near your campus this week.', 'href' => '/products?category=Tech Items', 'time' => '1w', 'read' => true],
        ];
    }
}
