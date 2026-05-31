<?php

$files = [
    // --- 1. AUTH REQUESTS ---
    'app/Http/Requests/Auth/LoginRequest.php' => <<<'PHP'
<?php
namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Any guest can login
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }
}
PHP,
    'app/Http/Requests/Auth/RegisterRequest.php' => <<<'PHP'
<?php
namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }
}
PHP,
    'app/Http/Requests/Auth/UpdateProfileRequest.php' => <<<'PHP'
<?php
namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.auth()->id()],
        ];
    }
}
PHP,

    // --- 2. CORE HR REQUESTS ---
    'app/Http/Requests/Employee/StoreEmployeeRequest.php' => <<<'PHP'
<?php
namespace App\Http\Requests\Employee;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') ?? false;
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'hire_date' => ['required', 'date'],
            'departement_id' => ['required', 'exists:departements,id'],
            'salary' => ['required', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'An employee or user with this email already exists.',
            'departement_id.exists' => 'The selected department is invalid.',
        ];
    }
}
PHP,
    'app/Http/Requests/Employee/UpdateEmployeeRequest.php' => <<<'PHP'
<?php
namespace App\Http\Requests\Employee;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Admin or the owner
        return $this->user()?->hasRole('admin') || $this->user()?->employee?->id === $this->employee->id;
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
            'departement_id' => ['sometimes', 'exists:departements,id'],
            'status' => ['sometimes', 'in:active,inactive,suspended'],
        ];
    }
}
PHP,
    'app/Http/Requests/Departement/StoreDepartementRequest.php' => <<<'PHP'
<?php
namespace App\Http\Requests\Departement;

use Illuminate\Foundation\Http\FormRequest;

class StoreDepartementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:departements,name'],
            'description' => ['nullable', 'string'],
        ];
    }
}
PHP,
    'app/Http/Requests/Departement/UpdateDepartementRequest.php' => <<<'PHP'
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
            'name' => ['required', 'string', 'max:255', 'unique:departements,name,'.$this->departement->id],
            'description' => ['nullable', 'string'],
        ];
    }
}
PHP,
    'app/Http/Requests/Hierarchy/AssignManagerRequest.php' => <<<'PHP'
<?php
namespace App\Http\Requests\Hierarchy;

use Illuminate\Foundation\Http\FormRequest;

class AssignManagerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') ?? false;
    }

    public function rules(): array
    {
        return [
            'manager_id' => ['required', 'exists:employees,id'],
        ];
    }
}
PHP,

    // --- 3. TIME/LEAVE REQUESTS ---
    'app/Http/Requests/Conge/StoreCongeRequest.php' => <<<'PHP'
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
            'type' => ['required', 'string', 'in:annual,sick,unpaid,maternity'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['required', 'string', 'max:1000'],
        ];
    }
}
PHP,
    'app/Http/Requests/Conge/UpdateCongeStatusRequest.php' => <<<'PHP'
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
PHP,
    'app/Http/Requests/Absence/StoreAbsenceRequest.php' => <<<'PHP'
<?php
namespace App\Http\Requests\Absence;

use Illuminate\Foundation\Http\FormRequest;

class StoreAbsenceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermissionTo('manage-leaves') ?? false;
    }

    public function rules(): array
    {
        return [
            'employee_id' => ['required', 'exists:employees,id'],
            'date' => ['required', 'date'],
            'reason' => ['required', 'string'],
        ];
    }
}
PHP,
    'app/Http/Requests/Absence/UpdateAbsenceRequest.php' => <<<'PHP'
<?php
namespace App\Http\Requests\Absence;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAbsenceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermissionTo('manage-leaves') ?? false;
    }

    public function rules(): array
    {
        return [
            'date' => ['required', 'date'],
            'reason' => ['required', 'string'],
        ];
    }
}
PHP,
    'app/Http/Requests/Absence/ValidateAbsenceRequest.php' => <<<'PHP'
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
PHP,

    // --- 4. PERFORMANCE REQUESTS ---
    'app/Http/Requests/Task/StoreTaskRequest.php' => <<<'PHP'
<?php
namespace App\Http\Requests\Task;

