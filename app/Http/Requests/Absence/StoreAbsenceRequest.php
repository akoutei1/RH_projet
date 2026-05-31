<?php
namespace App\Http\Requests\Absence;
use Illuminate\Foundation\Http\FormRequest;

class StoreAbsenceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && (auth()->user()->hasRole('admin') || auth()->user()->hasRole('manager'));
    }

    public function rules(): array
    {
        return [
            'employe_id' => ['required', 'exists:employees,id'],
            'type' => ['required', 'string'],
            'date_debut' => ['required', 'date'],
            'justification' => ['nullable', 'string'],
        ];
    }
}
