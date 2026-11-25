<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use App\Services\ListingService;
use App\Services\PayoutService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// Payment methods and payout requests of the logged-in user's store (Seller Hub and Vendor Hub).
// Rules live in App\Services\PayoutService. Every route answers JSON for the Alpine forms.
class StoreMoneyController extends Controller
{
    public function storeMethod(Request $request): JsonResponse
    {
        $data = $request->validate([
            'provider' => ['required', Rule::in(array_keys(PayoutService::PROVIDERS))],
            'account_name' => ['required', 'string', 'max:150'],
            // Mobile wallets: 11-digit 09XXXXXXXXX; banks: 6-30 digits.
            'account_number' => ['required', 'string', 'max:50', $request->input('provider') === 'bank'
                ? 'regex:/^[0-9 \-]{6,30}$/'
                : 'regex:/^09\d{2} ?\d{3} ?\d{4}$/'],
        ], [
            'account_number.regex' => $request->input('provider') === 'bank'
                ? 'Enter the bank account number (digits only).'
                : 'Enter the 11-digit mobile number, e.g. 0917 123 4567.',
        ]);

        // A user without a store yet gets one (same as the first listing does).
        $store = ListingService::storeFor($request->user());
        $method = PayoutService::addMethod($store, $data['provider'], $data['account_name'], $data['account_number']);

        return response()->json([
            'message' => PayoutService::PROVIDERS[$method->provider].' account connected.',
            'method' => PayoutService::methodRow($method->fresh()),
            'methods' => PayoutService::methods($store),
        ], 201);
    }

    public function makeDefault(Request $request, PaymentMethod $paymentMethod): JsonResponse
    {
        $this->authorizeMethod($request, $paymentMethod);
        PayoutService::setDefault($paymentMethod);

        return response()->json([
            'message' => 'Default payment method updated.',
            'methods' => PayoutService::methods($request->user()->store),
        ]);
    }

    public function destroyMethod(Request $request, PaymentMethod $paymentMethod): JsonResponse
    {
        $this->authorizeMethod($request, $paymentMethod);
        PayoutService::removeMethod($paymentMethod);

        return response()->json([
            'message' => 'Payment method removed.',
            'methods' => PayoutService::methods($request->user()->fresh()->store),
        ]);
    }

    public function requestPayout(Request $request): JsonResponse
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01', 'max:99999999'],
            'payment_method_id' => ['required', 'integer'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $store = $request->user()->store;
        abort_if($store === null, 422, 'Open a store first: your first listing creates it.');

        $payout = PayoutService::request($store, (float) $data['amount'], (int) $data['payment_method_id'], $data['note'] ?? null);

        return response()->json([
            'message' => 'Payout request PO-'.$payout->payout_id.' submitted. An admin will send it to your account.',
            'available' => PayoutService::available($store),
        ], 201);
    }

    /** Only the owner of the store may touch its payment methods (others get 404, not a hint). */
    private function authorizeMethod(Request $request, PaymentMethod $method): void
    {
        abort_unless($request->user()->store?->store_id === $method->store_id, 404);
    }
}
