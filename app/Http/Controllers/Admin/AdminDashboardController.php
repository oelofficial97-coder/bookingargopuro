<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __construct(private readonly DashboardService $dashboardService) {}

    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => $this->dashboardService->getStatistics(),
            'bookingChart' => $this->dashboardService->getBookingChart(),
            'revenueChart' => $this->dashboardService->getRevenueChart(),
            'activeHiking' => $this->dashboardService->getActiveHiking(),
        ]);
    }
}
