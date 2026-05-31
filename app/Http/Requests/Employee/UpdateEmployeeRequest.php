<?php
namespace App\Http\Requests\Employee;
use Illuminate\Foundation\Http\FormRequest;

class UpdateEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') || $this->user()?->employee?->id === $this->employee->id;
    }

    public function rules(): array
    {
        return [
            'matricule' => ['sometimes', 'string', 'max:50'],
            'cin' => ['sometimes', 'string', 'max:20'],
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'telephone' => ['nullable', 'string', 'max:20'],
            'adresse' => ['nullable', 'string'],
            'date_naissance' => ['sometimes', 'date'],
            'sexe' => ['sometimes', 'in:M,F'],
            'poste' => ['sometimes', 'string', 'max:255'],
            'niveau' => ['sometimes', 'string', 'max:255'],
            'departement_id' => ['sometimes', 'exists:departements,id'],
            'salaire_actuel' => ['sometimes', 'numeric', 'min:0'],
            'statut' => ['sometimes', 'in:actif,inactif,suspendu'],
            'date_embauche' => ['sometimes', 'date'],
        ];
    }
}
