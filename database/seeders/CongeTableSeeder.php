<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Conge;
use App\Models\Employee;

class CongeTableSeeder extends Seeder
{
    public function run(): void
    {
        $employee = Employee::where('matricule', 'EMP-002')->first();
        
        if ($employee) {
            Conge::firstOrCreate([
                'employe_id' => $employee->id, 
                'date_debut' => now()->addDays(10)->toDateString()
            ], [
                'type_conge' => 'annuel',
                'date_fin' => now()->addDays(15)->toDateString(),
                'nombre_jours' => 5,
                'motif' => 'Family vacation trip.',
                'statut' => 'pending'
            ]);
        }
    }
}
