<?php

// MOCK: remove when backend provides real data

namespace App\Support\Mock;

class MockCart
{
    public static function items(): array
    {
        return [
            ['id' => 1, 'name' => 'Buds 2 Pro TWS', 'variation' => 'Black', 'shop' => 'Daniel Nacionales', 'price' => 120, 'qty' => 1, 'stock' => 5, 'image' => '/images/productList/product-card/buds.jpg', 'url' => '#'],
            ['id' => 2, 'name' => 'Premium Notebook', 'variation' => 'Ivory Paper', 'shop' => 'EduStore Hub', 'price' => 45, 'qty' => 2, 'stock' => 10, 'image' => '/images/productList/product-card/notebook.jpg', 'url' => '#'],
            ['id' => 3, 'name' => 'School Blazer', 'variation' => 'Medium', 'shop' => 'Uniform Center', 'price' => 850, 'qty' => 1, 'stock' => 3, 'image' => '/images/productList/product-card/blazer.jpg', 'url' => '#'],
        ];
    }

    public static function freeShippingThreshold(): int
    {
        return 500;
    }
}
