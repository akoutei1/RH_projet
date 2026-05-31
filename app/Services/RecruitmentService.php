<?php
namespace App\Services;

use App\Models\OffreEmploi;
use App\Models\Candidature;
use App\Models\Candidat;
use App\Events\CandidateApplied;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;

class RecruitmentService
{
    public function getAllCandidaturesPaginated(): LengthAwarePaginator
    {
        $query = Candidature::with(['offre', 'candidat']);

        $user = auth()->user();
        if ($user && $user->hasRole('manager') && $user->employee) {
            $query->whereHas('offre', function($q) use ($user) {
                $q->where('departement_id', $user->employee->departement_id);
            });
        }

        return $query->latest()->paginate(15);
    }

    public function applyToOffer(OffreEmploi $offre, array $data, $cvFile): Candidature
    {
        return DB::transaction(function () use ($offre, $data, $cvFile) {
            $candidat = Candidat::firstOrCreate(
                ['email' => $data['email']],
                [
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'phone' => $data['phone']
                ]
            );

            $cvPath = $cvFile->store('cvs');

            $candidature = Candidature::create([
                'offre_emploi_id' => $offre->id,
                'candidat_id' => $candidat->id,
                'cv_path' => $cvPath,
                'cover_letter' => $data['cover_letter'] ?? null,
                'status' => 'pending'
            ]);

            event(new CandidateApplied($candidature));

            return $candidature;
        });
    }

    public function updateStatus(Candidature $candidature, string $status): void
    {
        $candidature->update(['status' => $status]);
    }
}
