<?php

namespace App\Support;

use App\Models\CampusSafeZone;
use App\Models\Order;
use App\Models\PayoutRequest;
use App\Models\Product;
use App\Models\Review;
use App\Models\Store;
use App\Models\StoreTransaction;
use App\Services\PayoutService;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Data for the Seller Hub pages (dashboard, products, inventory, reviews, payout),
 * in the same array shapes the views used with the old MockSellerListings / dummy arrays.
 * Everything is for ONE store: the logged-in user's (null = no store yet -> empty pages).
 */
class SellerHub
{
    /** products.item_condition -> the listing modal's condition words */
    public const CONDITION_LABELS = [
        'brand_new' => 'Brand New',
        'like_new' => 'Like New',
        'annotated_good' => 'Good',
        'heavily_used' => 'Fair',
    ];

    /** A stock count under this is "low stock" (same rule the inventory page uses). */
    public const LOW_STOCK = 5;

    private const TONES = [
        'bg-brand/10 text-brand', 'bg-violet-50 text-violet-700', 'bg-emerald-50 text-emerald-700', 'bg-red-50 text-red-700',
        'bg-blue-50 text-blue-700', 'bg-cyan-50 text-cyan-700', 'bg-rose-50 text-rose-700', 'bg-orange-50 text-orange-700',
        'bg-amber-50 text-amber-700', 'bg-indigo-50 text-indigo-700',
    ];

    private const DONUT_COLORS = ['#0B5D34', '#3F8A5E', '#6CA984', '#9CC8B2', '#D2E7DB'];

    // ---------------------------------------------------------------- listings

    /** The store's listings (archived ones are left out), newest first. */
    public static function listings(?Store $store): array
    {
        if ($store === null) {
            return [];
        }

        return Product::with(['category', 'images', 'meetupZone'])
            ->where('store_id', $store->store_id)
            ->where('status', '!=', 'archived')
            ->withSum(['orderItems as sold_qty' => fn ($q) => $q->whereHas('order', fn ($o) => $o->where('status', 'completed'))], 'quantity')
            ->orderByDesc('product_id')
            ->get()
            ->map(fn (Product $p) => self::listing($p))
            ->all();
    }

    public static function listing(Product $p): array
    {
        $images = $p->images->pluck('path')->map(fn ($path) => ProductPresenter::src($path))->all();

        return [
            'id' => $p->product_id,
            'name' => $p->name,
            'category' => $p->category?->name ?? 'Other',
            'stock' => (int) $p->stock_count,
            'price' => (float) $p->price,
            'status' => match ($p->status) {
                'sold' => 'Sold',
                'draft' => 'Draft',
                default => 'Active',
            },
            'condition' => self::CONDITION_LABELS[$p->item_condition] ?? 'Good',
            'tag' => $p->course_code_tag ?: ($p->category?->name ?? 'Other'),
            'posted' => $p->posted_at?->format('M j, Y'),
            'description' => (string) $p->description,
            'image' => ProductPresenter::src($p->images->firstWhere('is_primary', 1)?->path) ?: ($images[0] ?? null),
            'images' => $images,
            'sold' => (int) ($p->sold_qty ?? 0),
            'location' => match ($p->meetupZone?->campus_id) {
                1 => 'GC Main Campus',
                2 => 'GC Annex Campus',
                default => 'Olongapo City',
            },
        ];
    }

    /** Initials tile used where the frontend shows a product "avatar". */
    public static function avatar(?array $listing): array
    {
        $name = trim((string) ($listing['name'] ?? '?'));
        $words = preg_split('/\s+/', $name) ?: [$name];
        $initials = mb_strtoupper(mb_substr($words[0], 0, 1).mb_substr($words[1] ?? $words[0], isset($words[1]) ? 0 : 1, 1));

        return ['initials' => $initials, 'tone' => self::TONES[((int) ($listing['id'] ?? 0)) % count(self::TONES)]];
    }

