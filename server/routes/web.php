<?php

use App\Http\Controllers\BuyNowController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HelpbotController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OrderMeetupController;
use App\Http\Controllers\OrderReturnController;
use App\Http\Controllers\OrderStatusController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\StoreReportController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\Vendor\HubController as VendorHubController;
use App\Http\Controllers\Vendor\VoucherController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

Route::view('/about', 'about.index')->name('about');
Route::view('/academic-integrity', 'about.academic-integrity')->name('academic-integrity');
Route::view('/blog', 'about.blog')->name('blog');
Route::view('/legal', 'about.legal')->name('about.legal');
Route::view('/terms', 'about.terms')->name('about.terms');
Route::view('/privacy', 'about.privacy')->name('about.privacy');
Route::view('/cookie-settings', 'about.cookie-settings')->name('about.cookie-settings');
Route::view('/cookie-statement', 'about.cookie-statement')->name('about.cookie-statement');
Route::view('/copyright', 'about.copyright')->name('about.copyright');

// Support pages (guest-accessible).
Route::get('/support/help-center', [SupportController::class, 'helpCenter'])->name('support.help-center');
Route::get('/support/customer-support', [SupportController::class, 'customerSupport'])->name('support.customer-support');
Route::get('/support/contact', [SupportController::class, 'contact'])->name('support.contact');
Route::post('/support/contact', [SupportController::class, 'send'])->middleware('throttle:5,1')->name('support.contact.send');
Route::get('/support/articles/{slug}', [SupportController::class, 'article'])->name('support.article');
// GC Campus Helpbot: guests too, max 10 messages a minute per user / IP (free AI models are rate-limited).
Route::post('/support/helpbot', HelpbotController::class)->middleware('throttle:10,1')->name('support.helpbot');
Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::view('/organizations', 'organization.index')->name('organizations.index');

// Organization management (admin/developer only).
Route::middleware(['auth', 'can:manage-organizations'])->group(function () {
    Route::put('/organizations/{organization}', [OrganizationController::class, 'update'])->name('organizations.update');
    Route::post('/organizations/{organization}/events', [OrganizationController::class, 'storeEvent'])->name('organizations.events.store');
});

// One profile page per CCS organization. {slug} must match a key in the
// $organizations array inside organization/show.blade.php (unknown slugs 404).
Route::get('/organizations/{slug}', [OrganizationController::class, 'show'])->name('organizations.show');
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/vendors', [VendorController::class, 'index'])->name('vendors.index');
Route::get('/vendors/products', [VendorController::class, 'products'])->name('vendors.products');
Route::get('/u/{id}', [ProfileController::class, 'show'])->name('profile.show');
// A person (member) profile: always a user_id, never a store id. Login required (buyers are not public).
Route::get('/people/{user}', [ProfileController::class, 'person'])->middleware('auth')->name('people.show');

// Vendor Hub (dashboard pages). MUST stay above the /vendor/{id} storefront
// wildcard, otherwise /vendor/dashboard is swallowed as an {id}.
// Every page shows the logged-in user's OWN store (VendorHub); there is no store id in these URLs.
Route::middleware(['auth', 'verified', 'vendor.approved'])->prefix('vendor')->name('vendor.')->group(function () {
    Route::get('/my-store', [VendorHubController::class, 'myStore'])->name('my-store');
    Route::get('/dashboard', [VendorHubController::class, 'dashboard'])->name('dashboard');
    Route::get('/products', [VendorHubController::class, 'products'])->name('products');
    Route::post('/products', [VendorHubController::class, 'saveProduct'])->name('products.store');
    Route::post('/products/{product}', [VendorHubController::class, 'saveProduct'])->name('products.update');
    Route::patch('/products/{product}/archive', [VendorHubController::class, 'archiveProduct'])->name('products.archive');
    Route::get('/inventory', [VendorHubController::class, 'inventory'])->name('inventory');
    Route::get('/inventory/template.csv', [VendorHubController::class, 'inventoryTemplate'])->name('inventory.template');
    Route::post('/inventory/import', [VendorHubController::class, 'inventoryImport'])->middleware('throttle:10,1')->name('inventory.import');
    Route::get('/orders', [VendorHubController::class, 'orders'])->name('orders');
    Route::get('/promotions', [VoucherController::class, 'index'])->name('promotions');
    Route::post('/promotions', [VoucherController::class, 'store'])->name('promotions.store');
    Route::put('/promotions/{voucher}', [VoucherController::class, 'update'])->name('promotions.update');
    Route::patch('/promotions/{voucher}/deactivate', [VoucherController::class, 'deactivate'])->name('promotions.deactivate');
    Route::get('/messages', [ChatController::class, 'inbox'])->name('messages');
    Route::get('/reviews', [VendorHubController::class, 'reviews'])->name('reviews');
    Route::get('/payouts', [VendorHubController::class, 'payouts'])->name('payouts');
    Route::get('/store-settings', [VendorHubController::class, 'storeSettings'])->name('store-settings');
    Route::post('/store-settings', [VendorHubController::class, 'saveStoreSettings'])->name('store-settings.update');
    Route::get('/user-settings', [VendorHubController::class, 'userSettings'])->name('user-settings');
    Route::patch('/user-settings', [VendorHubController::class, 'saveUserSettings'])->name('user-settings.update');
});

