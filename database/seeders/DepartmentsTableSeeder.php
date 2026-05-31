<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Departement;

class DepartmentsTableSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            ['nom' => 'Human Resources', 'description' => 'Recruitment and company culture.'],
            ['nom' => 'Engineering', 'description' => 'Software development and IT operations.'],
            ['nom' => 'Marketing', 'description' => 'Advertising and brand management.'],
            ['nom' => 'Sales', 'description' => 'Client relations and outbound sales.'],
        ];

        foreach ($departments as $dept) {
            Departement::firstOrCreate(['nom' => $dept['nom']], $dept);
        }
    }
}
