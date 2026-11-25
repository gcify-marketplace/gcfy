<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use App\Services\PromotionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

// Seller Hub "Promotions": % off the store's products for a period (rules in PromotionService).
class PromotionController extends Controller
{
    public function index(Request $request): View
    {
        $store = $request->user()->store;
        $promotions = PromotionService::rows($store);

        return view('seller.promotions', [
            'promotions' => $promotions,
            'promotionStats' => PromotionService::stats($promotions),
            'productScopes' => PromotionService::scopes($store),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $store = $request->user()->store;
        abort_if($store === null, 422, 'Post a listing first: your first listing opens your store.');

        $promotion = PromotionService::save($store, $this->validated($request));

        return response()->json(['message' => 'Promotion saved.', 'id' => $promotion->promotion_id], 201);
    }

    public function update(Request $request, Promotion $promotion): JsonResponse
    {
        $this->authorizePromotion($request, $promotion);
        PromotionService::save($request->user()->store, $this->validated($request), $promotion);

        return response()->json(['message' => 'Promotion updated.']);
    }

    public function deactivate(Request $request, Promotion $promotion): JsonResponse
    {
        $this->authorizePromotion($request, $promotion);
        PromotionService::deactivate($promotion);

        return response()->json(['message' => 'Promotion deactivated.']);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:255'],
            'discount' => ['required', 'numeric', 'min:1', 'max:90'],
            'products' => ['required', 'string', Rule::in(PromotionService::scopes($request->user()->store))],
            'starts_on' => ['required', 'date'],
            'ends_on' => ['required', 'date', 'after_or_equal:starts_on', 'after_or_equal:today'],
        ], [
            'discount.max' => 'A promotion can be at most 90 % off.',
            'ends_on.after_or_equal' => 'The end date must be today or later, and not before the start date.',
        ]);
    }

    private function authorizePromotion(Request $request, Promotion $promotion): void
    {
        abort_unless($request->user()->store?->store_id === $promotion->store_id, 404);
    }
}
