<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function __construct(protected DashboardService $dashboardService)
    {
    }

    /**
     * Route user to appropriate dashboard based on roles.
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        if ($user->hasRole('admin')) {
            return $this->adminDashboard();
        }

        if ($user->hasRole('manager')) {
            return $this->managerDashboard();
        }

        return $this->employeeDashboard();
    }

    /**
     * Admin dashboard logic.
     */
    protected function adminDashboard()
    {
        try {
            $stats = $this->dashboardService->getAdminStatistics();
            return view('dashboard.admin', compact('stats'));
        } catch (\Exception $e) {
            Log::error('Admin dashboard error: ' . $e->getMessage());
            return view('dashboard.admin')->withErrors(['error' => 'Could not load statistics.']);
        }
    }

    /**
     * Manager dashboard logic.
     */
    protected function managerDashboard()
    {
        try {
            $stats = $this->dashboardService->getManagerStatistics(auth()->user()->employee);
            return view('dashboard.manager', compact('stats'));
        } catch (\Exception $e) {
            Log::error('Manager dashboard error: ' . $e->getMessage());
            return view('dashboard.manager')->withErrors(['error' => 'Could not load statistics.']);
        }
    }

    /**
     * Employee dashboard logic.
     */
    protected function employeeDashboard()
    {
        try {
            $stats = $this->dashboardService->getEmployeeStatistics(auth()->user()->employee);
            return view('dashboard.employee', compact('stats'));
        } catch (\Exception $e) {
            Log::error('Employee dashboard error: ' . $e->getMessage());
            return view('dashboard.employee')->withErrors(['error' => 'Could not load personalized statistics.']);
        }
    }
}
