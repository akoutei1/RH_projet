<?php

namespace App\Http\Controllers;

use App\Models\OffreEmploi;
use App\Services\OffreEmploiService;
use App\Http\Requests\Recruitment\StoreOffreEmploiRequest;
use App\Http\Requests\Recruitment\UpdateOffreEmploiRequest;
use Illuminate\Support\Facades\Log;

class OffreEmploiController extends Controller
{
    public function __construct(protected OffreEmploiService $offreService)
    {
    }

    /**
     * Display a listing of job offers.
     */
    public function index()
    {
        $offres = $this->offreService->getAllPaginated();
        return view('offres.index', compact('offres'));
    }

    /**
     * Show the form for creating a new job offer.
     */
    public function create()
    {
        $departements = \App\Models\Departement::orderBy('nom')->get();
        // Managers are employees with manager role
        $managers = \App\Models\Employee::whereHas('user.role', function($q) {
            $q->where('name', 'manager')->orWhere('name', 'admin');
        })->where('statut', 'actif')->get();

        return view('offres.create', compact('departements', 'managers'));
    }

    /**
     * Store a newly created job offer and assign to department/manager.
     */
    public function store(StoreOffreEmploiRequest $request)
    {
        try {
            $this->offreService->createOffer($request->validated());
            return redirect()->route('offres.index')->with('success', 'Job offer published successfully.');
        } catch (\Exception $e) {
            Log::error('Error creating job offer: ' . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'Failed to publish job offer.']);
        }
    }

    /**
     * Display the specified job offer.
     */
    public function show(OffreEmploi $offre)
    {
        return view('offres.show', compact('offre'));
    }

    /**
     * Show the form for editing the specified job offer.
     */
    public function edit(OffreEmploi $offre)
    {
        return view('offres.edit', compact('offre'));
    }

    /**
     * Update the specified job offer in storage.
     */
    public function update(UpdateOffreEmploiRequest $request, OffreEmploi $offre)
    {
        try {
            $this->offreService->updateOffer($offre, $request->validated());
            return redirect()->route('offres.index')->with('success', 'Job offer updated successfully.');
        } catch (\Exception $e) {
            Log::error('Error updating job offer: ' . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'Failed to update job offer.']);
        }
    }

    /**
     * Remove the specified job offer.
     */
    public function destroy(OffreEmploi $offre)
    {
        try {
            $this->offreService->deleteOffer($offre);
            return redirect()->route('offres.index')->with('success', 'Job offer removed successfully.');
        } catch (\Exception $e) {
            Log::error('Error deleting job offer: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to delete job offer.']);
        }
    }
}
