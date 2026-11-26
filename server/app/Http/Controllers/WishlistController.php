<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\WishlistService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

// POST /wishlist/{product}: heart button (save / un-save). JSON for the fetch buttons, redirect for plain forms.
class WishlistController extends Controller
{
    public function toggle(Request $request, Product $product): JsonResponse|RedirectResponse
    {
        $saved = WishlistService::toggle($request->user(), $product);
        $message = $saved ? 'Saved to your wishlist.' : 'Removed from your wishlist.';

        return $request->expectsJson()
            ? response()->json(['saved' => $saved, 'message' => $message])
            : $this->backTo($request)->with('status', $message);
    }
}
