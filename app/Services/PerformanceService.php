<?php
namespace App\Services;

use App\Models\Employee;
use App\Models\Performance;
use Illuminate\Support\Facades\DB;

class PerformanceService
{
    public function getCompanyWidePerformance(string $periode)
    {
        return Performance::with('employee')
            ->where('periode', $periode)
            ->orderByDesc('final_score')
            ->paginate(20);
    }

    public function calculateEmployeeScore(Employee $employee, string $periode): array
    {
        // 1. Evaluations Score (70%)
        $evalScore = $employee->evaluations()->where('session_nom', 'like', "%$periode%")->avg('score') ?? 0;
        
        // 2. Tasks Score (30%)
        // Assuming period is YYYY-MM
        $month = substr($periode, 5, 2);
        $tasksCompleted = $employee->tasks()
            ->where('status', 'completed')
            ->whereMonth('updated_at', $month)
            ->count();
        
        $taskScore = min($tasksCompleted * 10, 100); // capped at 100
        
        $finalScore = ($evalScore * 0.7) + ($taskScore * 0.3);

        Performance::updateOrCreate(
            ['employe_id' => $employee->id, 'periode' => $periode],
            [
                'evaluation_score' => $evalScore,
                'task_score' => $taskScore,
                'final_score' => $finalScore,
                'attendance_score' => 100, // Default for now
            ]
        );

        return [
            'final_score' => $finalScore,
            'eval_score' => $evalScore,
            'tasks_completed' => $tasksCompleted
        ];
    }
}
