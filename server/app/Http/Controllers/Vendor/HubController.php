<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\CampusSafeZone;
use App\Models\Category;
use App\Models\Product;
use App\Models\StoreImage;
use App\Models\UserPreference;
use App\Models\VendorProfile;
use App\Models\VendorType;
use App\Services\InventoryImportService;
use App\Services\ListingService;
use App\Support\OrderPresenter;
use App\Support\VendorHub;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

// Vendor Hub pages on real data for the logged-in vendor's store (App\Support\VendorHub).
// Promotions = Vendor\VoucherController, Messages = ChatController, payouts / e-wallets = StoreMoneyController.
class HubController extends Controller
{
    public function dashboard(Request $request): View
    {
        return view('vendor.dashboard', ['hub' => VendorHub::dashboard($request->user())]);
    }

    /** Ensure the logged-in vendor has a Store + VendorProfile, then open their storefront. */
    public function myStore(Request $request): RedirectResponse
    {
        $store = ListingService::storeFor($request->user());

        return redirect()->route('vendor.show', $store->store_id);
    }

    // ---------------------------------------------------------------- products

    public function products(Request $request): View
    {
        return view('vendor.products', [
            'products' => VendorHub::products($request->user()->store),
            'categories' => Category::orderBy('name')->pluck('name')->all(),
        ]);
    }

    /** POST /vendor/products (new) or POST /vendor/products/{product} (edit). FormData: name, type, price, category, description, image? */
    public function saveProduct(Request $request, ?Product $product = null): JsonResponse
    {
        if ($product !== null) {
            abort_unless(ListingService::owns($request->user(), $product), 404);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'type' => ['required', Rule::in(['Physical', 'Digital'])],
            'price' => ['required', 'numeric', 'gt:0', 'max:99999999'],
            'category' => ['required', Rule::exists('categories', 'name')],
            'description' => ['nullable', 'string', 'max:500'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], ['price.gt' => 'Enter a price greater than zero.', 'category.exists' => 'Choose a category from the list.']);

        $product = DB::transaction(function () use ($request, $data, $product) {
            $fields = [
                'name' => trim($data['name']),
                'description' => $data['description'] ?? null,
                'price' => $data['price'],
                'category_id' => Category::where('name', $data['category'])->value('category_id'),
                'product_type' => $data['type'] === 'Digital' ? 'service' : 'physical',
            ];

            if ($product === null) {
                $store = ListingService::storeFor($request->user());
                // New products start with 0 in stock; the vendor sets the count in Inventory.
                $product = Product::create($fields + [
                    'store_id' => $store->store_id,
                    'status' => 'active',
                    'stock_count' => 0,
                    'meetup_zone_id' => $store->default_meetup_zone_id,
                ]);
            } else {
                $product->update($fields);
            }

            if ($request->hasFile('image')) {
                $path = 'storage/'.$request->file('image')->store('listings', 'public');
                $product->images()->update(['is_primary' => 0]);
                $product->images()->create(['path' => $path, 'is_primary' => 1, 'sort_order' => -1]);
            }

            return $product;
        });

        $row = collect(VendorHub::products($request->user()->fresh()->store))->firstWhere('id', $product->product_id);

        return response()->json([
            'message' => $request->route('product') ? 'Product updated.' : 'Product added. Set its stock in Inventory.',
            'product' => $row,
        ], $request->route('product') ? 200 : 201);
    }

    public function archiveProduct(Request $request, Product $product): JsonResponse
    {
        abort_unless(ListingService::owns($request->user(), $product), 404);
        $product->update(['status' => 'archived']);

        return response()->json(['message' => 'Product archived.']);
    }

    // ---------------------------------------------------------------- inventory

    public function inventory(Request $request): View
    {
        return view('vendor.inventory', ['inventory' => VendorHub::inventory($request->user()->store)]);
    }

