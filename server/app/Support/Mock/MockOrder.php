<?php

// MOCK: remove when backend provides real data

namespace App\Support\Mock;

class MockOrder
{
    public static function current(): array
    {
        return [
            'items' => [
                ['id' => 1, 'name' => 'Buds 2 Pro TWS', 'variation' => 'Black', 'price' => 120, 'qty' => 1, 'image' => '/images/productList/product-card/buds.jpg'],
                ['id' => 2, 'name' => 'Premium Notebook', 'variation' => 'Ivory', 'price' => 45, 'qty' => 2, 'image' => '/images/productList/product-card/notebook.jpg'],
            ],
            'shipping_fee_pickup' => 0,
            'shipping_fee_courier' => 20,
            'gc_discount' => 10,
            'free_shipping_threshold' => 500,
        ];
    }

    public static function meetup(): array
    {
        return [
            'name' => 'Gordon College-Annex Building Entrance',
            'address_text' => 'Annex Bldg, GC Campus, Olongapo City',
            'maps_query' => 'Gordon College Annex Building Entrance Olongapo City',
        ];
    }

    public static function courierEnabled(): bool
    {
        return true;
    }
}
