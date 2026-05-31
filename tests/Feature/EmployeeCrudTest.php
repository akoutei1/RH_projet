<?php
namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\Departement;

class EmployeeCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Setup admin role
        $role = Role::create(['name' => 'admin']);
        $this->admin = User::factory()->create();
        $this->admin->roles()->attach($role);
    }

    public function test_admin_can_view_employees_list(): void
    {
        $response = $this->actingAs($this->admin)->get('/employees');
        $response->assertStatus(200);
    }

    public function test_admin_can_create_employee(): void
    {
        $department = Departement::create(['name' => 'IT']);

        $response = $this->actingAs($this->admin)->post('/employees', [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'johndoe@test.com',
            'hire_date' => '2023-01-01',
            'salary' => 5000,
            'departement_id' => $department->id
        ]);

        $response->assertRedirect(route('employees.index'));
        $this->assertDatabaseHas('employees', [
            'first_name' => 'John'
        ]);
        $this->assertDatabaseHas('users', [
            'email' => 'johndoe@test.com'
        ]);
    }
}
