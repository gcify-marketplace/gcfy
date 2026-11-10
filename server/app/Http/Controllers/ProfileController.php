<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use App\Support\OrderPresenter;
use App\Support\ProductPresenter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        // Vendor accounts land on their own storefront (owner view), not the generic profile.
        // Demo-only: the developer account previewing ?as=vendor is treated as the owner of
        // vendor 1 so /profile renders the owner view during QA; the account itself is not a vendor.
        $canUseDevOverride = User::devOverrideAllowed($user);
        $previewAs = $canUseDevOverride ? $request->query('as') : null;
        $effectiveRole = $previewAs ?: $user?->role;

        if ($effectiveRole === 'vendor') {
            $owned = $canUseDevOverride && $previewAs === 'vendor'
                ? 1
                : $user?->ownedVendorId();

            if ($owned !== null) {
                $params = ['id' => $owned];
                if ($previewAs) {
                    $params['as'] = $previewAs;
                }

                return redirect()->route('vendor.show', $params);
            }
        }

        return view('profile.edit', [
            'user' => $user,
            // My Listings = products of the store this user owns (none if they have no store).
            'myListings' => ProductPresenter::products(
                ProductPresenter::query()->whereHas('store', fn ($q) => $q->where('owner_user_id', $user->user_id))->get()
            ),
            // My Purchases = this user's orders (one card per order; an order is one store).
            'purchaseOrders' => $purchases = OrderPresenter::forBuyer($user)->get()
                ->map(fn ($order) => OrderPresenter::buyerCard($order, $user))->all(),
            'totalPurchases' => count($purchases),
        ]);
    }

    public function show($id): View
    {
        // {id} is the store_id (the seller links on product pages are built from it).
        $store = Store::with(['owner.department.college', 'vendorProfile.vendorType'])->find((int) $id);

        if ($store === null) {
            abort(404);
        }

        $listings = ProductPresenter::query()->where('store_id', $store->store_id)
            ->whereNotIn('status', ['archived', 'draft'])->get();

        return view('profile.show', [
            'seller' => ProductPresenter::seller($store),
            'listings' => ProductPresenter::products($listings),
        ]);
    }

    /**
     * Update the user's banner color (placeholder - not persisted to DB yet).
     * TODO(backend): persist $request->input('banner_color') to users.banner_color
     * (requires migration adding banner_color column + User fillable).
     */
    public function updateBanner(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'banner_color' => ['required', 'string', 'regex:/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/'],
        ]);

        $user = $request->user();

        // TODO(backend): $user->banner_color = $validated['banner_color']; $user->save();

        return response()->json([
            'success' => true,
            'banner_color' => $validated['banner_color'],
        ]);
    }

    /**
     * Update the user's avatar (placeholder - file stored, path not persisted to DB yet).
     * TODO(backend): persist stored path to users.avatar (requires migration + User fillable).
     */
    public function updateAvatar(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'avatar' => ['required', 'image', 'max:2048'],
        ]);

        $path = $validated['avatar']->store('avatars', 'public');

        // TODO(backend): $request->user()->avatar = $path; $request->user()->save();

        return response()->json([
            'success' => true,
            'url' => Storage::disk('public')->url($path),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
