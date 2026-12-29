<?php

namespace App\Http\Middleware;

use App\Support\Constants\RouteNames\RouteNamesPublic;
use Illuminate\Auth\Middleware\Authenticate as Middleware;

/**
 * Class Authenticate
 *
 * Middleware to ensure that the user is authenticated before accessing protected routes.
 */
class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * If the request does not expect a JSON response, it redirects the user to the home page.
     *
     * @param mixed $request The incoming HTTP request.
     * @return string|null The URL to redirect the user, or null if no redirection is needed.
     */
    protected function redirectTo($request): ?string
    {
        return !$request->expectsJson() ? route(RouteNamesPublic::HOME) : null;
    }
}
