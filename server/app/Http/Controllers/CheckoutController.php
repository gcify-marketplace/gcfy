<?php

namespace App\Http\Controllers;

use App\Models\Campus;
use App\Models\CampusSafeZone;
use App\Models\CartItem;
use App\Services\CartService;
use App\Services\MeetupService;
use App\Services\OrderService;
use App\Services\VoucherService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    /** Session key: the cart lines the buyer selected before "Check Out". */
    public const SELECTED_KEY = 'checkout_items';

    /** Payment choices shown on the page (values = OrderService::PAYMENT_MODES keys). */
    private const PAYMENT_OPTIONS = [
        ['value' => 'cash', 'label' => 'Cash on Meet-up'],
        ['value' => 'gcash', 'label' => 'GCash'],
    ];

    public function index(Request $request): View
    {
        $user = $request->user()->loadMissing('campus');

        // The cart's "Check Out" sends the selected lines (?items=3,5); they are kept in the session until
        // the order is placed. No list = every available line.
        if ($request->has('items')) {
            $ids = array_values(array_filter(array_map('intval', explode(',', (string) $request->query('items')))));
            $request->session()->put(self::SELECTED_KEY, $ids ?: null);
        }
        $selected = $request->session()->get(self::SELECTED_KEY);

        // The order summary = the buyer's available (selected) cart lines (same keys the view used before).
        $items = collect(CartService::items($user))
            ->where('availability', 'available')
            ->when($selected !== null, fn ($lines) => $lines->whereIn('id', $selected))
            ->map(fn (array $line) => [
                'id' => $line['id'],
                'name' => $line['name'],
                'price' => $line['price'],
                'quantity' => $line['qty'],
                'seller_name' => $line['shop'],
                'variation' => $line['variation'],
                'image' => $line['image'],
                'stock' => $line['stock'],
                'url' => $line['url'],
            ])->values()->all();

        $subtotal = array_sum(array_map(fn (array $i) => $i['price'] * $i['quantity'], $items));

        // Promo code applied in the cart (session). Checked again here; an invalid one is dropped.
        $voucher = VoucherService::sessionQuote($request, $selected);

        return view('checkout.index', [
            'order' => [
                'items' => $items,
                'shipping_fee' => 0, // PLACEHOLDER: delivery/shipping is not in the core design (meet-up only)
                'gc_discount' => $voucher['discount'] ?? 0, // promo code (vouchers)
                'voucher_code' => $voucher['code'] ?? null,
                'total' => $subtotal - ($voucher['discount'] ?? 0),
            ],
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'campus' => $user->campus?->name ?? 'Main',
                'delivery_location' => null,
            ],
            // Phone + campus are needed for the meet-up; ask for them inline if missing.
            'profileComplete' => filled($user->phone) && $user->campus_id !== null,
            'meetupSpots' => self::meetupSpots(),
            'paymentOptions' => self::PAYMENT_OPTIONS,
            'meetupSlots' => MeetupService::slots(),
            'meetupDays' => (int) config('gcfy.meetup_days_ahead'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $profileComplete = filled($user->phone) && $user->campus_id !== null;

        $validated = $request->validate([
            'payment_mode' => ['required', 'string', Rule::in(array_column(self::PAYMENT_OPTIONS, 'value'))],
            'meetup_location' => ['required', 'string', 'max:255', Rule::exists('campus_safe_zones', 'name')->where('is_active', 1)],
            // Only asked when the profile is missing them (State B of the page).
            'phone' => [$profileComplete ? 'nullable' : 'required', 'string', 'max:30'],
            'campus' => [$profileComplete ? 'nullable' : 'required', Rule::exists('campuses', 'name')],
        ] + MeetupService::rules());

        if (! $profileComplete) {
            $user->phone = $validated['phone'];
            $user->campus_id = Campus::where('name', $validated['campus'])->value('campus_id');
            $user->save();
        }

        $zone = CampusSafeZone::where('name', $validated['meetup_location'])->firstOrFail();
        // Preferred meet-up time (optional; the seller can confirm or reschedule it).
        $meetup = ['at' => MeetupService::when($validated['meetup_date'] ?? null, $validated['meetup_time'] ?? null), 'notes' => $validated['meetup_notes'] ?? null];

        // The summary's quantity steppers and Remove buttons: lines[cart_item_id] = quantity for every line still shown.
        // They are saved to the cart first, so the order matches what the buyer saw.
        $selected = $request->session()->get(self::SELECTED_KEY);
        if ($request->has('lines')) {
            $lines = $request->validate(['lines' => ['array'], 'lines.*' => ['integer', 'min:1', 'max:999']])['lines'] ?? [];
            if ($lines === []) {
                return redirect()->route('checkout.index')->with('status', 'You removed every item. Add something to your cart first.');
            }
            $owned = CartItem::with('product')->whereIn('cart_item_id', array_keys($lines))
                ->whereHas('cart', fn ($q) => $q->where('user_id', $user->user_id))->get();
            try {
                foreach ($owned as $line) {
                    if ((int) $lines[$line->cart_item_id] !== (int) $line->quantity) {
                        CartService::update($line, (int) $lines[$line->cart_item_id]);
                    }
                }
            } catch (ValidationException $e) {
                return redirect()->route('checkout.index')->with('status', collect($e->errors())->flatten()->first());
            }
            $selected = $owned->pluck('cart_item_id')->map(fn ($id) => (int) $id)->all();
        }

        // Totals, prices and stock are all recomputed on the server; the page's numbers are not trusted.
        try {
            $orders = OrderService::placeFromCart($user, $validated['payment_mode'], $zone,
                $request->session()->get(VoucherService::SESSION_KEY), $selected, $meetup);
            $request->session()->forget([VoucherService::SESSION_KEY, self::SELECTED_KEY]);
        } catch (ValidationException $e) {
            // e.g. empty cart or not enough stock: show the reason at the top of the page.
            return redirect()->route('checkout.index')->with('status', $e->errors()['cart'][0] ?? $e->getMessage());
        }

        $numbers = $orders->pluck('order_number')->implode(', ');

        return redirect()
            ->route('checkout.index')
            ->with('status', "Order placed! Tracking number(s): {$numbers}. Meet the seller at {$zone->name}".($meetup['at'] ? ' on '.MeetupService::label($meetup['at']) : '').'. Track it in My Purchases.');
    }

    /** Active safe zones, in the shape the meet-up picker uses. */
    private static function meetupSpots(): array
    {
        return CampusSafeZone::with('campus')->where('is_active', 1)->orderBy('safe_zone_id')->get()
            ->map(fn (CampusSafeZone $zone) => [
                'name' => $zone->name,
                'address_text' => ($zone->campus?->name ?? '').' Campus, Gordon College, Olongapo City',
            ])->all();
    }
}
