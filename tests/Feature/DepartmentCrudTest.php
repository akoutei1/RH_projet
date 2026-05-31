<?php
namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\Departement;

class DepartmentCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $role = Role::create(['name' => 'admin']);
        $this->admin = User::factory()->create();
        $this->admin->roles()->attach($role);
    }

    public function test_admin_can_create_department(): void
    {
        $response = $this->actingAs($this->admin)->post('/departements', [
            'name' => 'Finance',
            'description' => 'Handles company money'
        ]);

        $response->assertRedirect(route('departements.index'));
        $this->assertDatabaseHas('departements', [
            'name' => 'Finance'
        ]);
    }

    public function test_regular_user_cannot_create_department(): void
    {
        $role = Role::create(['name' => 'employee']);
        $user = User::factory()->create();
        $user->roles()->attach($role);

        $response = $this->actingAs($user)->post('/departements', [
            'name' => 'Legal'
        ]);

        // Expect specific code via RoleMiddleware (normally 403)
        $response->assertStatus(403);
    }
}
