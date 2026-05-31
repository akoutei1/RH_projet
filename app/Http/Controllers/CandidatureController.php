<?php

namespace App\Http\Controllers;

use App\Models\Candidature;
use App\Models\OffreEmploi;
use App\Services\RecruitmentService;
use App\Http\Requests\Recruitment\StoreCandidatureRequest;
use App\Http\Requests\Recruitment\UpdateCandidatureStatusRequest;
use Illuminate\Support\Facades\Log;

class CandidatureController extends Controller
{
    public function __construct(protected RecruitmentService $recruitmentService)
    {
    }

    /**
     * Display all candidatures applied for job offers.
     */
    public function index()
    {
        $candidatures = $this->recruitmentService->getAllCandidaturesPaginated();
        return view('candidatures.index', compact('candidatures'));
    }

    /**
     * Show the form to apply to a specific offer.
     */
    public function create(OffreEmploi $offre)
    {
        return view('candidatures.create', compact('offre'));
    }

    /**
     * Apply to offer and upload CV.
     */
    public function store(StoreCandidatureRequest $request, OffreEmploi $offre)
    {
        try {
            $this->recruitmentService->applyToOffer($offre, $request->validated(), $request->file('cv'));
            return redirect()->route('offres.show', $offre)->with('success', 'Application submitted successfully.');
        } catch (\Exception $e) {
            Log::error('Application submission error: ' . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'Failed to submit application.']);
        }
    }

    /**
     * Display a specific candidature.
     */
    public function show(Candidature $candidature)
    {
        return view('candidatures.show', compact('candidature'));
    }

    /**
     * Update the status of a candidature (In review, Accepted, Rejected).
     */
    public function updateStatus(UpdateCandidatureStatusRequest $request, Candidature $candidature)
    {
        try {
            $this->recruitmentService->updateStatus($candidature, $request->validated('status'));
            return redirect()->route('candidatures.show', $candidature)->with('success', 'Candidature status updated.');
        } catch (\Exception $e) {
            Log::error('Error updating candidature status: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to update status.']);
        }
    }
}