    /** What the edit modal needs (listingsById), with the real photos. */
    public static function listingPayload(array $listing): array
    {
        return [
            'id' => $listing['id'],
            'name' => $listing['name'],
            'description' => $listing['description'],
            'price' => $listing['price'],
            'stock' => $listing['stock'],
            'category' => $listing['category'],
            'condition' => $listing['condition'],
            'mainTag' => $listing['tag'],
            'tag' => $listing['tag'],
            'location' => $listing['location'],
            'status' => $listing['status'],
            'images' => $listing['images'],
        ];
    }

    public static function listingsById(array $listings): array
    {
        return collect($listings)->mapWithKeys(fn ($l) => [$l['id'] => self::listingPayload($l)])->all();
    }

    // ---------------------------------------------------------------- dashboard

    public static function dashboard(?Store $store, array $listings): array
    {
        $today = CarbonImmutable::today();
        $start = $today->subDays(13);          // 14 days including today
        $prevStart = $start->subDays(14);

        $storeId = $store?->store_id ?? 0;

        // Completed sales per order = SUM(quantity * unit_price) (3NF: computed, not stored).
        $completed = DB::table('orders AS o')
            ->join('order_items AS oi', 'oi.order_id', '=', 'o.order_id')
            ->where('o.store_id', $storeId)->where('o.status', 'completed')
            ->groupBy('o.order_id', 'o.completed_at')
            ->select('o.order_id', 'o.completed_at', DB::raw('SUM(oi.quantity * oi.unit_price) AS total'))
            ->get()
            ->map(fn ($r) => ['day' => substr((string) $r->completed_at, 0, 10), 'total' => (float) $r->total]);

        $salesIn = fn ($from, $to) => $completed->filter(fn ($r) => $r['day'] >= $from->toDateString() && $r['day'] <= $to->toDateString())->sum('total');
        $ordersIn = fn ($from, $to) => Order::where('store_id', $storeId)->whereBetween('placed_at', [$from->startOfDay(), $to->endOfDay()]);

        $sales = $salesIn($start, $today);
        $prevSales = $salesIn($prevStart, $start->subDay());
        $orders = $ordersIn($start, $today)->count();
        $prevOrders = $ordersIn($prevStart, $start->subDay())->count();
        $customers = $ordersIn($start, $today)->distinct()->count('buyer_id');
        $prevCustomers = $ordersIn($prevStart, $start->subDay())->distinct()->count('buyer_id');

        // Chart: one point per day, same SVG box as the frontend (x 56..520, baseline y 172, top y 20).
        $days = collect(range(0, 13))->map(fn ($i) => $start->addDays($i));
        $daily = $days->map(fn ($d) => $completed->where('day', $d->toDateString())->sum('total'));
        $axisMax = self::niceMax((float) $daily->max());
        $chartPoints = $days->map(fn ($d, $i) => [
            'x' => round(56 + $i * (464 / 13), 1),
            'y' => round(172 - ($daily[$i] / $axisMax) * 152, 1),
            'date' => $d->format('M j, Y'),
            'sales' => $daily[$i],
        ])->all();

        $every = fn (int $step) => collect(range(0, 13, $step))->mapWithKeys(fn ($i) => [$i => $days[$i]->format('M j')])->all();

        return [
            'stats' => [
                'sales' => $sales, 'salesTrend' => self::trend($sales, $prevSales),
                'orders' => $orders, 'ordersTrend' => self::trend($orders, $prevOrders),
                'customers' => $customers, 'customersTrend' => self::trend($customers, $prevCustomers),
            ],
            'rangeLabel' => $start->format('M j').' – '.$today->format('M j, Y'),
            'chartPoints' => $chartPoints,
            'pointsAttr' => collect($chartPoints)->map(fn ($p) => $p['x'].','.$p['y'])->implode(' '),
            'axisTicks' => collect([0, 1, 2, 3, 4])->mapWithKeys(fn ($k) => [(int) (172 - $k * 38) => self::short($axisMax * $k / 4)])->all(),
            'everyOtherDayIndexes' => array_keys($every(2)),
            'everyThirdDayIndexes' => array_keys($every(3)),
            'axisLabels' => $every(2),
            'axisLabelsCompact' => $every(3),
            'categories' => self::topCategories($storeId),
            'topSelling' => self::topProducts($storeId, $listings),
            'recentOrders' => self::recentOrders($storeId),
            'activity' => self::activity($storeId, $listings),
            'lowStockCount' => count(array_filter($listings, fn ($l) => $l['stock'] > 0 && $l['stock'] < self::LOW_STOCK)),
        ];
    }

