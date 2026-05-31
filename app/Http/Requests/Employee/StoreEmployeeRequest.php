<?php
namespace App\Http\Requests\Employee;
use Illuminate\Foundation\Http\FormRequest;

class StoreEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') ?? false;
    }

    public function rules(): array
    {
        return [
            'matricule' => ['required', 'string', 'max:50', 'unique:employees,matricule'],
            'cin' => ['required', 'string', 'max:20', 'unique:employees,cin'],
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'unique:users,email'],
            'telephone' => ['nullable', 'string', 'max:10'],
            'adresse' => ['nullable', 'string'],
            'date_naissance' => ['required', 'date'],
            'sexe' => ['required', 'in:M,F'],
            'poste' => ['required', 'string', 'max:255'],
            'niveau' => ['required', 'string', 'max:255'],
            'date_embauche' => ['required', 'date'],
            'departement_id' => ['required', 'exists:departements,id'],
            'role_id' => ['required', 'exists:roles,id'],
            'salaire_actuel' => ['required', 'numeric', 'min:0'],
        ];
    }
}
