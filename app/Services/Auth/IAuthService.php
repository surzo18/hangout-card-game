<?php

namespace App\Services\Auth;

use App\Services\IBaseService;

interface IAuthService extends IBaseService
{
    /**
     * Attempt to login using given credentials.
     *
     * @param array $credentials
     * @param bool $remember
     * @return void
     */
    public function login(array $credentials, bool $remember): void;

    /**
     * Logout the current user.
     *
     * @return void
     */
    public function logout(): void;
}
