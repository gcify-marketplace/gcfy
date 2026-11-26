<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\VendorPresenter;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index(Request $request)
    {
        $vendors = VendorPresenter::all();
        $options = VendorPresenter::options();

        $user = $request->user();
        $canUseDevOverride = User::devOverrideAllowed($user);
        $as = $canUseDevOverride ? $request->query('as') : null;
        if ($as && ! in_array($as, ['guest', 'buyer', 'seller', 'vendor', 'admin', 'developer'], true)) {
            $as = null;
        }
        $role = $as ?? ($user?->role ?? 'guest');
        $mode = $user ? session('mode', 'buyer') : 'guest';
        $viewerRole = $as === 'seller' ? 'seller' : (($mode === 'seller') ? 'seller' : $role);

        // "Your store" badge source: the account's owned-vendor map never from client input.
        // Demo-only: a developer previewing ?as=vendor sees their own store (vendor 1).
        $ownedVendorId = $user?->ownedVendorId()
            ?? ($canUseDevOverride && $as === 'vendor' ? VendorPresenter::demoVendorId() : null);

        return view('vendors.index', compact('vendors', 'viewerRole', 'ownedVendorId') + $options);
    }

    public function show(Request $request, int $id)
    {
        // Only partner vendors (stores with a vendor profile) have a vendor page; anything else is 404.
        $store = VendorPresenter::vendors()->where('store_id', $id)->firstOrFail();
        $vendor = VendorPresenter::vendor($store, withProducts: true);

        // Reuse the exact role resolution the navbar uses (see components/layout/header.blade.php).
        // ?as= override is developer-only; everyone else's role is fixed by the account.
        $user = $request->user();
        $canUseDevOverride = User::devOverrideAllowed($user);
        $as = $canUseDevOverride ? $request->query('as') : null;
        if ($as && ! in_array($as, ['guest', 'buyer', 'seller', 'vendor', 'admin', 'developer'], true)) {
            $as = null;
        }
        $role = $as ?? ($user?->role ?? 'guest');
        $mode = $user ? session('mode', 'buyer') : 'guest';
        $viewerRole = $as === 'seller' ? 'seller' : (($mode === 'seller') ? 'seller' : $role);

        // Ownership: stores.owner_user_id. Demo-only: the developer previewing ?as=vendor gets the
        // owner view of the first directory vendor so the owner UI can be reviewed.
        $isOwner = ($user !== null && $store->owner_user_id === $user->user_id)
            || ($canUseDevOverride && $as === 'vendor' && $id === VendorPresenter::demoVendorId());

        return view('vendor.show', compact('vendor', 'viewerRole', 'isOwner'));
    }

    public function products(Request $request)
    {
        $products = VendorPresenter::products();
        $options = VendorPresenter::options();
        $vendorsById = collect(VendorPresenter::all())
            ->mapWithKeys(fn ($v) => [(string) $v['id'] => ['name' => $v['name'], 'logo' => $v['logo']]])
            ->all();

        $user = $request->user();
        $canUseDevOverride = User::devOverrideAllowed($user);
        $as = $canUseDevOverride ? $request->query('as') : null;
        if ($as && ! in_array($as, ['guest', 'buyer', 'seller', 'vendor', 'admin', 'developer'], true)) {
            $as = null;
        }
        $role = $as ?? ($user?->role ?? 'guest');
        $mode = $user ? session('mode', 'buyer') : 'guest';
        $viewerRole = $as === 'seller' ? 'seller' : (($mode === 'seller') ? 'seller' : $role);

        // Ownership: computed from the logged-in account.
        // Demo-only: developer previewing ?as=vendor sees the first directory vendor as their store.
        $ownedVendorId = $user?->ownedVendorId()
            ?? ($canUseDevOverride && $as === 'vendor' ? VendorPresenter::demoVendorId() : null);

        return view('vendors.products', compact('products', 'viewerRole', 'ownedVendorId', 'vendorsById') + $options);
    }
}
