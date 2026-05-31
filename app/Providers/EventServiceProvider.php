<?php
namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use App\Events\EmployeeCreated;
use App\Events\LeaveApproved;
use App\Events\CandidateApplied;
use App\Events\TaskAssigned;
use App\Events\SalaryUpdated;
use App\Listeners\SendEmailNotification;
use App\Listeners\CreateSystemAlert;
use App\Listeners\NotifyManager;
use App\Listeners\UpdatePerformanceStats;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        EmployeeCreated::class => [
            SendEmailNotification::class,
        ],
        LeaveApproved::class => [
            CreateSystemAlert::class,
        ],
        CandidateApplied::class => [
            // Example: NotifyRecruitmentTeam::class
        ],
        TaskAssigned::class => [
            NotifyManager::class,
        ],
        SalaryUpdated::class => [
            CreateSystemAlert::class,
        ],
        // Additional mappings can be grouped here to update stats when relevant
        // e.g. TaskCompleted::class => [UpdatePerformanceStats::class]
    ];

    public function boot(): void
    {
        //
    }
}
