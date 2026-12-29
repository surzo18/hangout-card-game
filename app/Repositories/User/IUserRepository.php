<?php

namespace App\Repositories\User;

use App\Models\User\User;
use App\Repositories\IWriteableModelRepository;

interface IUserRepository extends IWriteableModelRepository
{
    /**
     * Find an admin user by email.
     *
     * @param string $email
     * @return User|null
     */
    public function findAdminByEmail(string $email): ?User;
}
