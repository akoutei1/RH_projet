<?php
namespace App\Services;

use App\Models\Task;
use App\Events\TaskAssigned;

class TaskService
{
    public function getFilteredTasks(array $filters)
    {
        $query = Task::with('employee');
        
        $user = auth()->user();
        if ($user && $user->hasRole('manager') && $user->employee) {
            $query->where('manager_id', $user->employee->id);
        } elseif ($user && $user->hasRole('employee') && $user->employee) {
            $query->where('employe_id', $user->employee->id);
        }

        return $query
            ->when(isset($filters['status']), fn($q) => $q->where('status', $filters['status']))
            ->when(isset($filters['employe_id']), fn($q) => $q->where('employe_id', $filters['employe_id']))
            ->latest()
            ->paginate(15);
    }

    public function assignTask(array $data): Task
    {
        $task = Task::create([
            'employe_id' => $data['employe_id'],
            'manager_id' => auth()->user()->employee->id ?? 1, // Fallback if admin assigns
            'title' => $data['title'],
            'description' => $data['description'],
            'deadline' => $data['deadline'],
            'status' => 'pending',
            'progress' => 0,
        ]);
        
        event(new TaskAssigned($task));
        
        return $task;
    }

    public function updateProgress(Task $task, array $data): bool
    {
        return $task->update([
            'status' => $data['status'],
            'progress' => $data['progress'],
        ]);
    }

    public function deleteTask(Task $task): void
    {
        $task->delete();
    }
}
