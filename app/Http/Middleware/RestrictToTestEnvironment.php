<?php

namespace App\Http\Middleware;

use App\Support\Constants\RouteNames\Admin\RouteNamesAdmin;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Class RestrictToTestEnvironment
 *
 * Restricts access to routes in the 'test' environment for unauthenticated users,
 * excluding specific routes such as login, logout, and webhooks.
 */
class RestrictToTestEnvironment
{

    private const EXCLUDED_ROUTES = [
        RouteNamesAdmin::LOGIN,
        RouteNamesAdmin::LOGIN_POST,
        RouteNamesAdmin::LOGOUT,
    ];

    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next): mixed
    {
        if ($this->shouldRedirect($request)) {
            return redirect()->route(RouteNamesAdmin::LOGIN);
        }

        return $next($request);
    }

    /**
     * Determine whether the request should be redirected to login
     * in the test environment if the user is not authenticated
     * and is not accessing an excluded route.
     *
     * @param Request $request
     * @return bool True if the user should be redirected, false otherwise
     */
    protected function shouldRedirect(Request $request): bool
    {
        //  Todo: Put this in config or somewhere?
        return app()->environment('preprod') &&
            !Auth::check() &&
            !in_array($request->route()?->getName(), self::EXCLUDED_ROUTES, true);
    }
}
