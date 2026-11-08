<?php

// MOCK: remove when backend provides real data

namespace App\Support\Mock;

class MockOrder
{
    public static function current(): array
    {
        // TODO(backend): replace with the real selected cart items or the single Buy Now item.
        // Built by mapping MockCart lines to the order keys (qty -> quantity, shop -> seller_name).
        // Two sellers, three items: Daniel Nacionales x1, EduStore Hub x2.
        $cart = MockCart::items();

        $items = [
            self::mapLine($cart[0]), // Daniel Nacionales - Buds 2 Pro TWS
            self::mapLine($cart[1]), // EduStore Hub - Premium Notebook
            self::mapLine($cart[4]), // EduStore Hub - Mechanical Pencil Set
        ];

        // TODO: confirm with team: fee vs platform fee for campus meet-up; may become per seller
        $shippingFee = 20;
        $gcDiscount = 10;
        $subtotal = array_sum(array_map(fn (array $item) => $item['price'] * $item['quantity'], $items));

        return [
            'items' => $items,
            'shipping_fee' => $shippingFee,
            'gc_discount' => $gcDiscount,
            'total' => $subtotal + $shippingFee - $gcDiscount,
        ];
    }

    private static function mapLine(array $line): array
    {
        return [
            'id' => $line['id'],
            'name' => $line['name'],
            'price' => $line['price'],
            'quantity' => $line['qty'],
            'seller_name' => $line['shop'],
            'variation' => $line['variation'],
            'image' => $line['image'],
            'stock' => $line['stock'],
            'url' => $line['url'],
        ];
    }

    public static function user(): array
    {
        // TODO(backend): derive from the real user's saved fields (later: auth()->user()).
        return [
            'name' => 'Juan Dela Cruz',
            'email' => 'juan.delacruz@gordoncollege.edu.ph',
            'phone' => '09171234567',
            'campus' => 'Annex',
            'delivery_location' => 'Annex Building, Room 204',
        ];
    }

    public static function profileComplete(): bool
    {
        // TODO(backend): derive from the real user's saved fields.
        // Flip to false to test State B (inline profile form).
        return true;
    }

    public static function meetupSpots(): array
    {
        return [
            ['name' => 'Gordon College-Annex Building Entrance', 'address_text' => 'Annex Bldg, GC Campus, Olongapo City'],
            ['name' => 'Gordon College-Main Building Lobby', 'address_text' => 'Main Bldg, GC Campus, Olongapo City'],
            ['name' => 'Gordon College Oval / Covered Court Gate', 'address_text' => 'GC Campus, Olongapo City'],
        ];
    }

    public static function paymentOptions(): array
    {
        // TODO: add more payment options here (e.g. bank transfer) when the team approves.
        return [
            ['value' => 'cash', 'label' => 'Cash on Meet-up'],
            ['value' => 'gcash', 'label' => 'GCash'],
        ];
    }
}
