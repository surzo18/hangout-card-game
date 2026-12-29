<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class AdminMiddleware
 *
 * Middleware to restrict access to admin-only routes.
 */
class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * This middleware ensures that only authenticated users with admin privileges
     * can access certain routes. If the user is not an admin, it returns a 404 response.
     *
     * @param Request $request The incoming HTTP request.
     * @param Closure $next The next middleware to execute.
     * @return Response The HTTP response.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            abort(404, 'Page not found');
        }

        return $next($request);
    }
}
