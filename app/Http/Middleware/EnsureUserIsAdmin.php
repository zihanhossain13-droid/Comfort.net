<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Reject any request to an admin route that isn't from a logged-in
     * user with is_admin = true. Previously /admin/* had no access
     * restriction at all — any visitor, logged in or not, could view the
     * dashboard or call the product create/update/delete endpoints.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user('admin');

        if (! $user || ! $user->is_admin) {
            if ($request->expectsJson()) {
                abort(403, 'You do not have permission to access this resource.');
            }

            return redirect()->route('admin.login');
        }

        return $next($request);
    }
}
