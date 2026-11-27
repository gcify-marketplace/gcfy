<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The bell's actions. Only the owner of a notification may read or dismiss it. */
class NotificationController extends Controller
{
    public function read(Request $request, Notification $notification): JsonResponse
    {
        $this->authorizeOwner($request, $notification);
        $notification->update(['is_read' => 1]);

        return response()->json(['ok' => true]);
    }

    public function readAll(Request $request): JsonResponse
    {
        $request->user()->gcfyNotifications()->whereNull('archived_at')->where('is_read', 0)->update(['is_read' => 1]);

        return response()->json(['ok' => true]);
    }

    public function archive(Request $request, Notification $notification): JsonResponse
    {
        $this->authorizeOwner($request, $notification);
        $notification->update(['archived_at' => now(), 'is_read' => 1]);

        return response()->json(['ok' => true]);
    }

    public function restore(Request $request, Notification $notification): JsonResponse
    {
        $this->authorizeOwner($request, $notification);
        $notification->update(['archived_at' => null]);

        return response()->json(['ok' => true]);
    }

    public function destroy(Request $request, Notification $notification): JsonResponse
    {
        $this->authorizeOwner($request, $notification);
        $notification->delete();

        return response()->json(['ok' => true]);
    }

    private function authorizeOwner(Request $request, Notification $notification): void
    {
        // 404, not 403: other people's notifications should look like they don't exist.
        abort_unless($notification->user_id === $request->user()->user_id, 404);
    }
}
