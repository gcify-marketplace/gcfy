<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MeetupService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

// PATCH /orders/{order}/meetup  { meetup_location?, meetup_date, meetup_time, meetup_notes? }
// Buyer, seller or admin reschedules the hand-off (rules in MeetupService).
class OrderMeetupController extends Controller
{
    public function __invoke(Request $request, Order $order): RedirectResponse|JsonResponse
    {
        $order->loadMissing('store');
        $user = $request->user();
        abort_unless($user->isAdmin() || $order->buyer_id === $user->user_id || $order->store->owner_user_id === $user->user_id, 403);

        $data = $request->validate(MeetupService::rules(true) + ['meetup_location' => ['nullable', 'string', 'max:255']]);

        try {
            $order = MeetupService::reschedule($user, $order, $data['meetup_location'] ?? null, $data['meetup_date'], $data['meetup_time'], $data['meetup_notes'] ?? null);
        } catch (ValidationException $e) {
            if ($request->expectsJson()) {
                throw $e;
            }

            return $this->backTo($request)->with('error', collect($e->errors())->flatten()->first());
        }

        $message = "Meet-up for {$order->order_number} set to ".MeetupService::label($order->meetup->scheduled_at).'.';

        return $request->expectsJson()
            ? response()->json(['message' => $message, 'meetup' => [
                'place' => $order->meetup->safeZone?->name,
                'when' => MeetupService::label($order->meetup->scheduled_at),
                'notes' => $order->meetup->notes,
            ]])
            : $this->backTo($request)->with('status', $message);
    }
}
