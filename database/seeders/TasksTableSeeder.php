<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Task;
use App\Models\Employee;

class TasksTableSeeder extends Seeder
{
    public function run(): void
    {
        $employee = Employee::where('matricule', 'EMP-002')->first();
        $manager = Employee::where('matricule', 'EMP-001')->first();
        
        if ($employee && $manager) {
            Task::firstOrCreate(['title' => 'Complete Onboarding Course'], [
                'employe_id' => $employee->id,
                'manager_id' => $manager->id,
                'description' => 'Finish reading the company handbook and take safety quizzes.',
                'priority' => 'high',
                'status' => 'pending',
                'progress' => 40,
                'deadline' => now()->addDays(5)->toDateString()
            ]);

            Task::firstOrCreate(['title' => 'Setup development environment'], [
                'employe_id' => $employee->id,
                'manager_id' => $manager->id,
                'description' => 'Install Laravel, Docker, and configure local hosts.',
                'priority' => 'medium',
                'status' => 'completed',
                'progress' => 100,
                'deadline' => now()->subDays(2)->toDateString()
            ]);
        }
    }
}
