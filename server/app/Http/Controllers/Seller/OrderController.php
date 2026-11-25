<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Support\OrderPresenter;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Seller hub "Order Management": the orders placed with the logged-in user's store.
class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $store = $user->store; // null when this user has no store yet

        $orders = $store
            ? OrderPresenter::forStore($store->store_id)->get()->map(fn ($order) => OrderPresenter::sellerRow($order, $user))->all()
            : [];

        $rows = collect($orders);

        return view('seller.orders', [
            'orders' => $orders,
            'totalOrders' => $rows->count(),
            'cashCount' => $rows->where('payment', 'Cash')->count(),
            'gcashCount' => $rows->where('payment', 'GCash')->count(),
            'hasStore' => $store !== null,
        ]);
    }
}
