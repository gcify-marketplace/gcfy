<?php

namespace App\Support;

use Illuminate\Http\Request;

class ViewerState
{
    public static function resolve(Request $request, int $ownerId): string
    {
        // DEV ONLY: remove with mock layer
        if (app()->environment('local') && $request->has('as')) {
            $as = $request->query('as');
            if (in_array($as, ['guest', 'buyer', 'owner'], true)) {
                return $as;
            }
        }
        // DEV ONLY: remove with mock layer

        if (! $request->user()) {
            return 'guest';
        }

        if ($request->user()->user_id === $ownerId) {
            return 'owner';
        }

        return 'buyer';
    }
}
