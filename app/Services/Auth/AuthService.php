<?php

namespace App\Services\Auth;

use App\Models\User\User;
use App\Repositories\User\IUserRepository;
use App\Services\BaseService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

/**
 * Class AuthService
 *
 * Handles authentication logic for admin users.
 */
class AuthService extends BaseService implements IAuthService
{
    protected IUserRepository $userRepository;

    /**
     * AuthService constructor.
     *
     * @param IUserRepository $userRepository
     */
    public function __construct(IUserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * Attempt to login with credentials.
     *
     * @param array $credentials
     * @param bool $remember
     * @throws ValidationException
     */
    public function login(array $credentials, bool $remember): void
    {
        $credentials[USER::IS_ADMIN] = true;

        if (!Auth::attempt($credentials, $remember)) {
            throw ValidationException::withMessages([
                'email' => [trans('auth.failed')],
            ]);
        }
    }

    /**
     * Log out the currently authenticated user.
     */
    public function logout(): void
    {
        Auth::logout();
    }
}
