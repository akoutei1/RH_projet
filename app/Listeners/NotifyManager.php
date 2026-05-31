<?php
namespace App\Listeners;

use App\Events\TaskAssigned;
use App\Models\Notification;

class NotifyManager
{
    public function handle(TaskAssigned $event): void
    {
        $managerId = $event->task->employee->manager_id;
        if($managerId && $manager = \App\Models\Employee::find($managerId)){
            Notification::create([
                'user_id' => $manager->user_id,
                'title' => 'Task Assigned',
                'description' => "Task '{$event->task->title}' assigned to {$event->task->employee->first_name}",
                'type' => 'task_assigned',
                'link' => route('tasks.show', $event->task->id)
            ]);
        }
    }
}
