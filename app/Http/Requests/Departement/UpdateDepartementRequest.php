<?php
namespace App\Http\Requests\Departement;
use Illuminate\Foundation\Http\FormRequest;

class UpdateDepartementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') ?? false;
    }

    public function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:255', 'unique:departements,nom,'.$this->departement->id],
            'description' => ['nullable', 'string'],
        ];
    }
}
