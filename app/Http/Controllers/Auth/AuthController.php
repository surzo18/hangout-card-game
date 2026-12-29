<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\User\User;
use App\Services\Auth\IAuthService;
use App\Support\Constants\RouteNames\Admin\RouteNamesAdmin;
use App\Support\Constants\ViewNames\Admin\ViewNamesAdmin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Handles admin authentication (login/logout).
 */
class AuthController extends Controller
{
    /**
     * AuthController constructor.
     *
     * @param IAuthService $authService
     */
    public function __construct(
        protected IAuthService $authService
    ) {
        $this->middleware('throttle:login')->only('login');
    }

    /**
     * Handle a login request to the application.
     *
     * @param LoginRequest $request
     * @return RedirectResponse
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only([User::EMAIL, User::PASSWORD]);
        $remember = $request->boolean('remember');

        $this->authService->login($credentials, $remember);

        $request->session()->regenerate();

        return redirect()->route(RouteNamesAdmin::DASHBOARD);
    }

    /**
     * Log the user out of the application.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function logout(Request $request): RedirectResponse
    {
        $this->authService->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route(RouteNamesAdmin::LOGIN);
    }

    /**
     * Show the login form.
     *
     * @return View
     */
    public function showLoginForm(): View
    {
        return view(ViewNamesAdmin::LOGIN);
    }
}
