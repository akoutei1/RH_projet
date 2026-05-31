<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Services\PerformanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PerformanceController extends Controller
{
    public function __construct(protected PerformanceService $performanceService)
    {
    }

    /**
     * Show overall performance reports.
     */
    public function index(Request $request)
    {
        $period = $request->get('period', now()->format('Y-m'));
        $reports = $this->performanceService->getCompanyWidePerformance($period);
        
        return view('performance.index', compact('reports', 'period'));
    }

    /**
     * Show calculated scores and performance for a specific employee.
     */
    public function show(Employee $employee, Request $request)
    {
        try {
            $period = $request->get('period', now()->format('Y-m'));
            $scoreDetails = $this->performanceService->calculateEmployeeScore($employee, $period);
            
            return view('performance.show', compact('employee', 'scoreDetails', 'period'));
        } catch (\Exception $e) {
            Log::error('Error loading performance details: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to load performance details.']);
        }
    }
}
