<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use App\Models\Employee;
use App\Services\EvaluationService;
use App\Http\Requests\Evaluation\StoreEvaluationRequest;
use App\Http\Requests\Evaluation\UpdateEvaluationRequest;
use Illuminate\Support\Facades\Log;

class EvaluationController extends Controller
{
    public function __construct(protected EvaluationService $evaluationService)
    {
    }

    /**
     * Display the evaluation history of a specific employee or all.
     */
    public function index()
    {
        $evaluations = $this->evaluationService->getAllEvaluationsPaginated();
        return view('evaluations.index', compact('evaluations'));
    }

    /**
     * Show the form for creating a new evaluation.
     */
    public function create(Employee $employee)
    {
        // Security check: Manager can only evaluate their own team
        $user = auth()->user();
        if ($user->hasRole('manager') && $user->employee && $employee->departement_id !== $user->employee->departement_id) {
            return redirect()->route('employees.index')->with('error', 'Vous ne pouvez évaluer que les employés de votre département.');
        }

        return view('evaluations.create', compact('employee'));
    }

    /**
     * Create/store a new evaluation.
     */
    public function store(StoreEvaluationRequest $request)
    {
        try {
            $employee = Employee::findOrFail($request->employe_id);
            $user = auth()->user();
            
            if ($user->hasRole('manager') && $user->employee && $employee->departement_id !== $user->employee->departement_id) {
                return redirect()->route('employees.index')->with('error', 'Action non autorisée.');
            }

            $this->evaluationService->createEvaluation($request->validated(), $user);
            return redirect()->route('evaluations.index')->with('success', 'Evaluation created successfully.');
        } catch (\Exception $e) {
            Log::error('Error creating evaluation: ' . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'Failed to create evaluation.']);
        }
    }

    /**
     * Display the specific evaluation.
     */
    public function show(Evaluation $evaluation)
    {
        return view('evaluations.show', compact('evaluation'));
    }

    /**
     * Show form to edit the evaluation scores.
     */
    public function edit(Evaluation $evaluation)
    {
        return view('evaluations.edit', compact('evaluation'));
    }

    /**
     * Update existing evaluation scores.
     */
    public function update(UpdateEvaluationRequest $request, Evaluation $evaluation)
    {
        try {
            $this->evaluationService->updateScores($evaluation, $request->validated());
            return redirect()->route('evaluations.show', $evaluation)->with('success', 'Evaluation scores updated.');
        } catch (\Exception $e) {
            Log::error('Error updating evaluation: ' . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'Failed to update evaluation.']);
        }
    }
}