Route::get('/vendor/{id}', [VendorController::class, 'show'])->name('vendor.show');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Profile header: banner color -> user_preferences.banner_color, avatar -> users.profile_photo_path.
    Route::post('/profile/update-banner', [ProfileController::class, 'updateBanner'])->name('profile.update-banner');
    // Header bell & profile notifications (table notifications).
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'read'])->name('notifications.read');
    Route::post('/notifications/{notification}/archive', [NotificationController::class, 'archive'])->name('notifications.archive');
    Route::post('/notifications/{notification}/restore', [NotificationController::class, 'restore'])->name('notifications.restore');
    Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])->name('notifications.destroy');

    Route::post('/profile/update-avatar', [ProfileController::class, 'updateAvatar'])->name('profile.update-avatar');
});

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::view('/products/buy', 'products.buy')->name('products.buy');
Route::view('/products/cart', 'products.cart')->name('products.cart');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

// Cart actions (carts + cart_items). Logged-in, verified users only.
Route::middleware(['auth', 'verified'])->group(function () {
    // Order status flow (buyer / seller / admin; rules in OrderStatusService)
    Route::patch('/orders/{order}/status', OrderStatusController::class)->name('orders.status');
    // Seller/vendor -> buyer chat from an order (ChatService::startWithBuyer)
    Route::post('/orders/{order}/contact-buyer', [ChatController::class, 'startWithBuyer'])->middleware('throttle:20,1')->name('orders.contact-buyer');
    // Meet-up date / time / place (logistics, rules in MeetupService)
    Route::patch('/orders/{order}/meetup', OrderMeetupController::class)->name('orders.meetup');
    // Returns & Refunds (order_returns, rules in ReturnService)
    Route::post('/orders/{order}/return', [OrderReturnController::class, 'store'])->middleware('throttle:10,1')->name('orders.return');
    Route::patch('/returns/{return}', [OrderReturnController::class, 'update'])->name('returns.update');

    Route::post('/cart/items', [CartController::class, 'store'])->name('cart.items.store');
    // Buy Now: add to cart + open checkout with only this line selected
    Route::post('/buy-now/{product}', BuyNowController::class)->name('buy-now');
    Route::patch('/cart/items/{cartItem}', [CartController::class, 'update'])->name('cart.items.update');
    Route::delete('/cart/items/{cartItem}', [CartController::class, 'destroy'])->name('cart.items.destroy');
    // Promo code box (vouchers; rules in VoucherService). Throttled so codes can't be guessed quickly.
    Route::post('/cart/voucher', [CartController::class, 'applyVoucher'])->middleware('throttle:10,1')->name('cart.voucher.apply');
    Route::delete('/cart/voucher', [CartController::class, 'removeVoucher'])->name('cart.voucher.remove');

    // Listings: create / edit (modal, FormData) and owner status buttons (rules in ListingService)
    Route::post('/listings', [ListingController::class, 'store'])->name('listings.store');
    Route::post('/listings/{product}', [ListingController::class, 'update'])->name('listings.update');
    Route::patch('/listings/{product}/status', [ListingController::class, 'updateStatus'])->name('listings.status');
    Route::patch('/listings/{product}/stock', [ListingController::class, 'updateStock'])->name('listings.stock');
    Route::post('/reviews/{review}/reply', [ReviewController::class, 'reply'])->name('reviews.reply');

    // Wishlist hearts (wishlist_items; WishlistService)
    Route::post('/wishlist/{product}', [WishlistController::class, 'toggle'])->middleware('throttle:60,1')->name('wishlist.toggle');

    // Product review (one per completed order; rules in ReviewService)
    Route::post('/products/{product}/reviews', [ReviewController::class, 'store'])->name('products.reviews.store');

    // "Report Seller" -> store_reports (rules in StoreReportService; admins review them at /admin/reports)
    Route::post('/stores/{store}/reports', [StoreReportController::class, 'store'])->middleware('throttle:5,1')->name('stores.reports.store');

    // Buyer <-> store chat (conversations, messages, user_blocks; rules in ChatService)
    // /messages: one inbox for both sides (tabs All / Buying / Selling).
    Route::get('/messages', [ChatController::class, 'all'])->name('messages.index');
    Route::post('/messages/start', [ChatController::class, 'start'])->middleware('throttle:20,1')->name('messages.start');
    Route::get('/messages/{conversation}', [ChatController::class, 'show'])->name('messages.show');
    Route::post('/messages/{conversation}', [ChatController::class, 'send'])->middleware('throttle:30,1')->name('messages.send');
    Route::post('/messages/{conversation}/read', [ChatController::class, 'read'])->name('messages.read');
    Route::post('/messages/{conversation}/unread', [ChatController::class, 'unread'])->name('messages.unread');
    Route::post('/messages/{conversation}/block', [ChatController::class, 'block'])->name('messages.block');
});

Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->middleware('verified')->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('verified')->name('checkout.store');
});

require __DIR__.'/auth.php';

require __DIR__.'/buyer.php';
require __DIR__.'/seller.php';
require __DIR__.'/admin.php';

if (app()->environment('local')) {
    Route::view('/dev/empty-state', 'dev.empty-state')->name('dev.empty-state');
}
