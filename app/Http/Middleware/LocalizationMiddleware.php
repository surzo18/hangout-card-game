<?php

namespace App\Http\Middleware;

use App\Support\Utils\Localization;
use Closure;
use Illuminate\Http\Request;

/**
 * Class LocalizationMiddleware
 *
 * Middleware responsible for setting the application locale before handling requests.
 * It uses the LocalizationHelper to determine and apply the correct language.
 */
class LocalizationMiddleware
{
    /**
     * Handle an incoming request and set the appropriate locale.
     *
     * @param Request $request The incoming HTTP request.
     * @param Closure $next The next middleware to execute.
     * @return mixed The response after setting the locale.
     */
    public function handle(Request $request, Closure $next): mixed
    {
        Localization::setLocale();

        return $next($request);
    }
}
