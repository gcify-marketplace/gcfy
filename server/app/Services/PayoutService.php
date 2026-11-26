<?php

namespace App\Services;

use App\Models\PaymentMethod;
use App\Models\PayoutRequest;
use App\Models\Store;
use App\Models\StoreTransaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Payment methods (payment_methods) and payout requests (payout_requests) for one store.
 *
 *   available balance = SUM(store_transactions.amount) - payouts still waiting (pending / approved)
 *   request  -> payout_requests row, status pending (money is "held", not yet in the ledger)
 *   admin paid     -> status paid + a negative "payout" row in store_transactions
 *   admin rejected -> status rejected (the amount is available again)
 *
 * A store's default GCash account is also what buyers see for GCash orders (OrderPresenter::gcashAccount).
 */
class PayoutService
{
    /** payment_methods.provider => label */
    public const PROVIDERS = ['gcash' => 'GCash', 'maya' => 'Maya', 'bank' => 'Bank'];

    /** Smallest payout request in pesos. */
    public const MIN_PAYOUT = 100;

    /** payout_requests.status => label the views show */
    public const STATUS_LABELS = ['pending' => 'Pending', 'approved' => 'Approved', 'paid' => 'Completed', 'rejected' => 'Failed'];

    // ---------------------------------------------------------------- payment methods

    /** @return array<int, array{id:int, provider:string, name:string, accountName:string, detail:string, isDefault:bool, connected:bool}> */
    public static function methods(?Store $store): array
    {
        if ($store === null) {
            return [];
        }

        return $store->paymentMethods()->orderByDesc('is_default')->orderBy('payment_method_id')->get()
            ->map(fn (PaymentMethod $m) => self::methodRow($m))->all();
    }

    public static function methodRow(PaymentMethod $m): array
    {
        return [
            'id' => $m->payment_method_id,
            'provider' => $m->provider,
            'name' => self::PROVIDERS[$m->provider] ?? ucfirst($m->provider),
            'accountName' => $m->account_name,
            'detail' => self::mask($m->account_number),
            'isDefault' => (bool) $m->is_default,
            'connected' => true,
        ];
    }

    /** "09171234567" -> "0917 •••• 4567" */
    public static function mask(string $number): string
    {
        $digits = preg_replace('/\D/', '', $number);

        return strlen($digits) >= 8 ? substr($digits, 0, 4).' •••• '.substr($digits, -4) : '•••• '.substr($digits, -4);
    }

    /** "GCash •••• 4567" for the stat cards; null when nothing is set up. */
    public static function defaultLabel(?Store $store): ?string
    {
        $m = $store?->paymentMethods()->orderByDesc('is_default')->orderBy('payment_method_id')->first();

        return $m ? (self::PROVIDERS[$m->provider] ?? ucfirst($m->provider)).' •••• '.substr(preg_replace('/\D/', '', $m->account_number), -4) : null;
    }

    /** The first method of a store becomes its default. */
    public static function addMethod(Store $store, string $provider, string $accountName, string $accountNumber): PaymentMethod
    {
        return DB::transaction(function () use ($store, $provider, $accountName, $accountNumber) {
            $isFirst = ! $store->paymentMethods()->exists();

            return PaymentMethod::create([
                'store_id' => $store->store_id,
                'provider' => $provider,
                'account_name' => trim($accountName),
                'account_number' => preg_replace('/\s+/', '', $accountNumber),
                'is_default' => $isFirst ? 1 : 0,
            ]);
        });
    }

    public static function setDefault(PaymentMethod $method): void
    {
        DB::transaction(function () use ($method) {
            PaymentMethod::where('store_id', $method->store_id)->update(['is_default' => 0]);
            $method->forceFill(['is_default' => 1])->save();
        });
    }

    /** Methods with payout history can't be deleted (payout_requests FK is RESTRICT). */
    public static function removeMethod(PaymentMethod $method): void
    {
        if (PayoutRequest::where('payment_method_id', $method->payment_method_id)->exists()) {
            throw ValidationException::withMessages([
                'method' => 'This account already has payout requests, so it stays on record. Add another account and make it the default instead.',
            ]);
        }

        DB::transaction(function () use ($method) {
            $wasDefault = (bool) $method->is_default;
            $storeId = $method->store_id;
            $method->delete();

            if ($wasDefault) {
                PaymentMethod::where('store_id', $storeId)->orderBy('payment_method_id')->limit(1)->update(['is_default' => 1]);
            }
        });
    }

