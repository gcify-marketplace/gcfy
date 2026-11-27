<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campus;
use App\Models\CampusSafeZone;
use App\Models\Category;
use App\Models\Product;
use App\Models\Voucher;
use App\Services\NotificationService;
use App\Services\VoucherService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Platform Administration > Marketplace:
 *   - categories (catalog structure), campus safe zones (where every hand-off happens)
 *   - listing moderation (hide / restore any listing)
 *   - platform promo codes (vouchers.store_id NULL: campaigns that work in every store)
 */
class MarketplaceController extends Controller
{
    public const CATEGORY_KINDS = ['merchandise', 'essential', 'service'];

    public function catalog(Request $request): View
    {
        $search = mb_substr(trim((string) $request->query('q', '')), 0, 20);

        return view('admin.marketplace.catalog', [
            // SELECT c.*, COUNT(p.product_id) FROM categories c LEFT JOIN products p ... GROUP BY c.category_id
            'categories' => Category::withCount('products')->orderBy('name')->get(),
            'zones' => CampusSafeZone::with('campus')->withCount('meetups')->orderBy('campus_id')->orderBy('name')->get(),
            'campuses' => Campus::orderBy('campus_id')->get(),
            'listings' => Product::with(['store', 'category'])
                ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w->where('name', 'like', '%'.addcslashes($search, '%_\\').'%')
                    ->orWhereHas('store', fn ($s) => $s->where('store_name', 'like', '%'.addcslashes($search, '%_\\').'%'))))
                ->orderByDesc('product_id')->paginate(15)->withQueryString(),
            'search' => $search,
            'kinds' => self::CATEGORY_KINDS,
        ]);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
            'kind' => ['required', Rule::in(self::CATEGORY_KINDS)],
        ]);
        Category::create($data);

        return back()->with('status', "Category \"{$data['name']}\" added.");
    }

    public function updateCategory(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category->category_id, 'category_id')],
            'kind' => ['required', Rule::in(self::CATEGORY_KINDS)],
        ]);
        $category->update($data);

        return back()->with('status', "Category renamed to \"{$category->name}\".");
    }

    public function storeZone(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'campus_id' => ['required', 'exists:campuses,campus_id'],
            'name' => ['required', 'string', 'max:120', Rule::unique('campus_safe_zones', 'name')],
        ]);
        CampusSafeZone::create($data + ['is_active' => 1]);

        return back()->with('status', "Safe zone \"{$data['name']}\" added.");
    }

    /** Turn a safe zone off (it disappears from checkout and reschedule) or back on. Old orders keep it (RESTRICT). */
    public function toggleZone(CampusSafeZone $zone): RedirectResponse
    {
        $zone->is_active = $zone->is_active ? 0 : 1;
        $zone->save();

        return back()->with('status', "\"{$zone->name}\" is now ".($zone->is_active ? 'active' : 'hidden').'.');
    }

    /** Moderation: hide (archive) or restore any listing; the owner gets a bell. */
    public function moderateListing(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['active', 'archived'])],
            'reason' => ['nullable', 'string', 'max:200'],
        ]);
        $product->status = $data['status'];
        $product->save();

        $product->loadMissing('store.owner');
        if ($owner = $product->store?->owner) {
            NotificationService::notify($owner->user_id, 'system',
                $data['status'] === 'archived' ? 'Listing hidden by an admin' : 'Listing restored',
                $product->name.($data['reason'] ?? '' ? ': '.$data['reason'] : '.'),
                $owner->user_type === 'vendor' ? '/vendor/products' : '/seller/products');
        }

        return back()->with('status', "\"{$product->name}\" is now {$data['status']}.");
    }

    // ------------------------------------------------------------- platform promo codes (campaigns)

    public function vouchers(): View
    {
        // Uses per code: SELECT voucher_id, COUNT(*), SUM(discount_amount) FROM voucher_redemptions GROUP BY voucher_id
        $totals = DB::table('voucher_redemptions')
            ->select('voucher_id', DB::raw('COUNT(*) AS uses'), DB::raw('SUM(discount_amount) AS granted'))
            ->groupBy('voucher_id')->get()->keyBy('voucher_id');

        return view('admin.marketplace.vouchers', [
            'vouchers' => Voucher::whereNull('store_id')->orderByDesc('voucher_id')->get(),
            'storeCodes' => Voucher::whereNotNull('store_id')->count(),
            'totals' => $totals,
            'types' => VoucherService::TYPES,
        ]);
    }

    public function storeVoucher(Request $request): RedirectResponse
    {
        $request->merge(['code' => strtoupper(trim((string) $request->input('code'))), 'ongoing' => $request->boolean('ongoing')]);
        $data = $request->validate([
            'code' => ['required', 'string', 'max:30', 'regex:/^[A-Z0-9_-]+$/', 'unique:vouchers,code'],
            'title' => ['required', 'string', 'max:150'],
            'type' => ['required', Rule::in(array_keys(VoucherService::TYPES))],
            'value' => ['required', 'numeric', 'gt:0', $request->input('type') === 'percentage' ? 'max:100' : 'max:100000'],
            'minPurchase' => ['nullable', 'numeric', 'min:0', 'max:1000000'],
            'startDate' => ['required', 'date'],
            'ongoing' => ['boolean'],
            'endDate' => ['nullable', 'required_unless:ongoing,true', 'date', 'after_or_equal:startDate'],
            'usageLimit' => ['nullable', 'integer', 'min:1', 'max:1000000'],
        ], ['code.unique' => 'That code is already in use.', 'code.regex' => 'Use letters, numbers, hyphens, or underscores only.']);

        $voucher = VoucherService::save(null, $data);

        return back()->with('status', "Platform code {$voucher->code} created. It works in every store.");
    }

    public function endVoucher(Voucher $voucher): RedirectResponse
    {
        abort_unless($voucher->store_id === null, 403);
        VoucherService::deactivate($voucher);

        return back()->with('status', "{$voucher->code} ended.");
    }
}
