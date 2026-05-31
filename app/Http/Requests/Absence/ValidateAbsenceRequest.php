<?php
namespace App\Http\Requests\Absence;
use Illuminate\Foundation\Http\FormRequest;

class ValidateAbsenceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermissionTo('manage-leaves') ?? false;
    }

    public function rules(): array
    {
        return [
            'is_justified' => ['required', 'boolean'],
            'justification_document' => ['nullable', 'file', 'mimes:pdf,jpg,png', 'max:2048'],
        ];
    }
}
