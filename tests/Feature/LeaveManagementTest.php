<?php
namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\Employee;
use App\Models\Conge;

class LeaveManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Emplooyee
        $empRole = Role::create(['name' => 'employee']);
        $this->employeeUser = User::factory()->create();
        $this->employeeUser->roles()->attach($empRole);
        $this->employee = Employee::create([
            'user_id' => $this->employeeUser->id,
            'first_name' => 'Test',
            'last_name' => 'Emp'
        ]);

        // Manager
        $mgrRole = Role::create(['name' => 'manager']);
        $this->managerUser = User::factory()->create();
        $this->managerUser->roles()->attach($mgrRole);
    }

    public function test_employee_can_request_leave(): void
    {
        $response = $this->actingAs($this->employeeUser)->post('/conges', [
            'type' => 'annual',
            'start_date' => now()->addDays(2)->toDateString(),
            'end_date' => now()->addDays(5)->toDateString(),
            'reason' => 'Need a break.'
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('conges', [
            'employee_id' => $this->employee->id,
            'status' => 'pending'
        ]);
    }

    public function test_manager_can_approve_leave(): void
    {
        // First employee requests leave
        $leave = Conge::create([
            'employee_id' => $this->employee->id,
            'type' => 'annual',
            'start_date' => now()->addDays(2)->toDateString(),
            'end_date' => now()->addDays(5)->toDateString(),
            'reason' => 'Vacation',
            'status' => 'pending'
        ]);

        // Manager approves it
        $response = $this->actingAs($this->managerUser)->patch("/conges/{$leave->id}/status", [
            'status' => 'approved'
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('conges', [
            'id' => $leave->id,
            'status' => 'approved'
        ]);
    }
}
