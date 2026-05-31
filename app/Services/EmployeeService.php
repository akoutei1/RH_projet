<?php
namespace App\Services;

use App\Models\Employee;
use App\Models\Role;
use App\Models\User;
use App\Events\EmployeeCreated;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Pagination\LengthAwarePaginator;



class EmployeeService
{
    public function getAllEmployeesPaginated(array $filters = []): LengthAwarePaginator
    {
        $query = Employee::with('departement', 'user');

        // Manage Scoping: Managers only see their own department
        $user = auth()->user();
        if ($user && $user->hasRole('manager') && $user->employee) {
            $query->where('departement_id', $user->employee->departement_id);
        }

        if (!empty($filters['departement_id'])) {
            $query->where('departement_id', $filters['departement_id']);
        }

        if (!empty($filters['statut'])) {
            $query->where('statut', $filters['statut']);
        }

        if (!empty($filters['role_id'])) {
            $query->whereHas('user', function ($q) use ($filters) {
                $q->where('role_id', $filters['role_id']);
            });
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%$search%")
                  ->orWhere('prenom', 'like', "%$search%")
                  ->orWhere('matricule', 'like', "%$search%");
            });
        }

        if (!empty($filters['only_managers'])) {
            $query->whereHas('managerRecord', function ($q) {
                $q->whereNull('date_fin');
            });
        }

        return $query->latest()->paginate(15)->withQueryString();
    }

    public function createEmployee(array $data): Employee
    {
        return DB::transaction(function () use ($data) {
            $password = Str::random(12);
            
            // Create user account automatically
            $user = User::create([
                'name' => trim(($data['prenom'] ?? '') . ' ' . ($data['nom'] ?? '')),
                'email' => $data['email'],
                'password' => $password,
                'role_id' => $data['role_id'] ?? 3 // Fallback to 3 if not provided
            ]);

            $employee = Employee::create([
                'user_id' => $user->id,
                'nom' => $data['nom'],
                'prenom' => $data['prenom'],
                'departement_id' => $data['departement_id'],
                'matricule' => $data['matricule'],
                'cin' => $data['cin'],
                'telephone' => $data['telephone'] ?? null,
                'adresse' => $data['adresse'] ?? null,
                'date_naissance' => $data['date_naissance'],
                'sexe' => $data['sexe'],
                'poste' => $data['poste'],
                'niveau' => $data['niveau'],
                'salaire_actuel' => $data['salaire_actuel'],
                'statut' => $data['statut'] ?? 'actif',
                'date_embauche' => $data['date_embauche'],
                'photo' => $data['photo'] ?? null,
            ]);

            // Save Initial Salary record
            $employee->salaries()->create([
                'ancien_salaire' => 0,
                'nouveau_salaire' => $data['salaire_actuel'],
                'date_changement' => $data['date_embauche'],
                'raison' => 'Salaire initial à l\'embauche'
            ]);

            // Save Initial Department History
            $employee->departementsHistory()->create([
                'departement_id' => $data['departement_id'],
                'date_debut' => $data['date_embauche'],
                'raison' => 'Affectation initiale'
            ]);

            // Save Initial Status History
            $employee->etatsHistory()->create([
                'etat' => $data['statut'] ?? 'actif',
                'date_debut' => $data['date_embauche'],
                'raison' => 'État initial à l\'embauche'
            ]);

            // Auto-register as Manager if role is manager
            $managerRole = Role::where('name', 'manager')->first();
            if ($managerRole && (int)$data['role_id'] === (int)$managerRole->id) {
                DB::table('employe_managers')->insert([
                    'employe_id'  => $employee->id,
                    'manager_id'  => $employee->id, // self-reference: the employee IS the manager
                    'date_debut'  => $data['date_embauche'],
                    'date_fin'    => null,           // null = currently active
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);
            }

            // Flash the plain-text password so admin can note it
            session()->flash('employee_password', $password);
            session()->flash('employee_email', $data['email']);

            event(new EmployeeCreated($employee, $password));

            return $employee;
        });
    }

    public function getEmployeeDetails(Employee $employee): array
    {
        return [
            'salaries' => $employee->salaries()->latest()->get(),
            'leaves' => $employee->conges()->latest()->take(5)->get(),
            'evaluations' => $employee->evaluations()->latest()->take(3)->get(),
            'departements' => $employee->departementsHistory()->with('departement')->latest()->get(),
            'etats' => $employee->etatsHistory()->latest()->get(),
            'promotions' => $employee->promotionsHistory()->latest()->get(),
            'benefices' => $employee->benefices()->latest()->get(),
        ];
    }

    public function updateEmployee(Employee $employee, array $data): bool
    {
        return DB::transaction(function () use ($employee, $data) {
            $oldDeptId = $employee->departement_id;
            $oldPoste = $employee->poste;
            $oldStatut = $employee->statut;

            $employee->update([
                'nom' => $data['nom'] ?? $employee->nom,
                'prenom' => $data['prenom'] ?? $employee->prenom,
                'departement_id' => $data['departement_id'] ?? $employee->departement_id,
                'matricule' => $data['matricule'] ?? $employee->matricule,
                'cin' => $data['cin'] ?? $employee->cin,
                'telephone' => $data['telephone'] ?? $employee->telephone,
                'adresse' => $data['adresse'] ?? $employee->adresse,
                'date_naissance' => $data['date_naissance'] ?? $employee->date_naissance,
                'sexe' => $data['sexe'] ?? $employee->sexe,
                'poste' => $data['poste'] ?? $employee->poste,
                'niveau' => $data['niveau'] ?? $employee->niveau,
                'salaire_actuel' => $data['salaire_actuel'] ?? $employee->salaire_actuel,
                'statut' => $data['statut'] ?? $employee->statut,
                'date_embauche' => $data['date_embauche'] ?? $employee->date_embauche,
            ]);

            // Update user name as well
            $employee->user->update([
                'name' => trim(($data['prenom'] ?? $employee->prenom) . ' ' . ($data['nom'] ?? $employee->nom)),
            ]);

            // 1. Record Department History if changed
            if (isset($data['departement_id']) && $data['departement_id'] != $oldDeptId) {
                $employee->departementsHistory()->create([
                    'departement_id' => $data['departement_id'],
                    'date_debut' => now(),
                    'raison' => 'Mutation interne'
                ]);
            }

            // 2. Record Promotion if Poste changed
            if (isset($data['poste']) && $data['poste'] != $oldPoste) {
                $employee->promotionsHistory()->create([
                    'ancien_poste' => $oldPoste,
                    'nouveau_poste' => $data['poste'],
                    'date_promotion' => now(),
                ]);
            }

            // 3. Record Status Change
            if (isset($data['statut']) && $data['statut'] != $oldStatut) {
                $employee->etatsHistory()->create([
                    'etat' => $data['statut'],
                    'date_debut' => now(),
                    'raison' => $data['raison'] ?? 'Mise à jour manuelle'
                ]);
            }
            
            return true;
        });
    }

    public function deleteEmployee(Employee $employee): void
    {
        DB::transaction(function () use ($employee) {
            $user = $employee->user;
            $employee->delete();
            if($user) $user->delete();
        });
    }
}
