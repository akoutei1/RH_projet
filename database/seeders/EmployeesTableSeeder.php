<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;
use App\Models\User;
use App\Models\Departement;

class EmployeesTableSeeder extends Seeder
{
    public function run(): void
    {
        $deptIT = Departement::where('nom', 'Engineering')->first();
        
        $managerUser = User::where('email', 'manager@hrsys.com')->first();
        $employeeUser = User::where('email', 'employee@hrsys.com')->first();

        if ($deptIT && $managerUser && $employeeUser) {
            $manager = Employee::firstOrCreate(['user_id' => $managerUser->id], [
                'nom' => 'Manager',
                'prenom' => 'John',
                'departement_id' => $deptIT->id,
                'matricule' => 'EMP-001',
                'cin' => 'AB123456',
                'telephone' => '1234567890',
                'adresse' => ' Casablanca, Morocco',
                'date_naissance' => '1985-05-15',
                'sexe' => 'M',
                'poste' => 'Lead Engineer',
                'niveau' => 'Senior',
                'salaire_actuel' => 8500.00,
                'statut' => 'actif',
                'date_embauche' => '2020-01-15'
            ]);

            // Seed initial records for manager
            $manager->departementsHistory()->firstOrCreate(['departement_id' => $deptIT->id], ['date_debut' => '2020-01-15', 'raison' => 'Affectation initiale']);
            $manager->etatsHistory()->firstOrCreate(['statut' => 'actif'], ['date_changement' => '2020-01-15', 'raison' => 'Recrutement']);
            $manager->salaries()->firstOrCreate(['nouveau_salaire' => 8500], ['ancien_salaire' => 0, 'date_changement' => '2020-01-15', 'raison' => 'Salaire embauche']);

            $emp = Employee::firstOrCreate(['user_id' => $employeeUser->id], [
                'nom' => 'Employee',
                'prenom' => 'Jane',
                'departement_id' => $deptIT->id,
                'matricule' => 'EMP-002',
                'cin' => 'CD789012',
                'telephone' => '0987654321',
                'adresse' => 'Rabat, Morocco',
                'date_naissance' => '1992-08-20',
                'sexe' => 'F',
                'poste' => 'Software Developer',
                'niveau' => 'Junior',
                'salaire_actuel' => 5000.00,
                'statut' => 'actif',
                'date_embauche' => '2022-03-10'
            ]);

            // Seed initial records for employee
            $emp->departementsHistory()->firstOrCreate(['departement_id' => $deptIT->id], ['date_debut' => '2022-03-10', 'raison' => 'Affectation initiale']);
            $emp->etatsHistory()->firstOrCreate(['statut' => 'actif'], ['date_changement' => '2022-03-10', 'raison' => 'Recrutement']);
            $emp->salaries()->firstOrCreate(['nouveau_salaire' => 5000], ['ancien_salaire' => 0, 'date_changement' => '2022-03-10', 'raison' => 'Salaire embauche']);
            $emp->benefices()->firstOrCreate(['type' => 'Mutuelle'], ['valeur' => 300, 'description' => 'Couverture standard']);
        }
    }
}
