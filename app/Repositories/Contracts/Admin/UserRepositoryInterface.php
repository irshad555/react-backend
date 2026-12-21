<?php

namespace App\Repositories\Contracts\Admin;

interface UserRepositoryInterface
{
    public function all(array $params = []);
}
