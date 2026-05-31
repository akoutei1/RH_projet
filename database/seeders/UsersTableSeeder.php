<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('name', 'admin')->first();
        $managerRole = Role::where('name', 'manager')->first();
        $employeeRole = Role::where('name', 'employee')->first();
        $candidateRole = Role::where('name', 'candidate')->first();

        User::updateOrCreate(
            ['email' => 'admin@hrsys.com'],
            ['name' => 'System Admin', 'password' => 'password', 'email_verified_at' => now(), 'role_id' => $adminRole ? $adminRole->id : null]
        );


        User::updateOrCreate(
            ['email' => 'manager@hrsys.com'],
            ['name' => 'John Manager', 'password' => 'password', 'email_verified_at' => now(), 'role_id' => $managerRole ? $managerRole->id : null]
        );

        User::updateOrCreate(
            ['email' => 'employee@hrsys.com'],
            ['name' => 'Jane Employee', 'password' => 'password', 'email_verified_at' => now(), 'role_id' => $employeeRole ? $employeeRole->id : null]
        );

        User::updateOrCreate(
            ['email' => 'candidate@external.com'],
            ['name' => 'Sam Candidate', 'password' => 'password', 'email_verified_at' => now(), 'role_id' => $candidateRole ? $candidateRole->id : null]
        );
    }
}