    /** "+12% vs previous 14 days" */
    public static function trend(float $now, float $before): string
    {
        if ($before <= 0) {
            return $now > 0 ? 'New this period' : 'No activity yet';
        }

        $pct = round(($now - $before) / $before * 100);

        return ($pct >= 0 ? '+' : '').$pct.'% vs previous 14 days';
    }

    /** A round number above the highest day, so the 4 grid lines get nice labels. */
    public static function niceMax(float $max): float
    {
        if ($max <= 0) {
            return 2000;
        }

        foreach ([100, 200, 400, 800, 1000, 2000, 4000, 6000, 8000, 10000, 20000, 40000, 80000, 100000] as $nice) {
            if ($max <= $nice) {
                return $nice;
            }
        }

        return ceil($max / 100000) * 100000;
    }

    /** 8000 -> "8k", 1500 -> "1.5k", 250 -> "250" */
    public static function short(float $value): string
    {
        return $value >= 1000 ? rtrim(rtrim(number_format($value / 1000, 1), '0'), '.').'k' : (string) (int) round($value);
    }

    /** Completed sales per category (top 4 + Others), with percentages and the donut gradient. */
    private static function topCategories(int $storeId): array
    {
        $rows = DB::table('order_items AS oi')
            ->join('orders AS o', 'o.order_id', '=', 'oi.order_id')
            ->join('products AS p', 'p.product_id', '=', 'oi.product_id')
            ->join('categories AS c', 'c.category_id', '=', 'p.category_id')
            ->where('o.store_id', $storeId)->where('o.status', 'completed')
            ->groupBy('c.category_id', 'c.name')
            ->orderByDesc('total')
            ->select('c.name', DB::raw('SUM(oi.quantity * oi.unit_price) AS total'))
            ->get();

        $total = (float) $rows->sum('total');
        if ($total <= 0) {
            return ['total' => 0, 'items' => [], 'gradient' => '#E5E7EB 0 100%'];
        }

        $items = $rows->take(4)->map(fn ($r) => ['label' => $r->name, 'value' => (float) $r->total]);
        if ($rows->count() > 4) {
            $items->push(['label' => 'Others', 'value' => (float) $rows->slice(4)->sum('total')]);
        }

        $at = 0.0;
        $parts = [];
        $items = $items->values()->map(function ($item, $i) use ($total, &$at, &$parts) {
            $pct = round($item['value'] / $total * 100, 1);
            $color = self::DONUT_COLORS[$i] ?? '#D2E7DB';
            $parts[] = "{$color} {$at}% ".($at + $pct).'%';
            $at += $pct;

            return [$item['label'], rtrim(rtrim(number_format($pct, 1), '0'), '.').'%', $color];
        })->all();

        return ['total' => $total, 'items' => $items, 'gradient' => implode(', ', $parts)];
    }

