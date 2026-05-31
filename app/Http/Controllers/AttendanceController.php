<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Services\AttendanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AttendanceController extends Controller
{
    public function __construct(protected AttendanceService $attendanceService)
    {
    }

    /**
     * Display attendance history.
     */
    public function index(Request $request)
    {
        $filters = $request->only(['date_from', 'date_to', 'employee_id']);
        $attendances = $this->attendanceService->getHistory($filters);
        
        return view('attendance.index', compact('attendances', 'filters'));
    }

    /**
     * Handle employee clock in.
     */
    public function clockIn(Request $request)
    {
        try {
            $employee = auth()->user()->employee;
            
            if (!$employee) {
                return back()->withErrors(['error' => 'Votre compte utilisateur n\'est pas relié à une fiche employé. Contactez l\'administrateur.']);
            }

            $this->attendanceService->clockIn($employee);
            
            return redirect()->route('dashboard.index')->with('success', 'Successfully clocked in.');
        } catch (\Exception $e) {
            Log::error('Clock-in error: ' . $e->getMessage());
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Handle employee clock out.
     */
    public function clockOut(Request $request)
    {
        try {
            $employee = auth()->user()->employee;

            if (!$employee) {
                return back()->withErrors(['error' => 'Votre compte utilisateur n\'est pas relié à une fiche employé. Contactez l\'administrateur.']);
            }

            $this->attendanceService->clockOut($employee);
            
            return redirect()->route('dashboard.index')->with('success', 'Successfully clocked out.');
        } catch (\Exception $e) {
            Log::error('Clock-out error: ' . $e->getMessage());
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Show employees currently late (retard management).
     */
    public function lateEmployees()
    {
        $lateRecords = $this->attendanceService->getLateEmployeesToday();
        return view('attendance.retards', compact('lateRecords'));
    }
}
