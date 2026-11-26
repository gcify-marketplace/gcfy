<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderStatusService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

// PATCH /orders/{order}/status  { status }  (buyer, seller or admin; rules in OrderStatusService)
class OrderStatusController extends Controller
{
    public function __invoke(Request $request, Order $order): RedirectResponse|JsonResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(Order::STATUSES)]]);

        $order->loadMissing('store');
        $user = $request->user();

        // Only people involved in this order (or an admin) may touch it.
        abort_unless(
            $user->isAdmin() || $order->buyer_id === $user->user_id || $order->store->owner_user_id === $user->user_id,
            403
        );

        try {
            OrderStatusService::change($user, $order, $data['status']);
        } catch (ValidationException $e) {
            if ($request->expectsJson()) {
                throw $e; // 422 with the reason (Vendor Hub orders page)
            }

            return $this->backTo($request)->with('error', $e->errors()['status'][0]);
        }

        if ($request->expectsJson()) {
            return response()->json(['status' => $order->status, 'message' => "Order {$order->order_number} is now ".str_replace('_', ' ', $order->status).'.']);
        }

        return $this->backTo($request)->with('status', "Order {$order->order_number} is now ".str_replace('_', ' ', $order->status).'.');
    }
}
