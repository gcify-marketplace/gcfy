<?php

namespace App\Services;

use App\Models\Store;
use App\Models\StoreReport;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * "Report Seller" on a vendor / seller page -> store_reports (status open) for the admins.
 * Rules: you can't report your own store, and you can have one OPEN report per store
 * (a second one before an admin looks at the first is refused, so the queue can't be spammed).
 * Admin: open -> resolved | dismissed (resolved_by, resolved_at).
 */
class StoreReportService
{
    /** Reasons the report form offers (store_reports.reason, VARCHAR(60)). */
    public const REASONS = [
        'Counterfeit / misleading listing',
        'No-show on meet up',
        'Inappropriate items',
        'Harassment',
        'Other',
    ];

    public const STATUSES = ['open', 'resolved', 'dismissed'];

    public static function report(User $reporter, Store $store, string $reason, ?string $details, ?int $productId = null): StoreReport
    {
        if ($store->owner_user_id === $reporter->user_id) {
            throw ValidationException::withMessages(['reason' => "You can't report your own store."]);
        }

        $alreadyOpen = StoreReport::where('reporter_id', $reporter->user_id)
            ->where('store_id', $store->store_id)->where('status', 'open')->exists();
        if ($alreadyOpen) {
            throw ValidationException::withMessages(['reason' => 'You already reported this store. An admin will review it soon.']);
        }

        // Only a product of THIS store can be attached.
        if ($productId !== null && ! $store->products()->whereKey($productId)->exists()) {
            $productId = null;
        }

        return StoreReport::create([
            'reporter_id' => $reporter->user_id,
            'store_id' => $store->store_id,
            'product_id' => $productId,
            'reason' => $reason,
            'details' => $details !== null && trim($details) !== '' ? trim($details) : null,
            'status' => 'open',
        ]);
    }

    public static function resolve(StoreReport $report, string $to, User $admin): void
    {
        if ($report->status !== 'open' || ! in_array($to, ['resolved', 'dismissed'], true)) {
            throw ValidationException::withMessages(['status' => 'Only open reports can be resolved or dismissed.']);
        }

        DB::transaction(function () use ($report, $to, $admin) {
            $report->forceFill(['status' => $to, 'resolved_by' => $admin->user_id, 'resolved_at' => now()])->save();

            NotificationService::notify($report->reporter_id, 'system', 'Report '.$to,
                'Your report about '.$report->store->store_name.' was '.$to.' by an admin. Thank you for keeping GCfy safe.');
        });
    }
}
