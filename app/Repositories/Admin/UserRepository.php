<?php

namespace App\Repositories\Admin;

use App\Models\User;
use App\Repositories\Contracts\Admin\UserRepositoryInterface;

class UserRepository implements UserRepositoryInterface
{
    /**
     * Fetch all users info.
     */
    public function all(array $params = [])
    {
        return User::with(['roles', 'status'])
            ->latest()
            ->get();
    }
}
