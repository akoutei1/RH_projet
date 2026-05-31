<?php
namespace App\Http\Requests\Task;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskProgressRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'string', 'in:pending,in_progress,completed,overdue'],
            'progress' => ['required', 'integer', 'min:0', 'max:100'],
        ];
    }
}
