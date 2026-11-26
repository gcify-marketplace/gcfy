<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Middleware = a check that runs BEFORE the controller. Like an if-statement at the top
// of every admin function, but written once. Registered as 'admin' in bootstrap/app.php.
class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->isAdmin()) {
            abort(403, 'Admins only.');
        }

        return $next($request);
    }
}
