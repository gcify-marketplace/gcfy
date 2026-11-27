<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Support\Avatar;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Product reviews (core design rules):
 *   - only a buyer with a COMPLETED order that contains the product may review it
 *   - one review per order (reviews.order_id)
 *   - the average, count and 5-to-1 breakdown are computed from the rows (3NF: never stored)
 */
class ReviewService
{
    /** The buyer's completed, not-yet-reviewed order that contains this product (or null). */
    public static function reviewableOrder(User $user, Product $product): ?Order
    {
        return Order::where('buyer_id', $user->user_id)
            ->where('status', 'completed')
            ->whereHas('items', fn ($q) => $q->where('product_id', $product->product_id))
            ->whereDoesntHave('review')
            ->orderByDesc('completed_at')
            ->first();
    }

    /**
     * Why the form is (not) shown: 'can' | 'own' | 'reviewed' | 'no-order'.
     * Guests are handled by the view (@guest).
     */
    public static function eligibility(User $user, Product $product): string
    {
        if ($product->store->owner_user_id === $user->user_id) {
            return 'own';
        }

        if (self::reviewableOrder($user, $product) !== null) {
            return 'can';
        }

        $reviewed = Review::where('reviewer_id', $user->user_id)->where('product_id', $product->product_id)->exists();

        return $reviewed ? 'reviewed' : 'no-order';
    }

    public static function create(User $user, Product $product, int $rating, ?string $comment): Review
    {
        $order = self::reviewableOrder($user, $product);
        abort_if($order === null, 403, 'You can review a product after you complete an order for it.');

        $review = Review::create([
            'order_id' => $order->order_id,
            'reviewer_id' => $user->user_id,
            'store_id' => $order->store_id,
            'product_id' => $product->product_id,
            'rating' => $rating,
            'comment' => $comment !== null && trim($comment) !== '' ? trim($comment) : null,
        ]);

        NotificationService::reviewPosted($review);

        return $review;
    }

    /** ['average' => 4.5, 'count' => 2, 'breakdown' => [5 => 1, 4 => 1, 3 => 0, 2 => 0, 1 => 0]] */
    public static function summary(Product $product): array
    {
        // SELECT rating, COUNT(*) FROM reviews WHERE product_id = ? GROUP BY rating
        $counts = DB::table('reviews')->where('product_id', $product->product_id)
            ->select('rating', DB::raw('COUNT(*) AS total'))->groupBy('rating')->pluck('total', 'rating');

        $breakdown = [];
        foreach ([5, 4, 3, 2, 1] as $stars) {
            $breakdown[$stars] = (int) ($counts[$stars] ?? 0);
        }

        $count = array_sum($breakdown);
        $sum = array_sum(array_map(fn ($stars, $n) => $stars * $n, array_keys($breakdown), $breakdown));

        return ['average' => $count > 0 ? round($sum / $count, 1) : 0.0, 'count' => $count, 'breakdown' => $breakdown];
    }

    /** Newest first, in the shape the reviews component already uses. */
    public static function list(Product $product): array
    {
        return Review::with('reviewer')->where('product_id', $product->product_id)->orderByDesc('review_id')->get()
            ->map(fn (Review $r) => [
                'id' => $r->review_id,
                'name' => $r->reviewer->name,
                'initials' => mb_strtoupper(mb_substr($r->reviewer->first_name, 0, 1).mb_substr($r->reviewer->last_name, 0, 1)),
                'avatar' => Avatar::user($r->reviewer),
                'rating' => $r->rating,
                'date' => $r->created_at?->diffForHumans() ?? '',
                'comment' => (string) $r->comment,
                'reply' => $r->seller_reply,
            ])->all();
    }
}
