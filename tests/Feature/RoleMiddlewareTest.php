<?php
namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Role;

class RoleMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_manager_route_blocks_standard_employee(): void
    {
        $role = Role::create(['name' => 'employee']);
        $employeeUser = User::factory()->create();
        $employeeUser->roles()->attach($role);

        // Attempting to access admin dashboard logic, typically behind admin|hr middleware
        $response = $this->actingAs($employeeUser)->get('/employees/create');
        
        $response->assertStatus(403);
    }

    public function test_manager_route_allows_authorized_role(): void
    {
        $role = Role::create(['name' => 'admin']);
        $adminUser = User::factory()->create();
        $adminUser->roles()->attach($role);

        $response = $this->actingAs($adminUser)->get('/employees/create');
        
        $response->assertStatus(200);
    }
}
