<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Services\EmployeManagerService;
use App\Http\Requests\Hierarchy\AssignManagerRequest;
use Illuminate\Support\Facades\Log;

class EmployeManagerController extends Controller
{
    public function __construct(protected EmployeManagerService $managerService)
    {
    }

    /**
     * Show the form to assign a manager.
     */
    public function edit(Employee $employee)
    {
        $managers = $this->managerService->getAvailableManagersFor($employee);
        return view('hierarchy.assign', compact('employee', 'managers'));
    }

    /**
     * Assign a manager to an employee.
     */
    public function update(AssignManagerRequest $request, Employee $employee)
    {
        try {
            $this->managerService->assignManager($employee, $request->validated('manager_id'));
            return redirect()->route('employees.show', $employee)->with('success', 'Manager assigned successfully.');
        } catch (\Exception $e) {
            Log::error('Error assigning manager: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to assign manager.']);
        }
    }

    /**
     * Remove the hierarchy relation (manager) from an employee.
     */
    public function destroy(Employee $employee)
    {
        try {
            $this->managerService->removeManager($employee);
            return redirect()->route('employees.show', $employee)->with('success', 'Manager removed successfully.');
        } catch (\Exception $e) {
            Log::error('Error removing manager: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to remove manager.']);
        }
    }

    /**
     * Show team members for a specific manager.
     */
    public function team(Employee $manager)
    {
        $team = $this->managerService->getTeamMembers($manager);
        return view('hierarchy.team', compact('manager', 'team'));
    }
}
