<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class VendorController extends Controller
{
    public function show(Request $request, int $id)
    {
        // Dummy data for the Vendor Profile as per the mockup requirements.
        // TODO(backend): replace with real vendor lookup; unknown ids must 404.
        $vendors = $this->dummyVendors();

        if (! array_key_exists($id, $vendors)) {
            throw new NotFoundHttpException;
        }

        $vendor = $vendors[$id];

        // Reuse the exact role resolution the navbar uses (see components/layout/header.blade.php).
        $isLocal = app()->environment('local');
        $as = $isLocal ? $request->query('as') : null;
        if ($as && ! in_array($as, ['guest', 'buyer', 'seller', 'vendor', 'admin', 'developer'], true)) {
            $as = null;
        }
        $role = $as ?? ($request->user() ? ($request->user()->role ?? 'buyer') : 'guest');
        $mode = $request->user() ? session('mode', 'buyer') : 'guest';
        $viewerRole = $as === 'seller' ? 'seller' : (($mode === 'seller') ? 'seller' : $role);

        // Ownership: the signed-in user is the owner of the storefront whose id matches their user id.
        // Dummy data maps user id -> storefront id 1:1. TODO(backend): use the real vendor->user ownership column.
        // Local dev (?as=vendor) keeps id 1 as "own store" for quick role testing.
        $isOwner = ($request->user() && (int) $request->user()->id === $id)
            || ($isLocal && $as === 'vendor' && $id === 1);

        return view('vendor.show', compact('vendor', 'viewerRole', 'isOwner'));
    }

    private function dummyVendors(): array
    {
        return [
            1 => [
                'name' => 'GC MarketPlace',
                'category' => '2nd Hand Items',
                'chatKey' => 'samantha',
                'rating' => 4.5,
                'banner_image' => 'images/productList/productListBanner.jpg',
                'logo' => 'images/landingPage/LOGO/gc.png',
                'description' => 'High-quality second hand items for Gordon College students. Verified physical meet up location for stock inspection & pickup.',
                'meetup_location' => 'Gordon College Main Campus',
                'meetup_address' => 'Olongapo City Sports Complex, Gordon College, Olongapo City, Zambales',
                'map_url' => 'https://www.google.com/maps/search/?api=1&query=Gordon+College+Main+Campus',
                'showcase_images' => [
                    'images/landingPage/LOGO/gc.png',
                    'images/landingPage/gcBuilding.png',
                    'images/landingPage/gcSchool.jpg',
                ],
                'contacts' => [
                    [
                        'role' => 'Primary Seller',
                        'name' => 'Samantha Manalac',
                        'location' => 'Morong, Bataan',
                        'phone' => '+63903944856',
                        'email' => 'samanthalmanalac@example.com',
                    ],
                    [
                        'role' => 'Secondary Seller',
                        'name' => 'Samantha Manalac',
                        'location' => 'Morong, Bataan',
                        'phone' => '+63903944857',
                    ],
                ],
                'products' => [
                    ['id' => 1, 'name' => 'Buds 2 Pro TWS Bluetooth 5.4', 'rating' => 4.5, 'reviews' => 67, 'sold' => 56, 'price' => 120.00, 'image' => '/images/productList/product-card/buds.jpg', 'url' => route('products.show', 1), 'description' => 'Wireless earphones with noise reduction.', 'tag' => 'Tech Items', 'seller' => 'GC MarketPlace'],
                    ['id' => 2, 'name' => 'Premium Notebook', 'rating' => 4.5, 'reviews' => 67, 'sold' => 16, 'price' => 45.00, 'image' => '/images/productList/product-card/notebook.jpg', 'url' => route('products.show', 2), 'description' => 'Durable 200-page ivory notebook.', 'tag' => 'School Supplies', 'seller' => 'GC MarketPlace'],
                    ['id' => 5, 'name' => 'Mechanical Pencil Set', 'rating' => 4.5, 'reviews' => 67, 'sold' => 56, 'price' => 25.00, 'image' => '/images/productList/product-card/pencil.jpg', 'url' => route('products.show', 5), 'description' => '0.5mm mechanical pencils with erasers.', 'tag' => 'School Supplies', 'seller' => 'GC MarketPlace'],
                ],
            ],
            2 => [
                'name' => 'Gordon College Bookstore',
                'category' => 'School Books',
                'chatKey' => 'mia',
                'rating' => 4.2,
                'banner_image' => 'images/productList/productListBanner.jpg',
                'logo' => 'images/landingPage/LOGO/ccs.png',
                'description' => 'Affordable reviewers, textbooks and school supplies for CCS students. Pick-up only, no shipping.',
                'meetup_location' => 'Gordon College Annex Building Entrance',
                'meetup_address' => 'Annex Building, Gordon College, Olongapo City, Zambales',
                'map_url' => 'https://www.google.com/maps/search/?api=1&query=Gordon+College+Annex',
                'showcase_images' => [
                    'images/landingPage/gcBuilding.png',
                    'images/landingPage/gcSchool.jpg',
                ],
                'contacts' => [
                    [
                        'role' => 'Primary Seller',
                        'name' => 'Mia Santos',
                        'location' => 'Olongapo City',
                        'phone' => '+63917111111',
                        'email' => 'mia.santos@example.com',
                    ],
                ],
                'products' => [
                    ['id' => 8, 'name' => 'Calculus Early Transcendentals', 'rating' => 4.2, 'reviews' => 31, 'sold' => 20, 'price' => 1500.00, 'image' => '/images/productList/product-card/calculus.jpg', 'url' => route('products.show', 8), 'description' => '8th edition, gently used.', 'tag' => 'School Books', 'seller' => 'Gordon College Bookstore'],
                    ['id' => 10, 'name' => 'Scientific Calculator FX-991', 'rating' => 4.6, 'reviews' => 42, 'sold' => 18, 'price' => 1100.00, 'image' => '/images/productList/product-card/calculator.jpg', 'url' => route('products.show', 10), 'description' => 'Exam-legal, all buttons working.', 'tag' => 'Tech Items', 'seller' => 'Gordon College Bookstore'],
                    ['id' => 6, 'name' => 'Wireless Optical Mouse', 'rating' => 4.0, 'reviews' => 15, 'sold' => 12, 'price' => 350.00, 'image' => '/images/productList/product-card/mouse.jpg', 'url' => route('products.show', 6), 'description' => '2.4GHz silent click mouse.', 'tag' => 'Tech Items', 'seller' => 'Gordon College Bookstore'],
                ],
            ],
        ];
    }
}
