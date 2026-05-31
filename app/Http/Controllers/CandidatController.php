<?php

namespace App\Http\Controllers;

use App\Models\Candidat;
use App\Services\CandidatService;
use App\Http\Requests\Recruitment\UpdateCandidatRequest;
use Illuminate\Support\Facades\Log;

class CandidatController extends Controller
{
    public function __construct(protected CandidatService $candidatService)
    {
    }

    /**
     * Display a listing of candidates.
     */
    public function index()
    {
        $candidats = $this->candidatService->getAllPaginated();
        return view('candidats.index', compact('candidats'));
    }

    /**
     * Display the candidate profile.
     */
    public function show(Candidat $candidat)
    {
        return view('candidats.show', compact('candidat'));
    }

    /**
     * Show the form for editing candidate profile.
     */
    public function edit(Candidat $candidat)
    {
        return view('candidats.edit', compact('candidat'));
    }

    /**
     * Update the candidate profile.
     */
    public function update(UpdateCandidatRequest $request, Candidat $candidat)
    {
        try {
            $this->candidatService->updateProfile($candidat, $request->validated());
            return redirect()->route('candidats.show', $candidat)->with('success', 'Candidate profile updated.');
        } catch (\Exception $e) {
            Log::error('Error updating candidate: ' . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'Failed to update candidate profile.']);
        }
    }
}
