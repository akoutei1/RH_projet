<?php
namespace App\Listeners;

use App\Events\TaskAssigned;
use App\Services\PerformanceService;

class UpdatePerformanceStats
{
    public function __construct(protected PerformanceService $performanceService)
    {
    }

    // We can listen to multiple events (e.g. TaskCompleted, EvaluationCreated) to trigger recalculation.
    // Assuming we do it when a task is completed (which might be handled via a custom event),
    // but for now we follow the structure.
    public function handle($event): void
    {
        // Example: Recalculate if $event is related to performance metrics
        if(isset($event->task) && $event->task->status === 'completed') {
            $this->performanceService->calculateEmployeeScore($event->task->employee, now()->format('Y-m'));
        }
    }
}
