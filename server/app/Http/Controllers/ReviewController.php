<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use App\Services\ReviewService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

// "Write a review" on the product page. Rules live in ReviewService.
class ReviewController extends Controller
{
    public function store(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:500'],
        ], [
            'rating.required' => 'Please choose a star rating first.',
        ]);

        ReviewService::create($request->user(), $product, (int) $data['rating'], $data['comment'] ?? null);

        return redirect()->to(route('products.show', $product->product_id).'#reviews')->with('review', 'saved');
    }

    /** Seller Hub "Reviews": the store owner answers a review (reviews.seller_reply). */
    public function reply(Request $request, Review $review): RedirectResponse|JsonResponse
    {
        abort_unless($review->store->owner_user_id === $request->user()->user_id, 403, 'You can only reply to reviews of your own store.');
        $message = $request->validate(['reply' => ['required', 'string', 'max:500']])['reply'];

        $review->update(['seller_reply' => trim($message), 'seller_replied_at' => now()]);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Reply posted.', 'reply' => $review->seller_reply]);
        }

        return back()->with('status', 'Reply posted.');
    }
}
