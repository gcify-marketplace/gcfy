<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderReturn;
use App\Services\ReturnService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

// Returns & Refunds (order_returns; rules in ReturnService).
//   POST  /orders/{order}/return   buyer asks       { reason, details? }
//   PATCH /returns/{return}        seller / admin   { action: approve | reject | refund, seller_note? }
class OrderReturnController extends Controller
{
    public function store(Request $request, Order $order): RedirectResponse|JsonResponse
    {
        abort_unless($order->buyer_id === $request->user()->user_id, 403);

        $data = $request->validate([
            'reason' => ['required', Rule::in(ReturnService::REASONS)],
            'details' => ['nullable', 'string', 'max:500'],
        ]);

        return $this->respond($request, fn () => ReturnService::request($request->user(), $order, $data['reason'], $data['details'] ?? null),
            "Return requested for {$order->order_number}. The seller will reply soon.");
    }

    public function update(Request $request, OrderReturn $return): RedirectResponse|JsonResponse
    {
        abort_unless(ReturnService::canDecide($request->user(), $return), 403);

        $data = $request->validate([
            'action' => ['required', Rule::in(['approve', 'reject', 'refund'])],
            'seller_note' => ['nullable', 'string', 'max:255'],
        ]);

        $done = ['approve' => 'approved', 'reject' => 'rejected', 'refund' => 'refunded'][$data['action']];

        return $this->respond($request, fn () => ReturnService::decide($request->user(), $return, $data['action'], $data['seller_note'] ?? null),
            "Return for {$return->order->order_number} {$done}.");
    }

    private function respond(Request $request, callable $action, string $message): RedirectResponse|JsonResponse
    {
        try {
            $return = $action();
        } catch (ValidationException $e) {
            if ($request->expectsJson()) {
                throw $e;
            }

            return $this->backTo($request)->with('error', collect($e->errors())->flatten()->first());
        }

        return $request->expectsJson()
            ? response()->json(['message' => $message, 'return' => ReturnService::present($return)])
            : $this->backTo($request)->with('status', $message);
    }
}
