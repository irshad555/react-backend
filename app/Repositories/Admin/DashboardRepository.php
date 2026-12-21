<?php

namespace App\Repositories\Admin;

use App\Models\User;
use App\Repositories\Contracts\Admin\DashboardRepositoryInterface;
use Illuminate\Support\Facades\Schema;

class DashboardRepository implements DashboardRepositoryInterface
{
    public function enquiriesCount(array $params = []): array
    {
        return [
            'total' => 0,
            'by_type' => [],
            'this_week' => 0,
            'last_week' => 0,
            'percentage' => 0,
        ];
    }

    public function usersCount(array $params = []): int
    {
        if (! Schema::hasTable('users')) {
            return 0;
        }

        return User::count();
    }
}
