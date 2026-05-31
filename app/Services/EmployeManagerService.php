<?php
namespace App\Services;

use App\Models\Employee;

class EmployeManagerService
{
    public function getAvailableManagersFor(Employee $employee)
    {
        // Don't assign themselves as manager
        return Employee::where('id', '!=', $employee->id)->get();
    }

    public function assignManager(Employee $employee, int $manager_id): void
    {
        // Many to Many or Self referencing depending on DB structure.
        // Assuming direct supervisor relation: $employee->manager_id = $manager_id;
        // In the context of previous migrations, if it exists:
        // $employee->update(['manager_id' => $manager_id]);
        
        // Ensure no cyclical reference
        if($manager_id != $employee->id) {
            $employee->update(['manager_id' => $manager_id]);
        }
    }

    public function removeManager(Employee $employee): void
    {
        $employee->update(['manager_id' => null]);
    }

    public function getTeamMembers(Employee $manager)
    {
        return Employee::where('manager_id', $manager->id)->get();
    }
}
