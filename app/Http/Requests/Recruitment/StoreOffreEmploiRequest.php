<?php
namespace App\Http\Requests\Recruitment;
use Illuminate\Foundation\Http\FormRequest;

class StoreOffreEmploiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') ?? false;
    }

    public function rules(): array
    {
        return [
            'titre' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'departement_id' => ['required', 'exists:departements,id'],
            'manager_id' => ['required', 'exists:employees,id'],
            'salaire_min' => ['nullable', 'numeric', 'min:0'],
            'salaire_max' => ['nullable', 'numeric', 'min:0', 'gte:salaire_min'],
            'deadline' => ['nullable', 'date', 'after_or_equal:today'],
            'statut' => ['required', 'in:open,closed'],
        ];
    }
}
