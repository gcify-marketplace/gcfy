<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrderReturn;
use App\Models\SupportTicket;
use App\Services\SupportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

// Platform Administration > Customer Support (support_tickets) and Returns (order_returns, disputes).
class CustomerCareController extends Controller
{
    public function tickets(Request $request): View
    {
        $status = $request->query('status', 'open');

        $tickets = SupportTicket::with('user')
            ->when(in_array($status, SupportService::STATUSES, true), fn ($q) => $q->where('status', $status))
            ->orderByDesc('ticket_id')
            ->paginate(15)->withQueryString();

        // SELECT status, COUNT(*) FROM support_tickets GROUP BY status;
        $counts = DB::table('support_tickets')->select('status', DB::raw('COUNT(*) AS total'))->groupBy('status')->pluck('total', 'status');

        return view('admin.support.index', compact('tickets', 'counts', 'status'));
    }

    public function answer(Request $request, SupportTicket $ticket): RedirectResponse
    {
        $data = $request->validate(['reply' => ['required', 'string', 'max:2000']]);
        SupportService::answer($ticket, $data['reply'], $request->user());

        return back()->with('status', "Ticket #{$ticket->ticket_id} answered; the reply was e-mailed to {$ticket->email}.");
    }

    public function close(SupportTicket $ticket): RedirectResponse
    {
        SupportService::close($ticket);

        return back()->with('status', "Ticket #{$ticket->ticket_id} closed.");
    }

    public function returns(Request $request): View
    {
        $status = $request->query('status', 'requested');

        $returns = OrderReturn::with(['order.store', 'order.buyer', 'order.items', 'order.voucherRedemption', 'resolver'])
            ->when(in_array($status, OrderReturn::STATUSES, true), fn ($q) => $q->where('status', $status))
            ->orderByDesc('return_id')
            ->paginate(15)->withQueryString();

        $counts = DB::table('order_returns')->select('status', DB::raw('COUNT(*) AS total'))->groupBy('status')->pluck('total', 'status');

        return view('admin.returns.index', compact('returns', 'counts', 'status'));
    }
}
