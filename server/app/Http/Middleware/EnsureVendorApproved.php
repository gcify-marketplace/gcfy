<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Vendor accounts can only use the Vendor Hub after an admin approves them
// (users.status = 'active'). Until then they see a "waiting for approval" page.
// Registered as 'vendor.approved' in bootstrap/app.php.
// Note: non-vendor accounts are not blocked here yet; the real store-ownership
// check comes with the stores table (see docs/BACKEND_PLAN.md).
class EnsureVendorApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->user_type === 'vendor' && $user->status !== 'active') {
            return response()->view('vendor.pending', ['user' => $user], 403);
        }

        return $next($request);
    }
}
