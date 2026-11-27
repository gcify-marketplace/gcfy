<?php

namespace App\Support;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\Store;
use App\Models\StoreContact;
use App\Models\StoreTransaction;
use App\Models\User;
use App\Services\MeetupService;
use App\Services\PayoutService;
use App\Services\ReturnService;
use Illuminate\Support\Facades\DB;

/**
 * Data for the Vendor Hub pages (vendor/*.blade.php) for ONE store: the logged-in vendor's.
 * Same array shapes the frontend's dummy arrays had, so the markup did not change.
 * A user without a store gets empty pages (null store).
 */
class VendorHub
{
    /** Vendor-facing order labels for the core order statuses. */
    public const STATUS_LABELS = ['to_pay' => 'Pending', 'pending_meetup' => 'Processing', 'completed' => 'Completed', 'cancelled' => 'Cancelled', 'refunded' => 'Refunded'];

    private const TONES = ['bg-rose-50 text-rose-700', 'bg-blue-50 text-blue-700', 'bg-amber-50 text-amber-700', 'bg-emerald-50 text-emerald-700', 'bg-violet-50 text-violet-700'];

    /** Product code shown where the frontend had a SKU (products has no SKU column): GC-00101. */
    public static function sku(int $productId): string
    {
        return 'GC-'.str_pad((string) $productId, 5, '0', STR_PAD_LEFT);
    }

    /** "GC-00101" or "101" -> 101 (null when it is neither). */
    public static function productIdFromSku(string $value): ?int
    {
        $value = strtoupper(trim($value));

        return preg_match('/^(?:GC-)?0*(\d{1,9})$/', $value, $m) ? (int) $m[1] : null;
    }

    private static function image(Product $p): string
    {
        $path = $p->images->firstWhere('is_primary', 1)?->path ?? $p->images->first()?->path;

        return $path ? asset(ltrim($path, '/')) : '';
    }

    // ---------------------------------------------------------------- dashboard

    public static function dashboard(User $user): array
    {
        $store = $user->store?->loadMissing(['vendorProfile', 'defaultMeetupZone.campus']);
        $id = $store?->store_id ?? 0;

        $completedSales = (float) DB::table('order_items AS oi')->join('orders AS o', 'o.order_id', '=', 'oi.order_id')
            ->where('o.store_id', $id)->where('o.status', 'completed')->sum(DB::raw('oi.quantity * oi.unit_price'));

        return [
            'vendor' => [
                'name' => $store?->store_name ?? $user->name,
                'location' => $store?->defaultMeetupZone ? $store->defaultMeetupZone->campus?->name.' Campus · '.$store->defaultMeetupZone->name : 'Not set',
                'company' => $store?->vendorProfile?->company_name ?? '—',
                'created_at' => $store?->created_at?->format('F Y') ?? '—',
            ],
            'activeProducts' => Product::where('store_id', $id)->where('status', 'active')->count(),
            'newProducts' => Product::where('store_id', $id)->where('posted_at', '>=', now()->startOfMonth())->count(),
            'totalSales' => $completedSales,
            'monthlyOrders' => Order::where('store_id', $id)->where('placed_at', '>=', now()->startOfMonth())->count(),
            'earnings' => (float) StoreTransaction::where('store_id', $id)->sum('amount'),
            'outstandingOrders' => Order::where('store_id', $id)->whereIn('status', ['to_pay', 'pending_meetup'])->count(),
            'unfulfilledItems' => (int) OrderItem::whereHas('order', fn ($q) => $q->where('store_id', $id)->whereIn('status', ['to_pay', 'pending_meetup']))->sum('quantity'),
            'pendingReviews' => Review::where('store_id', $id)->whereNull('seller_reply')->count(),
            'pendingPayouts' => $store ? PayoutService::held($store) : 0.0,
        ];
    }

    // ---------------------------------------------------------------- products / inventory

    /** Every product of the store except drafts the buyer never saw (archived included, for the status filter). */
    private static function productRows(?Store $store)
    {
        return $store === null ? collect() : Product::with(['category', 'images', 'meetupZone.campus'])
            ->where('store_id', $store->store_id)->orderByDesc('product_id')->get();
    }

