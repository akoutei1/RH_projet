<?php
namespace App\Services;

use App\Models\Employee;
use App\Models\Task;
use App\Models\Departement;
use App\Models\Conge;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function getAdminStatistics(): array
    {
        return [
            'total_employees' => Employee::count(),
            'active_tasks' => Task::where('status', 'in_progress')->count(),
            'pending_leaves' => Conge::where('status', 'pending')->count(),
            'total_departments' => Departement::count(),
            'recent_leaves' => Conge::with('employee')->latest()->take(5)->get(),
        ];
    }

    public function getManagerStatistics(Employee $manager): array
    {
        // For simplicity, scope to manager's dept
        $deptId = $manager->departement_id;
        
        return [
            'team_size' => Employee::where('departement_id', $deptId)->count(),
            'pending_tasks' => Task::whereHas('employee', fn($q) => $q->where('departement_id', $deptId))->where('status', 'pending')->count(),
            'pending_leaves' => Conge::whereHas('employee', fn($q) => $q->where('departement_id', $deptId))->where('status', 'pending')->count(),
            'recent_tasks' => Task::whereHas('employee', fn($q) => $q->where('departement_id', $deptId))->latest()->take(5)->get()
        ];
    }

    public function getEmployeeStatistics(Employee $employee): array
    {
        return [
            'my_tasks' => $employee->tasks()->where('status', '!=', 'completed')->count(),
            'approved_leaves' => $employee->conges()->where('status', 'approved')->count(),
            'recent_tasks' => $employee->tasks()->latest()->take(5)->get()
        ];
    }
}
