<?php
namespace App\Http\Requests\Recruitment;
use Illuminate\Foundation\Http\FormRequest;

class UpdateOffreEmploiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') ?? false;
    }

    public function rules(): array
    {
        return [
            'titre' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'required', 'string'],
            'departement_id' => ['sometimes', 'required', 'exists:departements,id'],
            'manager_id' => ['sometimes', 'required', 'exists:employees,id'],
            'salaire_min' => ['nullable', 'numeric', 'min:0'],
            'salaire_max' => ['nullable', 'numeric', 'min:0', 'gte:salaire_min'],
            'deadline' => ['nullable', 'date'],
            'statut' => ['sometimes', 'required', 'in:open,closed'],
        ];
    }
}
