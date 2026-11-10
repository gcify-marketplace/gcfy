<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Support\SellerHub;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Seller Hub pages on real data for the logged-in user's store (see App\Support\SellerHub).
// Users without a store see empty pages; their first listing opens a store.
class HubController extends Controller
{
    public function dashboard(Request $request): View
    {
        $listings = SellerHub::listings($request->user()->store);

        return view('seller.dashboard', ['sellerListings' => $listings] + SellerHub::dashboard($request->user()->store, $listings));
    }

    public function products(Request $request): View
    {
        $listings = SellerHub::listings($request->user()->store);

        return view('seller.products', ['sellerListings' => $listings, 'listingsById' => SellerHub::listingsById($listings)]);
    }

    public function inventory(Request $request): View
    {
        $listings = SellerHub::listings($request->user()->store);

        return view('seller.inventory', ['sellerListings' => $listings, 'listingsById' => SellerHub::listingsById($listings)]);
    }

    public function reviews(Request $request): View
    {
        $reviews = SellerHub::reviews($request->user()->store);
        $ratings = collect($reviews)->pluck('rating');

        return view('seller.reviews', [
            'reviews' => $reviews,
            'averageRating' => $ratings->isEmpty() ? 0 : round($ratings->avg(), 1),
            'totalReviews' => $ratings->count(),
        ]);
    }

    public function payout(Request $request): View
    {
        return view('seller.payout', SellerHub::ledger($request->user()->store));
    }
}
