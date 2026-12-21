<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Repositories\Contracts\Admin\DashboardRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private DashboardRepositoryInterface $dashboardRepository;

    public function __construct(DashboardRepositoryInterface $dashboardRepository)
    {
        $this->dashboardRepository = $dashboardRepository;
    }

    /**
     * Display the admin dashboard.
     */
    public function index(Request $request): View
    {
        $stats = [
            'total_users' => User::count(),
            'recent_users' => User::with(['roles', 'status'])->latest()->take(5)->get(),
        ];

        $enquiriesCount = $this->dashboardRepository->enquiriesCount($request->all());
        $usersCount = $this->dashboardRepository->usersCount($request->all());

        return view('admin.dashboard', compact('stats', 'enquiriesCount', 'usersCount'));
    }
}
