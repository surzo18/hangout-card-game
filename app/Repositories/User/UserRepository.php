<?php

namespace App\Repositories\User;

use App\Models\User\User;
use App\Repositories\WriteableModelRepository;

/**
 * Class UserRepository
 *
 * Handles database operations related to users.
 *
 * @package App\Repositories\UserRepository
 */
class UserRepository extends WriteableModelRepository implements IUserRepository
{
    /**
     * Find an admin user by email address.
     *
     * @param string $email
     * @return User|null
     */
    public function findAdminByEmail(string $email): ?User
    {
        return $this->query()
            ->where(User::EMAIL, $email)
            ->where(User::IS_ADMIN, true)
            ->first();
    }
}