    public static function products(?Store $store): array
    {
        return self::productRows($store)->map(fn (Product $p) => [
            'id' => $p->product_id,
            'name' => $p->name,
            'sku' => self::sku($p->product_id),
            'type' => $p->product_type === 'service' ? 'Digital' : 'Physical',
            'price' => (float) $p->price,
            'category' => $p->category?->name ?? '',
            'status' => ['active' => 'Active', 'draft' => 'Draft', 'archived' => 'Archived', 'sold' => 'Archived'][$p->status] ?? ucfirst($p->status),
            'description' => (string) $p->description,
            'image' => self::image($p),
        ])->all();
    }

    public static function inventory(?Store $store): array
    {
        return self::productRows($store)->whereIn('status', ['active', 'sold'])->map(fn (Product $p) => [
            'id' => $p->product_id,
            'name' => $p->name,
            'sku' => self::sku($p->product_id),
            'category' => $p->category?->name ?? '',
            'location' => $p->product_type === 'service' ? 'Digital Delivery' : ($p->meetupZone ? $p->meetupZone->name : 'Meet-up spot not set'),
            'stock' => (int) $p->stock_count,
            'price' => (float) $p->price,
        ])->values()->all();
    }

    // ---------------------------------------------------------------- orders

    public static function orders(?Store $store): array
    {
        if ($store === null) {
            return [];
        }

        return Order::with(['buyer', 'items.product', 'meetup.safeZone.campus', 'voucherRedemption', 'orderReturn'])
            ->where('store_id', $store->store_id)->orderByDesc('order_id')->get()
            ->map(function (Order $o) {
                $zone = $o->meetup?->safeZone;

                return [
                    'id' => $o->order_number,
                    'orderId' => $o->order_id,
                    'buyerId' => $o->buyer_id,
                    'customer' => $o->buyer?->name ?? 'Deleted user',
                    'date' => $o->placed_at?->toDateString(),
                    'dateLabel' => $o->placed_at?->format('M j, Y'),
                    'amount' => $o->total(),
                    'status' => self::STATUS_LABELS[$o->status] ?? ucfirst($o->status),
                    // Meet-up only (no shipping in the core design): ready once the seller confirms.
                    'fulfillment' => in_array($o->status, ['pending_meetup', 'completed'], true) ? 'Ready for pickup' : 'Unfulfilled',
                    'payment' => OrderPresenter::paymentLabel($o),
                    'delivery' => [
                        'type' => 'Pickup',
                        'label' => 'Campus meet-up',
                        'address' => $zone ? $zone->name.', '.($zone->campus?->name ?? '').' Campus, Gordon College' : 'Meet-up spot not set',
                        'eta' => match ($o->status) {
                            'completed' => 'Completed '.($o->completed_at?->format('M j, Y') ?? ''),
                            'cancelled' => 'Cancelled',
                            'pending_meetup' => $o->meetup?->scheduled_at ? 'Meet-up '.MeetupService::label($o->meetup->scheduled_at) : 'Waiting for the meet-up',
                            'refunded' => 'Returned and refunded',
                            default => 'Waiting for payment / confirmation',
                        },
                    ],
                    // Meet-up schedule + return request (MeetupService / ReturnService); forms post to /orders/{id}/meetup and /returns/{id}.
                    'meetupWhen' => MeetupService::label($o->meetup?->scheduled_at),
                    'meetupPlace' => $zone?->name,
                    'meetupDate' => $o->meetup?->scheduled_at?->format('Y-m-d') ?? now()->addDay()->toDateString(),
                    'meetupTime' => $o->meetup?->scheduled_at?->format('H:i') ?? '10:00',
                    'meetupNotes' => $o->meetup?->notes,
                    'canReschedule' => in_array($o->status, ['to_pay', 'pending_meetup'], true),
                    'fee' => (float) $o->platform_fee_amount,
                    'return' => ReturnService::present($o->orderReturn),
                    'items' => $o->items->map(fn (OrderItem $i) => [
                        'name' => $i->product?->name ?? 'Removed product',
                        'qty' => $i->quantity,
                        'price' => (float) $i->unit_price,
                    ])->all(),
                ];
            })->all();
    }

