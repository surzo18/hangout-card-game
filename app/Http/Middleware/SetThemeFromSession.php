<?php

namespace App\Http\Middleware;

use App\Services\Theme\IThemeService;
use Closure;
use Illuminate\Http\Request;

class SetThemeFromSession
{
    public function handle(Request $request, Closure $next)
    {
        view()->share('activeTheme', app(IThemeService::class)->getCurrentTheme()->value);

        return $next($request);
    }
}
