<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderStatusService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

// Platform Administration: order and meet-up oversight.
class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $orders = Order::with(['buyer', 'store', 'items.product', 'meetup.safeZone'])
            ->when(in_array($status, Order::STATUSES, true), fn ($q) => $q->where('status', $status))
            ->orderByDesc('order_id')
            ->paginate(15)
            ->withQueryString();

        // Report "orders by status": SELECT status, COUNT(*) FROM orders GROUP BY status;
        $counts = DB::table('orders')->select('status', DB::raw('COUNT(*) AS total'))->groupBy('status')->pluck('total', 'status');

        // Report "sales per store" (completed orders only): SUM(quantity * unit_price) ... GROUP BY store
        $salesPerStore = DB::table('order_items AS oi')
            ->join('orders AS o', 'oi.order_id', '=', 'o.order_id')
            ->join('stores AS s', 'o.store_id', '=', 's.store_id')
            ->where('o.status', 'completed')
            ->groupBy('s.store_id', 's.store_name')
            ->orderByDesc('total_sales')
            ->select('s.store_name', DB::raw('SUM(oi.quantity * oi.unit_price) AS total_sales'))
            ->get();

        return view('admin.orders.index', [
            'orders' => $orders,
            'counts' => $counts,
            'status' => $status,
            'salesPerStore' => $salesPerStore,
            'flow' => OrderStatusService::FLOW,
        ]);
    }
}
