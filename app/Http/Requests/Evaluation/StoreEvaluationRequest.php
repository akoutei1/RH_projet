<?php
namespace App\Http\Requests\Evaluation;
use Illuminate\Foundation\Http\FormRequest;

class StoreEvaluationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && (auth()->user()->hasRole('admin') || auth()->user()->hasRole('manager'));
    }

    public function rules(): array
    {
        return [
            'employe_id' => ['required', 'exists:employees,id'],
            'periode' => ['required', 'date_format:Y-m'],
            'score_global' => ['required', 'numeric', 'min:0', 'max:100'],
            'note_communication' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'note_competence' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'commentaire' => ['nullable', 'string'],
        ];
    }
}
