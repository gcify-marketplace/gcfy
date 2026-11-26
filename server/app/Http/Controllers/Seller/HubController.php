<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\CampusSafeZone;
use App\Services\ListingService;
use App\Services\PayoutService;
use App\Support\SellerHub;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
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

    /** Store Settings: store name + default meet-up spot (stores) and payout accounts (payment_methods). */
    public function settings(Request $request): View
    {
        $user = $request->user();
        $store = $user->store;

        return view('seller.settings', [
            'settings' => [
                'sellerName' => $store?->store_name ?? $user->name,
                'zoneId' => $store?->default_meetup_zone_id,
            ],
            'zones' => SellerHub::meetupZones(),
            'methods' => PayoutService::methods($store),
            'providers' => PayoutService::PROVIDERS,
        ]);
    }

    public function updateSettings(Request $request): JsonResponse
    {
        $data = $request->validate([
            'store_name' => ['required', 'string', 'max:150'],
            'default_meetup_zone_id' => ['nullable', 'integer', Rule::exists(CampusSafeZone::class, 'safe_zone_id')->where('is_active', 1)],
        ]);

        $store = ListingService::storeFor($request->user());
        $store->update(['store_name' => trim($data['store_name']), 'default_meetup_zone_id' => $data['default_meetup_zone_id'] ?? null]);

        return response()->json(['message' => 'Settings saved.']);
    }
}
