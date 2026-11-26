<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Voucher;
use App\Services\VoucherService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

// Vendor Hub "Promotions": the store's promo codes (vouchers). Rules in VoucherService.
class VoucherController extends Controller
{
    public function index(Request $request): View
    {
        $store = $request->user()->store;
        $promotions = VoucherService::rows($store);

        return view('vendor.promotions', [
            'promotions' => $promotions,
            'stats' => VoucherService::stats($store),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $store = $request->user()->store;
        abort_if($store === null, 422, 'Your vendor account has no store yet.');

        $voucher = VoucherService::save($store, $this->validated($request));

        return response()->json(['message' => "{$voucher->code} created.", 'promotions' => VoucherService::rows($store)], 201);
    }

    public function update(Request $request, Voucher $voucher): JsonResponse
    {
        $this->authorizeVoucher($request, $voucher);
        VoucherService::save($request->user()->store, $this->validated($request, $voucher), $voucher);

        return response()->json(['message' => 'Promotion updated.', 'promotions' => VoucherService::rows($request->user()->store)]);
    }

    public function deactivate(Request $request, Voucher $voucher): JsonResponse
    {
        $this->authorizeVoucher($request, $voucher);
        VoucherService::deactivate($voucher);

        return response()->json(['message' => "{$voucher->code} has been deactivated."]);
    }

    private function validated(Request $request, ?Voucher $voucher = null): array
    {
        $request->merge(['code' => strtoupper(trim((string) $request->input('code')))]);

        return $request->validate([
            'code' => ['required', 'string', 'max:30', 'regex:/^[A-Z0-9_-]+$/', Rule::unique('vouchers', 'code')->ignore($voucher?->voucher_id, 'voucher_id')],
            'title' => ['required', 'string', 'max:150'],
            'type' => ['required', Rule::in(array_keys(VoucherService::TYPES))],
            'value' => ['required', 'numeric', 'gt:0', $request->input('type') === 'percentage' ? 'max:100' : 'max:100000'],
            'minPurchase' => ['nullable', 'numeric', 'min:0', 'max:1000000'],
            'startDate' => ['required', 'date'],
            'ongoing' => ['boolean'],
            'endDate' => ['nullable', 'required_unless:ongoing,true', 'date', 'after_or_equal:startDate'],
            'usageLimit' => ['nullable', 'integer', 'min:1', 'max:1000000'],
        ], [
            'code.unique' => 'That code is already in use.',
            'code.regex' => 'Use letters, numbers, hyphens, or underscores only.',
            'endDate.required_unless' => 'Choose an end date or mark it Ongoing.',
        ]);
    }

    private function authorizeVoucher(Request $request, Voucher $voucher): void
    {
        abort_unless($voucher->store_id !== null && $request->user()->store?->store_id === $voucher->store_id, 404);
    }
}
