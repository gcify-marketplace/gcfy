<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;

class RoleResolver
{
    /**
     * Resolve the effective role/mode shown in the UI for a request.
     * Header and the role switcher both consume this.
     * ?as= only takes effect for the developer demo account.
     */
    public static function effectiveRole(?Authenticatable $user): array
    {
        $baseRole = $user?->role ?? 'guest';
        $baseMode = $user ? session('mode', 'buyer') : 'guest';

        $canUseOverride = $user
            && method_exists($user, 'getRoleAttribute') // driver for dev override check
            && User::devOverrideAllowed($user);

        if ($canUseOverride && request()->has('as')) {
            $as = request('as');

            return match ($as) {
                'guest' => ['role' => 'guest', 'mode' => 'guest'],
                'seller' => ['role' => 'buyer', 'mode' => 'seller'],
                'vendor' => ['role' => 'vendor', 'mode' => 'vendor'],
                'admin' => ['role' => 'admin', 'mode' => 'admin'],
                'developer' => ['role' => 'developer', 'mode' => 'buyer'],
                'buyer' => ['role' => 'buyer', 'mode' => 'buyer'],
                default => ['role' => $baseRole, 'mode' => $baseMode],
            };
        }

        return ['role' => $baseRole, 'mode' => $baseMode];
    }
}
