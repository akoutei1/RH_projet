<?php
namespace App\Http\Requests\Conge;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCongeStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermissionTo('manage-leaves') ?? false;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'string', 'in:approved,rejected'],
            'admin_comment' => ['nullable', 'string'],
        ];
    }
}
