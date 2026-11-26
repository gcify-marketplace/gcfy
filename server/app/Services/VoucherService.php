<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Store;
use App\Models\User;
use App\Models\Voucher;
use App\Models\VoucherRedemption;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Promo codes (vouchers + voucher_redemptions).
 *
 *   store voucher (store_id set)  -> only that store's items count, discount goes on that store's order
 *   platform voucher (store_id NULL, e.g. GCFY10) -> the whole cart counts, discount goes on the biggest order
 *   percent -> subtotal x value %, fixed -> value pesos (never more than the subtotal)
 *
 * A code works while it is between starts_at and ends_at, under its usage_limit, once per buyer,
 * and when the counted subtotal reaches min_purchase. The cart only previews it; checkout checks
 * everything again inside the order transaction and saves one voucher_redemptions row (max one per order).
 */
class VoucherService
{
    /** Session key that keeps the code the buyer applied in the cart until checkout. */
    public const SESSION_KEY = 'cart_voucher';

    /** Vendor Hub form type <-> vouchers.discount_type */
    public const TYPES = ['percentage' => 'percent', 'fixed' => 'fixed'];

    public static function find(string $code): ?Voucher
    {
        return Voucher::where('code', strtoupper(trim($code)))->first();
    }

    /**
     * Discount for a set of cart lines. $lines: [['store_id' => int, 'price' => float, 'qty' => int], ...]
     *
     * @return array{voucher: Voucher, store_id: ?int, eligible_subtotal: float, discount: float}
     *
     * @throws ValidationException
     */
    public static function quote(User $buyer, string $code, array $lines): array
    {
        $fail = fn (string $message) => throw ValidationException::withMessages(['code' => $message]);

        $voucher = self::find($code);
        if ($voucher === null) {
            $fail('That code is not valid.');
        }

        $now = CarbonImmutable::now();
        if ($voucher->starts_at !== null && $voucher->starts_at->gt($now)) {
            $fail('This code starts on '.$voucher->starts_at->format('M j, Y').'.');
        }
        if ($voucher->ends_at !== null && $voucher->ends_at->lte($now)) {
            $fail('This code has expired.');
        }
        if ($voucher->usage_limit !== null && self::usageCount($voucher) >= $voucher->usage_limit) {
            $fail('This code has reached its usage limit.');
        }
        if (self::usedBy($voucher, $buyer)) {
            $fail('You already used this code.');
        }

        if ($lines === []) {
            $fail('Select at least one item in your cart first.');
        }

        $counted = $voucher->store_id === null ? $lines : array_values(array_filter($lines, fn ($l) => (int) $l['store_id'] === $voucher->store_id));
        if ($counted === []) {
            $fail('This code is only for items from '.($voucher->store?->store_name ?? 'another store').'.');
        }

        $subtotal = round(array_sum(array_map(fn ($l) => (float) $l['price'] * (int) $l['qty'], $counted)), 2);
        if ($subtotal < (float) $voucher->min_purchase) {
            $fail('Spend at least ₱'.number_format((float) $voucher->min_purchase, 2).' to use this code.');
        }

        return [
            'voucher' => $voucher,
            'store_id' => $voucher->store_id,
            'eligible_subtotal' => $subtotal,
            'discount' => self::discount($voucher, $subtotal),
        ];
    }

    /**
     * The code saved in the session, quoted against the buyer's available cart lines.
     * Returns null (and forgets the code) when there is none or it no longer works.
     *
     * @return array{code:string, title:string, discount:float, store_id:?int, type:string, value:float, min_purchase:float}|null
     */
    public static function sessionQuote(Request $request, ?array $onlyIds = null): ?array
    {
        $code = $request->session()->get(self::SESSION_KEY);
        if (! $code || ! $request->user()) {
            return null;
        }

        try {
            return self::present(self::quote($request->user(), $code, self::cartLines($request->user(), $onlyIds)));
        } catch (ValidationException) {
            $request->session()->forget(self::SESSION_KEY);

            return null;
        }
    }

    /** Available cart lines in the shape quote() reads. */
    public static function cartLines(User $buyer, ?array $onlyIds = null): array
    {
        return collect(CartService::items($buyer))
            ->where('availability', 'available')
            ->when($onlyIds !== null, fn ($c) => $c->whereIn('id', $onlyIds))
            ->map(fn ($l) => ['store_id' => $l['seller_id'], 'price' => $l['price'], 'qty' => $l['qty']])
            ->values()->all();
    }

    /** What the cart / checkout pages show (the rule values let the cart recount when the selection changes). */
    public static function present(array $quote): array
    {
        $v = $quote['voucher'];

        return [
            'code' => $v->code,
            'title' => $v->title,
            'discount' => $quote['discount'],
            'store_id' => $v->store_id,
            'type' => $v->discount_type,
            'value' => (float) $v->discount_value,
            'min_purchase' => (float) $v->min_purchase,
        ];
    }