    // ---------------------------------------------------------------- balance and requests

    /** Payouts requested but not paid or rejected yet (pending / approved). */
    public static function held(Store $store): float
    {
        return (float) PayoutRequest::whereIn('status', ['pending', 'approved'])
            ->whereHas('paymentMethod', fn ($q) => $q->where('store_id', $store->store_id))
            ->sum('amount');
    }

    public static function available(?Store $store): float
    {
        if ($store === null) {
            return 0.0;
        }

        $ledger = (float) StoreTransaction::where('store_id', $store->store_id)->sum('amount');

        return max(0.0, round($ledger - self::held($store), 2));
    }

    public static function request(Store $store, float $amount, int $paymentMethodId, ?string $note): PayoutRequest
    {
        return DB::transaction(function () use ($store, $amount, $paymentMethodId, $note) {
            // Lock the store row so two quick clicks can't both pass the balance check.
            Store::whereKey($store->store_id)->lockForUpdate()->first();

            $method = PaymentMethod::where('store_id', $store->store_id)->find($paymentMethodId);
            if ($method === null) {
                throw ValidationException::withMessages(['payment_method_id' => 'Choose one of your payment methods.']);
            }

            $available = self::available($store);
            if ($amount < self::MIN_PAYOUT) {
                throw ValidationException::withMessages(['amount' => 'The smallest payout is ₱'.number_format(self::MIN_PAYOUT, 2).'.']);
            }
            if ($amount > $available) {
                throw ValidationException::withMessages(['amount' => 'Amount cannot exceed your available balance of ₱'.number_format($available, 2).'.']);
            }

            return PayoutRequest::create([
                'payment_method_id' => $method->payment_method_id,
                'amount' => round($amount, 2),
                'note' => $note !== null && trim($note) !== '' ? trim($note) : null,
                'status' => 'pending',
            ]);
        });
    }

    /** Admin: pending -> approved -> paid, or pending/approved -> rejected. Paid adds the ledger row. */
    public static function process(PayoutRequest $payout, string $to, User $admin): void
    {
        $allowed = ['pending' => ['approved', 'paid', 'rejected'], 'approved' => ['paid', 'rejected']];

        if (! in_array($to, $allowed[$payout->status] ?? [], true)) {
            throw ValidationException::withMessages(['status' => "This payout can't go from {$payout->status} to {$to}."]);
        }

        DB::transaction(function () use ($payout, $to, $admin) {
            $payout->forceFill(['status' => $to, 'processed_by' => $admin->user_id, 'processed_at' => now()])->save();
            $method = $payout->paymentMethod;

            if ($to === 'paid') {
                StoreTransaction::create([
                    'store_id' => $method->store_id,
                    'type' => 'payout',
                    'description' => 'Payout PO-'.$payout->payout_id.' to '.(self::PROVIDERS[$method->provider] ?? $method->provider).' '.self::mask($method->account_number),
                    'amount' => -1 * (float) $payout->amount,
                ]);
            }

            $owner = $method->store->owner;
            if ($owner) {
                $label = ['approved' => 'approved', 'paid' => 'sent', 'rejected' => 'rejected'][$to];
                NotificationService::notify($owner->user_id, 'system', "Payout {$label}",
                    'Your payout of ₱'.number_format((float) $payout->amount, 2)." was {$label}.",
                    route($owner->user_type === 'vendor' ? 'vendor.payouts' : 'seller.payout'));
            }
        });
    }

    /** Payout history rows for the Vendor Hub "Payouts" table (newest first). */
    public static function history(?Store $store): array
    {
        if ($store === null) {
            return [];
        }

        return PayoutRequest::with('paymentMethod')
            ->whereHas('paymentMethod', fn ($q) => $q->where('store_id', $store->store_id))
            ->orderByDesc('payout_id')->get()
            ->map(fn (PayoutRequest $p) => [
                'id' => 'PO-'.$p->payout_id,
                'dateLabel' => $p->requested_at?->format('M d, Y'),
                'amount' => (float) $p->amount,
                'method' => self::PROVIDERS[$p->paymentMethod->provider] ?? ucfirst($p->paymentMethod->provider),
                'status' => self::STATUS_LABELS[$p->status] ?? ucfirst($p->status),
            ])->all();
    }
}
