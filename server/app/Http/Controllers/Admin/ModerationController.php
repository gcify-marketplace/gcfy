<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PayoutRequest;
use App\Models\StoreReport;
use App\Services\PayoutService;
use App\Services\StoreReportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

// Platform Administration: payout requests (send money out) and store reports (moderation queue).
class ModerationController extends Controller
{
    public function payouts(Request $request): View
    {
        $status = $request->query('status');

        $payouts = PayoutRequest::with(['paymentMethod.store', 'processor'])
            ->when(array_key_exists((string) $status, PayoutService::STATUS_LABELS), fn ($q) => $q->where('status', $status))
            ->orderByRaw("status = 'pending' DESC")->orderByDesc('payout_id')
            ->paginate(15)->withQueryString();

        // SELECT status, COUNT(*), SUM(amount) FROM payout_requests GROUP BY status;
        $counts = DB::table('payout_requests')->select('status', DB::raw('COUNT(*) AS total'), DB::raw('SUM(amount) AS amount'))
            ->groupBy('status')->get()->keyBy('status');

        return view('admin.payouts.index', compact('payouts', 'counts', 'status'));
    }

    public function processPayout(Request $request, PayoutRequest $payout): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(['approved', 'paid', 'rejected'])]]);
        PayoutService::process($payout, $data['status'], $request->user());

        return back()->with('status', 'Payout PO-'.$payout->payout_id.' marked '.$data['status'].'.');
    }

    public function reports(Request $request): View
    {
        $status = $request->query('status', 'open');

        $reports = StoreReport::with(['store', 'reporter', 'product', 'resolver'])
            ->when(in_array($status, StoreReportService::STATUSES, true), fn ($q) => $q->where('status', $status))
            ->orderByDesc('report_id')
            ->paginate(15)->withQueryString();

        $counts = DB::table('store_reports')->select('status', DB::raw('COUNT(*) AS total'))->groupBy('status')->pluck('total', 'status');

        return view('admin.reports.index', compact('reports', 'counts', 'status'));
    }

    public function resolveReport(Request $request, StoreReport $report): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(['resolved', 'dismissed'])]]);
        StoreReportService::resolve($report, $data['status'], $request->user());

        return back()->with('status', 'Report #'.$report->report_id.' '.$data['status'].'.');
    }
}
