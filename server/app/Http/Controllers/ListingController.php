<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\ListingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// The "Create / Edit Listing" modal (sent as FormData with fetch) and the owner buttons on the product page.
class ListingController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $this->ensureCanSell($request);
        $data = $this->validated($request, isNew: true);

        $product = ListingService::save($request->user(), $data, $request->file('images', []));

        return response()->json(['redirect' => route('products.show', $product->product_id), 'message' => 'Listing published.'], 201);
    }

    public function update(Request $request, Product $product): JsonResponse
    {
        $this->ensureCanSell($request);
        abort_unless(ListingService::owns($request->user(), $product), 403, 'You can only edit your own listings.');
        $data = $this->validated($request, isNew: false);

        ListingService::save($request->user(), $data, $request->file('images', []), $request->input('keep_images', []), $product);

        return response()->json(['redirect' => route('products.show', $product->product_id), 'message' => 'Listing updated.']);
    }

    /** "Mark as sold" and "Delete" (= archive: orders keep pointing to the product, ON DELETE RESTRICT). */
    public function updateStatus(Request $request, Product $product): RedirectResponse
    {
        abort_unless(ListingService::owns($request->user(), $product), 403, 'You can only change your own listings.');
        $status = $request->validate(['status' => ['required', Rule::in(['active', 'sold', 'archived'])]])['status'];

        $product->update(['status' => $status]);

        // From the product page (which disappears once archived) go to My Listings; from the Seller Hub, stay.
        return $status === 'archived' && $request->input('return') !== 'back'
            ? redirect()->route('profile.edit', ['tab' => 'listings'])->with('status', "\"{$product->name}\" was removed from the marketplace.")
            : back()->with('status', "\"{$product->name}\" is now {$status}.");
    }

    /** Inventory page: save one row's stock count (JSON, from the "Save" button). */
    public function updateStock(Request $request, Product $product): JsonResponse
    {
        abort_unless(ListingService::owns($request->user(), $product), 403, 'You can only change your own listings.');
        $stock = $request->validate(['stock' => ['required', 'integer', 'min:0', 'max:100000']])['stock'];

        $product->update(['stock_count' => $stock]);

        return response()->json(['stock' => $product->stock_count, 'message' => "Stock for \"{$product->name}\" saved."]);
    }

    /** Pending vendors (not approved yet) and suspended users cannot sell. */
    private function ensureCanSell(Request $request): void
    {
        abort_unless($request->user()->status === 'active', 403, 'Your account must be active to post listings.');
    }

    private function validated(Request $request, bool $isNew): array
    {
        $kept = count($request->input('keep_images', []));

        return $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string', 'max:500'],
            'price' => ['required', 'numeric', 'gt:0', 'max:99999999'],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'category' => ['required', Rule::in(Category::pluck('name')->all())],
            'location' => ['required', Rule::in(array_keys(ListingService::LOCATIONS))],
            'locationCustom' => ['nullable', 'required_if:location,custom', 'string', 'max:255'],
            'condition' => ['required', Rule::in(array_keys(ListingService::CONDITIONS))],
            'mainTag' => ['required', 'string', 'max:50'],
            'images' => [$isNew || $kept === 0 ? 'required' : 'nullable', 'array', 'max:8'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'keep_images' => ['nullable', 'array'],
            'keep_images.*' => ['string'],
        ], [
            'images.required' => 'Add at least one image.',
            'images.*.max' => 'Each image must be 5MB or smaller.',
            'category.in' => 'Select a product category.',
            'price.gt' => 'Enter a price greater than zero.',
            'mainTag.required' => 'Add a main tag.',
        ]);
    }
}