    public static function discount(Voucher $voucher, float $subtotal): float
    {
        $amount = $voucher->discount_type === 'percent'
            ? $subtotal * (float) $voucher->discount_value / 100
            : (float) $voucher->discount_value;

        return round(min($amount, $subtotal), 2);
    }

    /**
     * Checkout: put the voucher on the right order (inside OrderService's transaction).
     *
     * @param  Collection<int, Order>  $orders  orders just placed (items loaded)
     */
    public static function redeem(User $buyer, string $code, $orders): ?VoucherRedemption
    {
        // Lock the voucher row so two buyers can't both take the last use.
        Voucher::where('code', strtoupper(trim($code)))->lockForUpdate()->first();

        $lines = [];
        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                $lines[] = ['store_id' => $order->store_id, 'price' => (float) $item->unit_price, 'qty' => $item->quantity];
            }
        }

        $quote = self::quote($buyer, $code, $lines);

        $order = $quote['store_id'] !== null
            ? $orders->firstWhere('store_id', $quote['store_id'])
            : $orders->sortByDesc(fn (Order $o) => $o->subtotal())->first();

        return VoucherRedemption::create([
            'voucher_id' => $quote['voucher']->voucher_id,
            'order_id' => $order->order_id,
            'discount_amount' => min($quote['discount'], $order->subtotal()),
        ]);
    }

    public static function usageCount(Voucher $voucher): int
    {
        return VoucherRedemption::where('voucher_id', $voucher->voucher_id)->count();
    }

    public static function usedBy(Voucher $voucher, User $buyer): bool
    {
        return VoucherRedemption::where('voucher_id', $voucher->voucher_id)
            ->whereHas('order', fn ($q) => $q->where('buyer_id', $buyer->user_id))->exists();
    }

    // ---------------------------------------------------------------- Vendor Hub "Promotions" (codes)

    /** Codes that have not ended yet, in the shape vendor/promotions.blade.php uses. */
    public static function rows(?Store $store): array
    {
        if ($store === null) {
            return [];
        }

        $totals = DB::table('voucher_redemptions')
            ->select('voucher_id', DB::raw('COUNT(*) AS uses'), DB::raw('SUM(discount_amount) AS granted'))
            ->groupBy('voucher_id')->get()->keyBy('voucher_id');

        return $store->vouchers()
            ->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>', now()))
            ->orderBy('voucher_id')->get()
            ->map(fn (Voucher $v) => [
                'id' => $v->voucher_id,
                'code' => $v->code,
                'title' => $v->title,
                'type' => array_search($v->discount_type, self::TYPES, true) ?: 'percentage',
                'value' => (float) $v->discount_value,
                'minPurchase' => (float) $v->min_purchase,
                'startDate' => $v->starts_at?->format('Y-m-d') ?? $v->created_at?->format('Y-m-d'),
                'endDate' => $v->ends_at?->format('Y-m-d'),
                'ongoing' => $v->ends_at === null,
                'usageLimit' => $v->usage_limit,
                'usageCount' => (int) ($totals[$v->voucher_id]->uses ?? 0),
                'discountGranted' => (float) ($totals[$v->voucher_id]->granted ?? 0),
            ])->all();
    }

    /** All-time usage of the store's codes (including ended ones). */
    public static function stats(?Store $store): array
    {
        $row = $store === null ? null : DB::table('voucher_redemptions AS r')
            ->join('vouchers AS v', 'v.voucher_id', '=', 'r.voucher_id')
            ->where('v.store_id', $store->store_id)
            ->selectRaw('COUNT(*) AS uses, COALESCE(SUM(r.discount_amount), 0) AS granted')->first();

        return ['usage' => (int) ($row->uses ?? 0), 'discount' => (float) ($row->granted ?? 0)];
    }

    /** @param  array{code:string, title:string, type:string, value:float, minPurchase:float, startDate:string, endDate:?string, ongoing:bool, usageLimit:?int}  $data */
    /** $store = null: a platform-wide code (vouchers.store_id NULL), created by an admin. */
    public static function save(?Store $store, array $data, ?Voucher $voucher = null): Voucher
    {
        $voucher ??= new Voucher(['store_id' => $store?->store_id]);
        $voucher->fill([
            'store_id' => $store?->store_id,
            'code' => strtoupper(trim($data['code'])),
            'title' => trim($data['title']),
            'discount_type' => self::TYPES[$data['type']],
            'discount_value' => round((float) $data['value'], 2),
            'min_purchase' => round((float) ($data['minPurchase'] ?? 0), 2),
            'usage_limit' => $data['usageLimit'] ?? null,
            'starts_at' => CarbonImmutable::parse($data['startDate'])->startOfDay(),
            'ends_at' => ! empty($data['ongoing']) || empty($data['endDate']) ? null : CarbonImmutable::parse($data['endDate'])->endOfDay(),
        ])->save();

        return $voucher;
    }

    /** "Deactivate" ends the code now; redemptions stay for the records. */
    public static function deactivate(Voucher $voucher): void
    {
        $voucher->forceFill(['ends_at' => now()])->save();
    }
}