    /** Best sellers by completed quantity. */
    private static function topProducts(int $storeId, array $listings): array
    {
        $byId = collect($listings)->keyBy('id');

        return DB::table('order_items AS oi')
            ->join('orders AS o', 'o.order_id', '=', 'oi.order_id')
            ->join('products AS p', 'p.product_id', '=', 'oi.product_id')
            ->where('o.store_id', $storeId)->where('o.status', 'completed')
            ->groupBy('p.product_id', 'p.name')
            ->orderByDesc('sold')
            ->limit(5)
            ->select('p.product_id', 'p.name', DB::raw('SUM(oi.quantity) AS sold'), DB::raw('SUM(oi.quantity * oi.unit_price) AS revenue'))
            ->get()
            ->map(fn ($r) => [
                'listing' => $byId->get($r->product_id) ?? ['id' => $r->product_id, 'name' => $r->name],
                'sold' => (int) $r->sold,
                'revenue' => (float) $r->revenue,
            ])->all();
    }

    private static function recentOrders(int $storeId): array
    {
        return Order::with(['buyer', 'items.product'])->where('store_id', $storeId)->orderByDesc('order_id')->limit(5)->get()
            ->map(function (Order $o) {
                $first = $o->items->first();
                $qty = (int) $o->items->sum('quantity');

                return [
                    'id' => $o->order_number,
                    'customer' => $o->buyer->name,
                    'listing' => ['id' => $first?->product_id, 'name' => $first?->product?->name ?? 'Item'],
                    'item' => ($first?->product?->name ?? 'Item').($o->items->count() > 1 ? ' + '.($o->items->count() - 1).' more' : ($qty > 1 ? ' × '.$qty : '')),
                    'amount' => $o->total(),
                    'status' => OrderPresenter::SELLER_STATUS[$o->status] ?? $o->status,
                    'date' => $o->placed_at?->format('M j, Y'),
                ];
            })->all();
    }

