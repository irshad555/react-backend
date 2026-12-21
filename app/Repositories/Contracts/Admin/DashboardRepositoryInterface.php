<?php

namespace App\Repositories\Contracts\Admin;

interface DashboardRepositoryInterface
{
    public function enquiriesCount(array $params = []): array;

    public function usersCount(array $params = []): int;
}
