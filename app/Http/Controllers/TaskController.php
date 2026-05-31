<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Services\TaskService;
use App\Http\Requests\Task\StoreTaskRequest;
use App\Http\Requests\Task\UpdateTaskProgressRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TaskController extends Controller
{
    public function __construct(protected TaskService $taskService)
    {
    }

    /**
     * Display a listing of tasks.
     */
    public function index(Request $request)
    {
        $filters = $request->only(['status', 'employee_id']);
        $tasks = $this->taskService->getFilteredTasks($filters);
        
        return view('tasks.index', compact('tasks', 'filters'));
    }

    /**
     * Show the form for creating a new task.
     */
    public function create()
    {
        $departements = \App\Models\Departement::orderBy('nom')->get();
        // Get active employees grouped by department, or just all active ones
        $employees = \App\Models\Employee::where('statut', 'actif')->orderBy('nom')->get();
        
        return view('tasks.create', compact('departements', 'employees'));
    }

    /**
     * Assign a new task.
     */
    public function store(StoreTaskRequest $request)
    {
        try {
            $this->taskService->assignTask($request->validated());
            return redirect()->route('tasks.index')->with('success', 'Task assigned successfully.');
        } catch (\Exception $e) {
            Log::error('Error assigning task: ' . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'Failed to assign task.']);
        }
    }

    /**
     * Display the specified task.
     */
    public function show(Task $task)
    {
        return view('tasks.show', compact('task'));
    }

    /**
     * Update task progress or status.
     */
    public function updateProgress(UpdateTaskProgressRequest $request, Task $task)
    {
        try {
            $this->taskService->updateProgress($task, $request->validated());
            return redirect()->route('tasks.show', $task)->with('success', 'Task progress updated.');
        } catch (\Exception $e) {
            Log::error('Error updating task: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to update task progress.']);
        }
    }

    /**
     * Remove the specified task.
     */
    public function destroy(Task $task)
    {
        try {
            $this->taskService->deleteTask($task);
            return redirect()->route('tasks.index')->with('success', 'Task deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Error deleting task: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to delete task.']);
        }
    }
}
