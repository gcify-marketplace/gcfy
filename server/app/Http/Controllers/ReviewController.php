<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\ReviewService;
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
}
