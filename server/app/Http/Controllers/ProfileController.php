<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Campus;
use App\Models\Conversation;
use App\Models\Department;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\Store;
use App\Models\User;
use App\Models\UserPreference;
use App\Services\AccountService;
use App\Services\ChatService;
use App\Services\WishlistService;
use App\Support\OrderPresenter;
use App\Support\ProductPresenter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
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

        // Chats moved to the header bell (Messages tab) and /messages; old profile links go there.
        if ($request->query('tab') === 'messages') {
            return redirect()->route('messages.index');
        }

        // Vendor accounts land on their own storefront (owner view), not the generic profile.
        // Demo-only: the developer account previewing ?as=vendor is treated as the owner of
        // vendor 1 so /profile renders the owner view during QA; the account itself is not a vendor.
        $canUseDevOverride = User::devOverrideAllowed($user);
        $previewAs = $canUseDevOverride ? $request->query('as') : null;
        $effectiveRole = $previewAs ?: $user?->role;

        if ($effectiveRole === 'vendor') {
            if ($canUseDevOverride && $previewAs === 'vendor') {
                return redirect()->route('vendor.show', ['id' => 1, 'as' => 'vendor']);
            }

            $owned = $user?->ownedVendorId();

            return $owned !== null
                ? redirect()->route('vendor.show', ['id' => $owned])
                : redirect()->route('vendor.my-store');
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
            // Purchase card forms: reschedule (MeetupService) and return request (ReturnService).
            'orderForms' => OrderPresenter::forms(),
            // Settings form choices (departments grouped by college = "Program"), and the account overview count.
            'departments' => Department::with('college')->orderBy('college_id')->orderBy('name')->get(),
            'campuses' => Campus::orderBy('campus_id')->get(),
            'totalRated' => Review::where('reviewer_id', $user->user_id)->count(),
            // Notification tab (table notifications), Messages tab (buyer chats), Wishlist tab (wishlist_items).
            'profileNotifications' => $user->gcfyNotifications()->orderByDesc('notification_id')->limit(50)->get()
                ->map(fn ($n) => [
                    'id' => $n->notification_id,
                    'group' => match ($n->type) {
                        'promotion' => 'promotion', 'order' => 'orders', default => 'updates'
                    },
                    'title' => $n->title,
                    'message' => $n->message,
                    'href' => $n->link_url,
                    'time' => $n->created_at?->format('M j, g:i A'),
                    'read' => (int) $n->is_read === 1,
                    'archived' => $n->archived_at !== null,
                ])->all(),
            'wishlist' => ProductPresenter::products(ProductPresenter::query()
                ->whereIn('product_id', WishlistService::ids($user))->get()),
        ]);
    }

    /**
     * /u/{id}: a store's public profile ({id} = store_id). People have their own page, /people/{user},
     * because a user_id and a store_id can be the same number and used to open the wrong page.
     */
    public function show($id): View|RedirectResponse
    {
        $store = Store::with(['owner.department.college', 'owner.preference', 'vendorProfile.vendorType'])->find((int) $id);

        if ($store !== null) {
            $listings = ProductPresenter::query()->where('store_id', $store->store_id)
                ->whereNotIn('status', ['archived', 'draft'])->get();

            return view('profile.show', [
                'seller' => ProductPresenter::seller($store),
                'listings' => ProductPresenter::products($listings),
            ]);
        }

        // Old links that passed a user_id (no store with that number): send them to the person page.
        abort_unless(User::whereKey((int) $id)->exists(), 404);

        return redirect()->route('people.show', (int) $id);
    }

    /**
     * /people/{user}: a member's profile as other members see it (login required).
     * Shows trust signals like C2C marketplaces do (joined date, completed orders, reviews written, own store)
     * and never contact details (phone, e-mail, student ID). A store that already has an order or chat with
     * this person gets a Message button; nobody else does (no free buyer-to-buyer messaging).
     */
    public function person(Request $request, User $user): View
    {
        abort_if($user->status === 'closed', 404);

        $user->load(['department.college', 'preference', 'store.vendorProfile']);
        $viewer = $request->user();

        $reviews = Review::with('store')->where('reviewer_id', $user->user_id)
            ->latest('created_at')->limit(3)->get();

        // Message button: only the viewer's store, and only with someone it already deals with.
        $message = null;
        $viewerStore = $viewer->store;
        if ($viewerStore !== null && $viewer->user_id !== $user->user_id) {
            $conversation = \App\Models\Conversation::where('buyer_id', $user->user_id)->where('store_id', $viewerStore->store_id)->first();
            $lastOrder = \App\Models\Order::where('buyer_id', $user->user_id)->where('store_id', $viewerStore->store_id)->latest('order_id')->first();
            if ($conversation !== null) {
                $message = ['url' => route('messages.index', ['conversation' => $conversation->conversation_id])];
            } elseif ($lastOrder !== null) {
                $message = ['action' => route('orders.contact-buyer', $lastOrder->order_id)];
            }
        }

        $store = $user->store;

        return view('profile.person', [
            'person' => [
                'id' => $user->user_id,
                'name' => $user->name,
                'type' => $user->user_type === 'vendor' ? 'Partner Vendor' : ucfirst((string) $user->user_type),
                'program' => $user->department?->name,
                'college' => $user->department?->college?->name,
                'bio' => $user->bio,
                'avatar' => $user->profile_photo_path,
                'banner_color' => $user->preference?->banner_color ?? '#E5E7EB',
                'joined' => $user->created_at?->format('F Y'),
                'completed_orders' => \App\Models\Order::where('buyer_id', $user->user_id)->where('status', 'completed')->count(),
                'reviews_count' => Review::where('reviewer_id', $user->user_id)->count(),
            ],
            'reviews' => $reviews->map(fn (Review $r) => [
                'rating' => (int) $r->rating,
                'comment' => $r->comment,
                'store' => $r->store?->store_name,
                'date' => $r->created_at?->format('M j, Y'),
            ])->all(),
            'store' => $store ? [
                'name' => $store->store_name,
                'url' => $store->vendorProfile ? route('vendor.show', $store->store_id) : route('profile.show', $store->store_id),
            ] : null,
            'message' => $message,
            'isSelf' => $viewer->user_id === $user->user_id,
        ]);
    }

    /** Profile banner color -> user_preferences.banner_color (1:1 row, created on first save). */
    public function updateBanner(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'banner_color' => ['required', 'string', 'regex:/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/'],
        ]);

        UserPreference::updateOrCreate(
            ['user_id' => $request->user()->user_id],
            ['banner_color' => $validated['banner_color']],
        );

        return response()->json([
            'success' => true,
            'banner_color' => $validated['banner_color'],
        ]);
    }

    /** Profile photo -> storage/app/public/avatars, path saved in users.profile_photo_path (old file removed). */
    public function updateAvatar(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $user = $request->user();
        $old = $user->profile_photo_path;
        $path = $validated['avatar']->store('avatars', 'public');

        $user->forceFill(['profile_photo_path' => $path])->save();

        if ($old && str_starts_with($old, 'avatars/')) {
            Storage::disk('public')->delete($old);
        }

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
        // forceFill with an explicit list: first_name, last_name, and student_id_number are immutable.
        $allowed = Arr::except(
            Arr::only($request->validated(), ProfileUpdateRequest::FIELDS),
            ['first_name', 'last_name', 'student_id_number']
        );
        $request->user()->forceFill($allowed);

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit', ['tab' => 'settings'])->with('status', 'profile-updated');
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

        // Deleted when there is no history, otherwise closed (records kept). Rules in AccountService.
        // Checked first (open orders refuse it), then log out BEFORE deleting: logout() saves the
        // remember token, which would insert a deleted user again.
        AccountService::assertCanClose($user);
        Auth::logout();
        $result = AccountService::close($user);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/')->with('status', $result === 'deleted' ? 'Your account was deleted.' : 'Your account was closed. Your past orders stay on record.');
    }
}