    public function inventoryTemplate(Request $request): Response
    {
        $store = ListingService::storeFor($request->user());

        return response(InventoryImportService::template($store), 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="gcfy-stock-'.now()->format('Y-m-d').'.csv"',
        ]);
    }

    public function inventoryImport(Request $request): JsonResponse
    {
        $request->validate(['file' => ['required', 'file', 'mimes:csv,txt', 'max:1024']], [
            'file.mimes' => 'Upload a .csv file (in Excel: File > Save As > CSV).',
        ]);

        $store = $request->user()->store;
        abort_if($store === null, 422, 'Add a product first.');

        $updated = InventoryImportService::import($store, $request->file('file'));

        return response()->json(['message' => count($updated).' product'.(count($updated) === 1 ? '' : 's').' updated.', 'updated' => $updated]);
    }

    // ---------------------------------------------------------------- orders, reviews, payouts

    public function orders(Request $request): View
    {
        return view('vendor.orders', ['orders' => VendorHub::orders($request->user()->store), 'orderForms' => OrderPresenter::forms()]);
    }

    public function reviews(Request $request): View
    {
        $reviews = VendorHub::reviews($request->user()->store);
        $ratings = collect($reviews)->pluck('rating');

        return view('vendor.reviews', [
            'reviews' => $reviews,
            'summary' => ['average' => $ratings->isEmpty() ? 0 : round($ratings->avg(), 1), 'total' => $ratings->count()],
        ]);
    }

    public function payouts(Request $request): View
    {
        return view('vendor.payouts', VendorHub::payouts($request->user()->store));
    }

    // ---------------------------------------------------------------- store settings

    public function storeSettings(Request $request): View
    {
        return view('vendor.store-settings', [
            'storeSettings' => VendorHub::storeSettings($request->user()),
            'vendorTypes' => VendorType::orderBy('name')->pluck('name', 'vendor_type_id')->all(),
        ]);
    }

    /** POST /vendor/store-settings (FormData so the logo / banner files can come along). */
    public function saveStoreSettings(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:190'],
            'description' => ['nullable', 'string', 'max:500'],
            'instagram' => ['nullable', 'string', 'max:190'],
            'facebook' => ['nullable', 'string', 'max:190'],
            'company' => ['required', 'string', 'max:150'],
            'address' => ['required', 'string', 'max:255'],
            'contactPerson' => ['nullable', 'string', 'max:100'],
            'secondContact' => ['nullable', 'string', 'max:30'],
            'companyType' => ['nullable', 'integer', Rule::exists('vendor_types', 'vendor_type_id')],
            'campus' => ['required', Rule::in(['Main', 'Annex'])],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'banner' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], ['company.required' => 'Enter the company name.', 'address.required' => 'Enter the business address.']);

        $store = ListingService::storeFor($request->user());

        DB::transaction(function () use ($request, $data, $store) {
            $campusId = $data['campus'] === 'Annex' ? 2 : 1;
            $zoneId = $store->defaultMeetupZone?->campus_id === $campusId
                ? $store->default_meetup_zone_id
                : CampusSafeZone::where('campus_id', $campusId)->where('is_active', 1)->orderBy('safe_zone_id')->value('safe_zone_id');

            $store->update(['store_name' => trim($data['name']), 'description' => $data['description'] ?? null, 'default_meetup_zone_id' => $zoneId]);

            VendorProfile::updateOrCreate(['store_id' => $store->store_id], [
                'company_name' => trim($data['company']),
                'business_address' => trim($data['address']),
                'vendor_type_id' => $data['companyType'] ?? null,
            ]);

            VendorHub::saveContact($store, 'email', $data['email'] ?? null);
            VendorHub::saveContact($store, 'instagram', $data['instagram'] ?? null);
            VendorHub::saveContact($store, 'facebook', $data['facebook'] ?? null);
            VendorHub::saveContact($store, 'phone', $data['secondContact'] ?? null, $data['contactPerson'] ?? null);

            foreach (['logo', 'banner'] as $type) {
                if ($request->hasFile($type)) {
                    $path = 'storage/'.$request->file($type)->store('stores', 'public');
                    $old = StoreImage::where('store_id', $store->store_id)->where('image_type', $type)->get();
                    foreach ($old as $image) {
                        if (str_starts_with($image->path, 'storage/stores/')) {
                            Storage::disk('public')->delete(substr($image->path, strlen('storage/')));
                        }
                        $image->delete();
                    }
                    StoreImage::create(['store_id' => $store->store_id, 'image_type' => $type, 'path' => $path, 'sort_order' => $type === 'logo' ? 0 : 1]);
                }
            }
        });

        return response()->json(['message' => 'Store settings saved.', 'storeSettings' => VendorHub::storeSettings($request->user()->fresh())]);
    }

    // ---------------------------------------------------------------- user settings

    public function userSettings(Request $request): View
    {
        $user = $request->user();

        return view('vendor.user-settings', [
            'account' => [
                'name' => $user->name,
                'email' => $user->email,
                'notifyOrders' => (bool) ($user->preference?->notify_orders ?? 1),
                'notifyLowStock' => (bool) ($user->preference?->notify_low_stock ?? 1),
            ],
        ]);
    }

    public function saveUserSettings(Request $request): JsonResponse
    {
        $user = $request->user();
        $changingPassword = filled($request->input('currentPassword')) || filled($request->input('password'));

        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:190', Rule::unique('users', 'email')->ignore($user->user_id, 'user_id')],
            'currentPassword' => [$changingPassword ? 'required' : 'nullable', 'current_password'],
            'password' => [$changingPassword ? 'required' : 'nullable', 'string', 'min:8', 'confirmed'],
            'notifyOrders' => ['boolean'],
            'notifyLowStock' => ['boolean'],
        ], ['currentPassword.current_password' => 'The current password is incorrect.'], ['password_confirmation' => 'confirmation']);

        $parts = preg_split('/\s+/', trim($data['name']), 2);
        $user->first_name = $parts[0];
        $user->last_name = $parts[1] ?? $user->last_name;

        $emailChanged = strcasecmp($user->email, $data['email']) !== 0;
        if ($emailChanged) {
            $user->email = $data['email'];
            $user->email_verified_at = null;
        }
        if ($changingPassword) {
            $user->password = Hash::make($data['password']);
        }
        $user->save();

        UserPreference::updateOrCreate(['user_id' => $user->user_id], [
            'notify_orders' => (int) ($data['notifyOrders'] ?? true),
            'notify_low_stock' => (int) ($data['notifyLowStock'] ?? true),
        ]);

        if ($emailChanged) {
            $user->sendEmailVerificationNotification();
        }

        return response()->json([
            'message' => $emailChanged ? 'Saved. Check your new email for the verification link.' : 'Account settings saved.',
            'redirect' => $emailChanged ? route('verification.notice') : null,
        ]);
    }
}