    /** Recent Activity: built from real events (orders placed/completed, reviews, low stock). */
    private static function activity(int $storeId, array $listings): array
    {
        $events = collect();

        foreach (Order::with('buyer')->where('store_id', $storeId)->orderByDesc('placed_at')->limit(5)->get() as $o) {
            $events->push(['text' => 'New order received', 'sub' => "Order {$o->order_number} from {$o->buyer->name}", 'at' => $o->placed_at, 'icon' => 'cart']);
            if ($o->completed_at) {
                $events->push(['text' => 'Order completed', 'sub' => "Order {$o->order_number}", 'at' => $o->completed_at, 'icon' => 'box']);
            }
        }

        foreach (Review::with('product')->where('store_id', $storeId)->orderByDesc('created_at')->limit(5)->get() as $r) {
            $events->push(['text' => 'Review received', 'sub' => "{$r->rating} stars for ".($r->product?->name ?? 'your store'), 'at' => $r->created_at, 'icon' => 'star']);
        }

        foreach (array_filter($listings, fn ($l) => $l['stock'] > 0 && $l['stock'] < self::LOW_STOCK) as $l) {
            $events->push(['text' => 'Low stock alert', 'sub' => "{$l['name']} — only {$l['stock']} left", 'at' => null, 'icon' => 'alert']);
        }

        return $events
            ->sortByDesc(fn ($e) => $e['at']?->timestamp ?? PHP_INT_MAX) // alerts first: they are "now"
            ->take(5)
            ->map(fn ($e) => $e + ['time' => $e['at'] ? $e['at']->diffForHumans(short: true) : 'Now'])
            ->values()->all();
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
                'reviewer' => $r->reviewer->name,
                'date' => $r->created_at?->format('M j, Y'),
                'rating' => $r->rating,
                'comment' => (string) $r->comment,
                'product' => $r->product?->name ?? 'Store review',
                'initials' => mb_strtoupper(mb_substr($r->reviewer->first_name, 0, 1).mb_substr($r->reviewer->last_name, 0, 1)),
                'avatar' => Avatar::user($r->reviewer),
                'tone' => self::TONES[$r->reviewer_id % count(self::TONES)],
                'reply' => $r->seller_reply,
            ])->all();
    }

    // ---------------------------------------------------------------- payout (ledger)

    /** store_transactions rows (signed: sale +, fee -, payout -). Balance = SUM(amount). */
    public static function ledger(?Store $store): array
    {
        $rows = $store === null ? collect() : StoreTransaction::with('order.items.product')
            ->where('store_id', $store->store_id)->orderByDesc('transacted_at')->orderByDesc('transaction_id')->get();

        $transactions = $rows->map(fn (StoreTransaction $t) => [
            'id' => $t->transaction_id,
            'date' => $t->transacted_at?->format('M j, Y'),
            'ref' => $t->order?->order_number ?? 'TX-'.str_pad((string) $t->transaction_id, 6, '0', STR_PAD_LEFT),
            'description' => ['sale' => 'Order Payment', 'fee' => 'Platform Fee', 'payout' => 'Payout', 'adjustment' => 'Adjustment', 'refund' => 'Refund to buyer', 'fee_reversal' => 'Platform fee returned'][$t->type] ?? ucfirst($t->type),
            'detail' => $t->order ? self::itemsLabel($t->order->items) : $t->description,
            'type' => ['sale' => 'Sales', 'fee' => 'Fee', 'payout' => 'Payout', 'adjustment' => 'Adjustment', 'refund' => 'Refund', 'fee_reversal' => 'Fee'][$t->type] ?? ucfirst($t->type),
            'status' => 'Completed',
            'amount' => (float) $t->amount,
        ]);

        // Payout requests not paid yet are listed too (status Pending / Approved / Failed); paid ones
        // are already in the ledger as a negative "payout" row.
        $requests = $store === null ? collect() : PayoutRequest::with('paymentMethod')
            ->whereHas('paymentMethod', fn ($q) => $q->where('store_id', $store->store_id))
            ->where('status', '!=', 'paid')->orderByDesc('payout_id')->get()
            ->map(fn (PayoutRequest $p) => [
                'id' => 'po-'.$p->payout_id,
                'date' => $p->requested_at?->format('M j, Y'),
                'ref' => 'PO-'.$p->payout_id,
                'description' => 'Payout Request',
                'detail' => (PayoutService::PROVIDERS[$p->paymentMethod->provider] ?? $p->paymentMethod->provider).' '.PayoutService::mask($p->paymentMethod->account_number),
                'type' => 'Payout',
                'status' => PayoutService::STATUS_LABELS[$p->status] ?? ucfirst($p->status),
                'amount' => -1 * (float) $p->amount,
            ]);

        $byType = fn (string $type) => (float) $rows->where('type', $type)->sum('amount');

        return [
            'transactions' => $requests->concat($transactions)->values()->all(),
            'payoutStats' => [
                'available' => PayoutService::available($store),
                'fees' => abs($byType('fee')),
                'earnings' => $byType('sale'),
                'method' => PayoutService::defaultLabel($store) ?? 'Not set up yet',
            ],
            'tabCounts' => [
                'all' => $rows->count() + $requests->count(),
                'sales' => $rows->where('type', 'sale')->count(),
                'fee' => $rows->where('type', 'fee')->count(),
                'payout' => $rows->where('type', 'payout')->count() + $requests->count(),
            ],
            'methods' => PayoutService::methods($store),
            'minPayout' => PayoutService::MIN_PAYOUT,
        ];
    }

    /** Active campus safe zones for meet-up dropdowns: [id => "Main · Library Lobby"]. */
    public static function meetupZones(): array
    {
        return CampusSafeZone::with('campus')->where('is_active', 1)->orderBy('campus_id')->orderBy('safe_zone_id')->get()
            ->mapWithKeys(fn (CampusSafeZone $z) => [$z->safe_zone_id => trim(($z->campus?->name ? $z->campus->name.' · ' : '').$z->name)])
            ->all();
    }

    private static function itemsLabel(Collection $items): string
    {
        $first = $items->first()?->product?->name ?? 'Items';

        return $items->count() > 1 ? $first.' + '.($items->count() - 1).' more' : $first;
    }
}
