<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Services\EmployeeService;
use App\Http\Requests\Employee\StoreEmployeeRequest;
use App\Http\Requests\Employee\UpdateEmployeeRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class EmployeeController extends Controller
{
    use AuthorizesRequests;

    public function __construct(protected EmployeeService $employeeService)
    {
    }

    /**
     * Display a listing of employees.
     */
    public function index(\Illuminate\Http\Request $request)
    {
        $filters = $request->only(['departement_id', 'statut', 'search', 'only_managers', 'role_id']);
        $employees = $this->employeeService->getAllEmployeesPaginated($filters);
        $departements = \App\Models\Departement::orderBy('nom')->get();
        $roles = \App\Models\Role::orderBy('name')->get();
        return view('employees.index', compact('employees', 'departements', 'roles', 'filters'));
    }

    /**
     * Show the form for creating a new employee.
     */
    public function create()
    {
        return view('employees.create');
    }

    /**
     * Store a newly created employee.
     */
    public function store(StoreEmployeeRequest $request)
    {
        try {
            $employee = $this->employeeService->createEmployee($request->validated());
            return redirect()->route('employees.index')
                ->with('success', 'Employé créé avec succès. Voir les identifiants de connexion ci-dessous.');
        } catch (\Exception $e) {
            Log::error('Error creating employee: ' . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'Échec de la création : ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified employee details.
     */
    public function show(Employee $employee)
    {
        $user = auth()->user();
        if ($user->hasRole('manager') && $user->employee && $employee->departement_id !== $user->employee->departement_id) {
            return redirect()->route('employees.index')->with('error', 'Vous n\'êtes pas autorisé à voir cet employé.');
        }

        $details = $this->employeeService->getEmployeeDetails($employee);
        return view('employees.show', compact('employee', 'details'));
    }

    /**
     * Show the form for editing the specified employee.
     */
    public function edit(Employee $employee)
    {
        $user = auth()->user();
        if ($user->hasRole('manager') && $user->employee && $employee->departement_id !== $user->employee->departement_id) {
            return redirect()->route('employees.index')->with('error', 'Vous n\'êtes pas autorisé à modifier cet employé.');
        }

        return view('employees.edit', compact('employee'));
    }

    /**
     * Update the specified employee.
     */
    public function update(UpdateEmployeeRequest $request, Employee $employee)
    {
        $user = auth()->user();
        if ($user->hasRole('manager') && $user->employee && $employee->departement_id !== $user->employee->departement_id) {
            return redirect()->route('employees.index')->with('error', 'Vous n\'êtes pas autorisé à modifier cet employé.');
        }

        try {
            $this->employeeService->updateEmployee($employee, $request->validated());
            return redirect()->route('employees.index')->with('success', 'Employee updated successfully.');
        } catch (\Exception $e) {
            Log::error('Error updating employee: ' . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'Failed to update employee.']);
        }
    }

    /**
     * Remove the specified employee.
     */
    public function destroy(Employee $employee)
    {
        $user = auth()->user();
        if ($user->hasRole('manager') && $user->employee && $employee->departement_id !== $user->employee->departement_id) {
            return redirect()->route('employees.index')->with('error', 'Vous n\'êtes pas autorisé à supprimer cet employé.');
        }

        try {
            $this->employeeService->deleteEmployee($employee);
            return redirect()->route('employees.index')->with('success', 'Employee deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Error deleting employee: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to delete employee.']);
        }
    }

    /**
     * Add a benefit to an employee.
     */
    public function addBenefit(\Illuminate\Http\Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:100',
            'type_benefice' => 'required|string|max:100',
            'montant_mensuel' => 'required|numeric|min:0',
            'date_debut' => 'required|date',
        ]);

        $employee->benefices()->create($validated);

        return back()->with('success', 'Benefit added successfully.');
    }

    /**
     * Promote an employee.
     */
    public function promote(\Illuminate\Http\Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'nouveau_poste' => 'required|string|max:255',
            'nouveau_niveau' => 'required|string|max:255',
            'nouveau_salaire' => 'required|numeric|min:0',
            'nouveau_departement_id' => 'required|exists:departements,id',
        ]);

        $oldPoste = $employee->poste;
        $oldSalaire = $employee->salaire_actuel;
        $oldDeptId = $employee->departement_id;

        // Update employee record
        $employee->update([
            'poste' => $validated['nouveau_poste'],
            'niveau' => $validated['nouveau_niveau'],
            'salaire_actuel' => $validated['nouveau_salaire'],
            'departement_id' => $validated['nouveau_departement_id'],
        ]);

        // Record Salary History if changed
        if ($oldSalaire != $validated['nouveau_salaire']) {
            $employee->salaries()->create([
                'ancien_salaire' => $oldSalaire,
                'nouveau_salaire' => $validated['nouveau_salaire'],
                'date_changement' => now(),
                'raison' => 'Promotion vers ' . $validated['nouveau_poste']
            ]);
        }

        // Record Promotion History
        $employee->promotionsHistory()->create([
            'ancien_poste' => $oldPoste,
            'nouveau_poste' => $validated['nouveau_poste'],
            'ancien_niveau' => $employee->getOriginal('niveau') ?? 'N/A', // getOriginal since we already updated it
            'nouveau_niveau' => $validated['nouveau_niveau'],
            'ancien_salaire' => $oldSalaire,
            'nouveau_salaire' => $validated['nouveau_salaire'],
            'date_promotion' => now(),
        ]);

        // Record Department History if changed
        if ($oldDeptId != $validated['nouveau_departement_id']) {
            $employee->departementsHistory()->create([
                'departement_id' => $validated['nouveau_departement_id'],
                'date_debut' => now(),
                'raison' => 'Mutation suite à promotion'
            ]);
        }

        return back()->with('success', 'Employee promoted and transferred successfully!');
    }
}
