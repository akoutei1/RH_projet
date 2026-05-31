<?php
namespace App\Listeners;

use App\Events\LeaveApproved;
use App\Models\SystemAlert;

class CreateSystemAlert
{
    public function handle(LeaveApproved $event): void
    {
        SystemAlert::create([
            'message' => "Leave approved for " . $event->conge->employee->first_name,
            'type' => 'info'
        ]);
    }
}
