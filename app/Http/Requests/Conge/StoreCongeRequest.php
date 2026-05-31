<?php
namespace App\Http\Requests\Conge;
use Illuminate\Foundation\Http\FormRequest;

class StoreCongeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->employee;
    }

    public function rules(): array
    {
        return [
            'type_conge' => ['required', 'string', 'in:annuel,maladie,sans_solde,maternite'],
            'date_debut' => ['required', 'date', 'after_or_equal:today'],
            'date_fin' => ['required', 'date', 'after_or_equal:date_debut'],
            'nombre_jours' => ['required', 'integer', 'min:1'],
            'motif' => ['required', 'string', 'max:1000'],
        ];
    }
}
