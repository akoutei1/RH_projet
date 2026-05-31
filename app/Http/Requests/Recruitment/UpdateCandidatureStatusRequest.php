<?php
namespace App\Http\Requests\Recruitment;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCandidatureStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') ?? false;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'string', 'in:pending,screening,interview,accepted,rejected'],
            'feedback' => ['nullable', 'string'],
        ];
    }
}