    // ---------------------------------------------------------------- reviews

    public static function reviews(?Store $store): array
    {
        if ($store === null) {
            return [];
        }

        return Review::with(['reviewer', 'product'])->where('store_id', $store->store_id)->orderByDesc('review_id')->get()
            ->map(fn (Review $r) => [
                'id' => $r->review_id,
                'name' => $r->reviewer->name,
                'initials' => mb_strtoupper(mb_substr($r->reviewer->first_name, 0, 1).mb_substr($r->reviewer->last_name, 0, 1)),
                'avatar' => Avatar::user($r->reviewer),
                'tone' => self::TONES[$r->reviewer_id % count(self::TONES)],
                'rating' => $r->rating,
                'item' => $r->product?->name ?? 'Store review',
                'date' => $r->created_at?->format('M j, Y'),
                'comment' => (string) $r->comment,
                'reply' => $r->seller_reply,
                'draft' => '',
            ])->all();
    }

    // ---------------------------------------------------------------- payouts

    public static function payouts(?Store $store): array
    {
        $default = $store?->paymentMethods()->orderByDesc('is_default')->orderBy('payment_method_id')->first();
        $earnings = $store ? (float) StoreTransaction::where('store_id', $store->store_id)->where('type', 'sale')->sum('amount') : 0.0;

        return [
            'minPayout' => PayoutService::MIN_PAYOUT,
            'balances' => [
                'available' => PayoutService::available($store),
                'pending' => $store ? PayoutService::held($store) : 0.0,
                'total' => $earnings,
                'account' => $default ? (PayoutService::PROVIDERS[$default->provider] ?? $default->provider).' '.PayoutService::mask($default->account_number) : 'Not set up yet',
                'accountMethod' => $default ? (PayoutService::PROVIDERS[$default->provider] ?? $default->provider) : null,
                'methodId' => $default?->payment_method_id,
            ],
            'payouts' => PayoutService::history($store),
        ];
    }

    // ---------------------------------------------------------------- store settings

    public static function storeSettings(User $user): array
    {
        $store = $user->store?->loadMissing(['vendorProfile', 'contacts', 'storeImages', 'defaultMeetupZone']);
        $contact = fn (string $type) => $store?->contacts->firstWhere('contact_type', $type);
        $phone = $contact('phone');
        $image = fn (string $type) => ($path = $store?->storeImages->firstWhere('image_type', $type)?->path) ? asset(ltrim($path, '/')) : null;

        return [
            'name' => $store?->store_name ?? $user->name,
            'email' => $contact('email')?->value ?? $user->email,
            'description' => (string) $store?->description,
            'instagram' => (string) $contact('instagram')?->value,
            'facebook' => (string) $contact('facebook')?->value,
            'company' => $store?->vendorProfile?->company_name ?? '',
            'address' => $store?->vendorProfile?->business_address ?? '',
            'contactPerson' => (string) ($phone?->label ?? $user->name),
            'secondContact' => (string) ($phone?->value ?? $user->phone),
            'companyType' => (string) ($store?->vendorProfile?->vendor_type_id ?? ''),
            'campus' => $store?->defaultMeetupZone?->campus_id === 2 ? 'Annex' : 'Main',
            'banner' => $image('banner'),
            'logo' => $image('logo'),
            'ecash' => PayoutService::methods($store),
        ];
    }

    /** Saves one store_contacts row per type (updates it, adds it, or removes it when blank). */
    public static function saveContact(Store $store, string $type, ?string $value, ?string $label = null): void
    {
        $value = $value !== null ? trim($value) : '';
        $row = StoreContact::where('store_id', $store->store_id)->where('contact_type', $type)->orderBy('contact_id')->first();

        if ($value === '') {
            $row?->delete();

            return;
        }

        if ($row) {
            $row->update(['value' => $value, 'label' => $label ?? $row->label]);
        } else {
            StoreContact::create(['store_id' => $store->store_id, 'contact_type' => $type, 'label' => $label, 'value' => $value]);
        }
    }
}
