<?php

// MOCK: remove when backend provides real data

namespace App\Support\Mock;

class MockCatalog
{
    public static function listings(): array
    {
        return [
            ['title' => 'Casio FX-991ES Calculator', 'price' => 450, 'condition' => 'Good', 'seller' => 'Maria', 'category' => 'Electronics'],
            ['title' => 'Nursing Textbook Bundle', 'price' => 1200, 'condition' => 'Like new', 'seller' => 'Jose', 'category' => 'Secondhand'],
            ['title' => 'Poster Design (digital)', 'price' => 150, 'condition' => 'Digital', 'seller' => 'Ana', 'category' => 'Services'],
            ['title' => 'Arduino Starter Kit', 'price' => 900, 'condition' => 'Good', 'seller' => 'Paolo', 'category' => 'Electronics'],
            ['title' => 'GC Org Shirt', 'price' => 350, 'condition' => 'New', 'seller' => 'GC Store', 'category' => 'Partner vendor'],
            ['title' => 'Thesis Formatting Help', 'price' => 300, 'condition' => 'Service', 'seller' => 'Liza', 'category' => 'Services'],
        ];
    }

    public static function categories(): array
    {
        return ['All', 'Secondhand', 'Electronics', 'Services', 'Partner vendor'];
    }
}