use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermissionTo('manage-performance') ?? false;
    }

    public function rules(): array
    {
        return [
            'employee_id' => ['required', 'exists:employees,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'due_date' => ['required', 'date', 'after_or_equal:today'],
        ];
    }
}
PHP,
    'app/Http/Requests/Task/UpdateTaskProgressRequest.php' => <<<'PHP'
<?php
namespace App\Http\Requests\Task;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskProgressRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Employee assigned to this task or manager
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
PHP,
    'app/Http/Requests/Evaluation/StoreEvaluationRequest.php' => <<<'PHP'
<?php
namespace App\Http\Requests\Evaluation;

use Illuminate\Foundation\Http\FormRequest;

class StoreEvaluationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermissionTo('manage-performance') ?? false;
    }

    public function rules(): array
    {
        return [
            'employee_id' => ['required', 'exists:employees,id'],
            'period' => ['required', 'date_format:Y-m'],
            'score' => ['required', 'numeric', 'min:0', 'max:100'],
            'comments' => ['nullable', 'string'],
        ];
    }
}
PHP,
    'app/Http/Requests/Evaluation/UpdateEvaluationRequest.php' => <<<'PHP'
<?php
namespace App\Http\Requests\Evaluation;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEvaluationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermissionTo('manage-performance') ?? false;
    }

    public function rules(): array
    {
        return [
            'score' => ['required', 'numeric', 'min:0', 'max:100'],
            'comments' => ['nullable', 'string'],
        ];
    }
}
PHP,

    // --- 5. RECRUITMENT REQUESTS ---
    'app/Http/Requests/Recruitment/StoreOffreEmploiRequest.php' => <<<'PHP'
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
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'requirements' => ['required', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'in:full-time,part-time,contract,internship'],
            'is_active' => ['boolean'],
            'departement_id' => ['required', 'exists:departements,id'],
        ];
    }
}
PHP,
    'app/Http/Requests/Recruitment/UpdateOffreEmploiRequest.php' => <<<'PHP'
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
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'requirements' => ['required', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'in:full-time,part-time,contract,internship'],
            'is_active' => ['boolean'],
            'departement_id' => ['required', 'exists:departements,id'],
        ];
    }
}
PHP,
    'app/Http/Requests/Recruitment/StoreCandidatureRequest.php' => <<<'PHP'
<?php
namespace App\Http\Requests\Recruitment;

use Illuminate\Foundation\Http\FormRequest;

class StoreCandidatureRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Candidates might not have user accounts initially, or they do
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'unique:candidats,email'],
            'phone' => ['required', 'string', 'max:20'],
            'cv' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'], // 5MB max
            'cover_letter' => ['nullable', 'string'],
        ];
    }
}
PHP,
    'app/Http/Requests/Recruitment/UpdateCandidatureStatusRequest.php' => <<<'PHP'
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
PHP,
    'app/Http/Requests/Recruitment/UpdateCandidatRequest.php' => <<<'PHP'
<?php
namespace App\Http\Requests\Recruitment;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCandidatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') ?? false;
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
        ];
    }
}
PHP,

    // --- 6. MIDDLEWARES ---
    'app/Http/Middleware/RoleMiddleware.php' => <<<'PHP'
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (! $request->user()) {
            return redirect('login');
        }

        // Suppose User model has `hasRole($role)`
        foreach ($roles as $role) {
            if ($request->user()->hasRole($role)) {
                return $next($request);
            }
        }

        abort(403, 'Unauthorized. Missing required role.');
    }
}
PHP,
    'app/Http/Middleware/PermissionMiddleware.php' => <<<'PHP'
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PermissionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $permission
     */
    public function handle(Request $request, Closure $next, $permission): Response
    {
        if (! $request->user()) {
            return redirect('login');
        }

        // Suppose User model has `hasPermissionTo($permission)`
        if ($request->user()->hasPermissionTo($permission)) {
            return $next($request);
        }

        abort(403, 'Unauthorized. Missing required permission.');
    }
}
PHP,

];

foreach ($files as $path => $content) {
    if (!is_dir(dirname($path))) {
        mkdir(dirname($path), 0777, true);
    }
    file_put_contents($path, $content);
}

echo "Phase 1: Security & Validation Layer Generated successfully!\n";
