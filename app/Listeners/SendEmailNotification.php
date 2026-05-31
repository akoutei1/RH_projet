<?php
namespace App\Listeners;

use App\Events\EmployeeCreated;
use App\Models\EmailLog;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class SendEmailNotification implements ShouldQueue
{
    public function handle(EmployeeCreated $event): void
    {
        $email = $event->employee->user->email;
        $password = $event->password;
        
        Log::info("Email queued for $email with password $password");
        // Simulated Email Sent Action
        // Mail::to($email)->send(new WelcomeEmail($event->employee, $password));
        
        EmailLog::create([
            'user_id' => $event->employee->user_id,
            'subject' => 'Welcome to HR System',
            'status' => 'sent'
        ]);
    }
}
