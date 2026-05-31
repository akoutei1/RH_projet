<?php

namespace App\Http\Controllers;

use App\Models\Departement;
use App\Services\DepartementService;
use App\Http\Requests\Departement\StoreDepartementRequest;
use App\Http\Requests\Departement\UpdateDepartementRequest;
use Illuminate\Support\Facades\Log;

class DepartementController extends Controller
{
    public function __construct(protected DepartementService $departementService)
    {
    }

    /**
     * Display a listing of the departments.
     */
    public function index()
    {
        $departements = $this->departementService->getAllPaginated();
        return view('departements.index', compact('departements'));
    }

    /**
     * Show the form for creating a new department.
     */
    public function create()
    {
        return view('departements.create');
    }

    /**
     * Store a newly created department in storage.
     */
    public function store(StoreDepartementRequest $request)
    {
        try {
            $this->departementService->createDepartement($request->validated());
            return redirect()->route('departements.index')->with('success', 'Department created successfully.');
        } catch (\Exception $e) {
            Log::error('Error creating department: ' . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'Error creating department.']);
        }
    }

    /**
     * Display the specified department.
     */
    public function show(Departement $departement)
    {
        $details = $this->departementService->getDepartementDetails($departement);
        return view('departements.show', compact('departement', 'details'));
    }

    /**
     * Show the form for editing the specified department.
     */
    public function edit(Departement $departement)
    {
        return view('departements.edit', compact('departement'));
    }

    /**
     * Update the specified department in storage.
     */
    public function update(UpdateDepartementRequest $request, Departement $departement)
    {
        try {
            $this->departementService->updateDepartement($departement, $request->validated());
            return redirect()->route('departements.index')->with('success', 'Department updated successfully.');
        } catch (\Exception $e) {
            Log::error('Error updating department: ' . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'Error updating department.']);
        }
    }

    /**
     * Remove the specified department from storage.
     */
    public function destroy(Departement $departement)
    {
        try {
            $this->departementService->deleteDepartement($departement);
            return redirect()->route('departements.index')->with('success', 'Department deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Error deleting department: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Error deleting department.']);
        }
    }
}
