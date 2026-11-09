<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\Mock\MockVendors;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class VendorController extends Controller
{
    public function index(Request $request)
    {
        $vendors = MockVendors::all();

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
            ?? ($canUseDevOverride && $as === 'vendor' ? 1 : null);

        return view('vendors.index', compact('vendors', 'viewerRole', 'ownedVendorId'));
    }

    public function show(Request $request, int $id)
    {
        // Dummy data for the Vendor Profile as per the mockup requirements.
        // TODO(backend): replace with real vendor lookup; unknown ids must 404.
        $vendors = MockVendors::all();

        if (! array_key_exists($id, $vendors)) {
            throw new NotFoundHttpException;
        }

        $vendor = $vendors[$id];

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

        // Ownership: computed from the logged-in account (dummy vendor -> user map).
        // Demo-only: the developer account previewing ?as=vendor also gets the owner view
        // of vendor 1 so the owner UI can be reviewed without a store account.
        // Real buyer/seller/vendor accounts always derive ownership from their own account.
        // TODO(backend): use the real vendor->user ownership column.
        $isOwner = ($user !== null && $user->role === 'vendor' && $user->ownedVendorId() === $id)
            || ($canUseDevOverride && $as === 'vendor' && $id === 1);

        return view('vendor.show', compact('vendor', 'viewerRole', 'isOwner'));
    }

    public function products(Request $request)
    {
        $products = \App\Support\Mock\MockVendors::products();

        $user = $request->user();
        $canUseDevOverride = \App\Models\User::devOverrideAllowed($user);
        $as = $canUseDevOverride ? $request->query('as') : null;
        if ($as && ! in_array($as, ['guest', 'buyer', 'seller', 'vendor', 'admin', 'developer'], true)) {
            $as = null;
        }
        $role = $as ?? ($user?->role ?? 'guest');
        $mode = $user ? session('mode', 'buyer') : 'guest';
        $viewerRole = $as === 'seller' ? 'seller' : (($mode === 'seller') ? 'seller' : $role);

        // Ownership: computed from the logged-in account.
        // Demo-only: developer previewing ?as=vendor sees their own store (vendor 1).
        $ownedVendorId = $user?->ownedVendorId()
            ?? ($canUseDevOverride && $as === 'vendor' ? 1 : null);

        return view('vendors.products', compact('products', 'viewerRole', 'ownedVendorId'));
    }
}
