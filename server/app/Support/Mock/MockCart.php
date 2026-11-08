<?php

// MOCK: remove when backend provides real data

namespace App\Support\Mock;

class MockCart
{
    // Static placeholder snapshot of the signed-in buyer's cart.
    // added: higher = newest. availability: 'available' | 'unavailable' (sold/offline).
    // delivery: true when the seller offers campus delivery for this line.
    public static function items(): array
    {
        return [
            ['id' => 1, 'name' => 'Buds 2 Pro TWS', 'variation' => 'Black', 'shop' => 'Daniel Nacionales', 'seller_id' => 1, 'product_id' => 1, 'price' => 120, 'qty' => 1, 'stock' => 5, 'availability' => 'available', 'delivery' => false, 'image' => '/images/productList/product-card/buds.jpg', 'url' => '/products/1', 'added' => 100],
            ['id' => 2, 'name' => 'Premium Notebook', 'variation' => null, 'shop' => 'EduStore Hub', 'seller_id' => 2, 'product_id' => 2, 'price' => 45, 'qty' => 2, 'stock' => 10, 'availability' => 'available', 'delivery' => true, 'image' => '/images/productList/product-card/notebook.jpg', 'url' => '/products/2', 'added' => 400],
            ['id' => 3, 'name' => 'School Blazer', 'variation' => 'Medium', 'shop' => 'Uniform Center', 'seller_id' => 3, 'product_id' => 3, 'price' => 850, 'qty' => 1, 'stock' => 2, 'availability' => 'available', 'delivery' => false, 'image' => '/images/productList/product-card/blazer.jpg', 'url' => '/products/3', 'added' => 500],
            ['id' => 4, 'name' => 'Wireless Optical Mouse', 'variation' => null, 'shop' => 'Gadget World', 'seller_id' => 5, 'product_id' => 6, 'price' => 350, 'qty' => 1, 'stock' => 0, 'availability' => 'unavailable', 'delivery' => false, 'image' => '/images/productList/product-card/mouse.jpg', 'url' => '/products/6', 'added' => 200],
            ['id' => 5, 'name' => 'Mechanical Pencil Set', 'variation' => null, 'shop' => 'EduStore Hub', 'seller_id' => 2, 'product_id' => 5, 'price' => 25, 'qty' => 1, 'stock' => 25, 'availability' => 'available', 'delivery' => true, 'image' => '/images/productList/product-card/pencil.jpg', 'url' => '/products/5', 'added' => 600],
            ['id' => 6, 'name' => 'Calculus Early Transcendentals', 'variation' => null, 'shop' => 'Bookish Corner', 'seller_id' => 4, 'product_id' => 8, 'price' => 1500, 'qty' => 1, 'stock' => 1, 'availability' => 'available', 'delivery' => false, 'image' => '/images/productList/product-card/calculus.jpg', 'url' => '/products/8', 'added' => 300],
            ['id' => 7, 'name' => 'Scientific Calculator FX-991', 'variation' => null, 'shop' => 'EduStore Hub', 'seller_id' => 2, 'product_id' => 10, 'price' => 1100, 'qty' => 1, 'stock' => 8, 'availability' => 'available', 'delivery' => true, 'image' => '/images/productList/product-card/calculator.jpg', 'url' => '/products/10', 'added' => 700],
        ];
    }

    public static function freeShippingThreshold(): int
    {
        return 500;
    }
}
