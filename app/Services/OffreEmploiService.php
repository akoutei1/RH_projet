<?php

namespace App\Services;

use App\Models\OffreEmploi;
use Illuminate\Pagination\LengthAwarePaginator;

class OffreEmploiService
{
    /**
     * Get all job offers paginated.
     */
    public function getAllPaginated(): LengthAwarePaginator
    {
        $query = OffreEmploi::latest();
        
        $user = auth()->user();
        if ($user && $user->hasRole('manager') && $user->employee) {
            $query->where('departement_id', $user->employee->departement_id);
        }

        return $query->paginate(15);
    }

    /**
     * Create a new job offer.
     */
    public function createOffer(array $data): OffreEmploi
    {
        return OffreEmploi::create($data);
    }

    /**
     * Update an existing job offer.
     */
    public function updateOffer(OffreEmploi $offre, array $data): bool
    {
        return $offre->update($data);
    }

    /**
     * Delete a job offer.
     */
    public function deleteOffer(OffreEmploi $offre): bool
    {
        return $offre->delete();
    }
}
