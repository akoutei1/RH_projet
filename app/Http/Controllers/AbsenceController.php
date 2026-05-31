<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use App\Services\AbsenceService;
use App\Http\Requests\Absence\StoreAbsenceRequest;
use App\Http\Requests\Absence\UpdateAbsenceRequest;
use App\Http\Requests\Absence\ValidateAbsenceRequest;
use Illuminate\Support\Facades\Log;

class AbsenceController extends Controller
{
    public function __construct(protected AbsenceService $absenceService)
    {
    }

    /**
     * Display a listing of absences.
     */
    public function index()
    {
        $absences = $this->absenceService->getAllPaginated();
        return view('absences.index', compact('absences'));
    }

    /**
     * Show the form for creating a new absence record.
     */
    public function create()
    {
        $user = auth()->user();
        $query = \App\Models\Employee::where('statut', 'actif');

        // Scoping: Manager only sees their department
        if ($user->hasRole('manager') && $user->employee) {
            $query->where('departement_id', $user->employee->departement_id);
        }

        $employees = $query->orderBy('nom')->get();
        return view('absences.create', compact('employees'));
    }

    /**
     * Store a newly created absence (e.g. reported by employee/HR).
     */
    public function store(StoreAbsenceRequest $request)
    {
        try {
            $this->absenceService->recordAbsence($request->validated());
            return redirect()->route('absences.index')->with('success', 'Absence recorded successfully.');
        } catch (\Exception $e) {
            Log::error('Error recording absence: ' . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'Failed to record absence.']);
        }
    }

    /**
     * Display the specified absence.
     */
    public function show(Absence $absence)
    {
        return view('absences.show', compact('absence'));
    }

    /**
     * Show the form for editing the absence details.
     */
    public function edit(Absence $absence)
    {
        return view('absences.edit', compact('absence'));
    }

    /**
     * Update the existing absence.
     */
    public function update(UpdateAbsenceRequest $request, Absence $absence)
    {
        try {
            $this->absenceService->updateAbsence($absence, $request->validated());
            return redirect()->route('absences.index')->with('success', 'Absence updated successfully.');
        } catch (\Exception $e) {
            Log::error('Error updating absence: ' . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'Failed to update absence.']);
        }
    }

    /**
     * Validate/Justify an absence.
     */
    public function validateAbsence(ValidateAbsenceRequest $request, Absence $absence)
    {
        try {
            $this->absenceService->validateAbsence($absence, $request->validated());
            return redirect()->route('absences.show', $absence)->with('success', 'Absence validation updated.');
        } catch (\Exception $e) {
            Log::error('Error validating absence: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to validate absence.']);
        }
    }

    /**
     * Remove the specified absence.
     */
    public function destroy(Absence $absence)
    {
        try {
            $this->absenceService->deleteAbsence($absence);
            return redirect()->route('absences.index')->with('success', 'Absence removed successfully.');
        } catch (\Exception $e) {
            Log::error('Error deleting absence: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to delete absence.']);
        }
    }
}
