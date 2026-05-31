<?php
namespace App\Events;

use App\Models\Employee;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SalaryUpdated
{
    use Dispatchable, SerializesModels;

    public $employee;
    public $newSalary;

    public function __construct(Employee $employee, $newSalary)
    {
        $this->employee = $employee;
        $this->newSalary = $newSalary;
    }
}
