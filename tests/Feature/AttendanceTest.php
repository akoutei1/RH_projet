<?php
namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\Employee;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $role = Role::create(['name' => 'employee']);
        $user = User::factory()->create();
        $user->roles()->attach($role);
        $this->employeeUser = $user;
        
        $this->employee = Employee::create([
            'user_id' => $user->id,
            'first_name' => 'Test',
            'last_name' => 'Emp'
        ]);
    }

    public function test_employee_can_clock_in(): void
    {
        $response = $this->actingAs($this->employeeUser)->post('/attendance/clock-in');
        $response->assertRedirect();
        $this->assertDatabaseHas('attendances', [
            'employee_id' => $this->employee->id,
            'date' => now()->toDateString()
        ]);
    }

    public function test_employee_can_clock_out(): void
    {
        // First clock in
        $this->actingAs($this->employeeUser)->post('/attendance/clock-in');
        
        // Then clock out
        $response = $this->actingAs($this->employeeUser)->post('/attendance/clock-out');
        $response->assertRedirect();
        
        $this->assertDatabaseHas('attendances', [
            'employee_id' => $this->employee->id,
            'date' => now()->toDateString()
        ]);
        
        $attendance = \App\Models\Attendance::where('employee_id', $this->employee->id)->where('date', now()->toDateString())->first();
        $this->assertNotNull($attendance->time_out);
    }
}
