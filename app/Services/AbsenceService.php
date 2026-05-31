<?php
namespace App\Services;

use App\Models\Absence;
use Illuminate\Pagination\LengthAwarePaginator;

class AbsenceService
{
    public function getAllPaginated(): LengthAwarePaginator
    {
        $query = Absence::with('employee');
        
        $user = auth()->user();
        if ($user->hasRole('manager') && $user->employee) {
            $query->whereHas('employee', function($q) use ($user) {
                $q->where('departement_id', $user->employee->departement_id);
            });
        }

        return $query->latest()->paginate(15);
    }

    public function recordAbsence(array $data): Absence
    {
        return Absence::create([
            'employe_id' => $data['employe_id'],
            'type' => $data['type'] ?? 'injustifiée',
            'date_debut' => $data['date_debut'],
            'date_fin' => $data['date_fin'] ?? $data['date_debut'],
            'justification' => $data['justification'] ?? null,
            'statut' => 'pending'
        ]);
    }

    public function updateAbsence(Absence $absence, array $data): bool
    {
        return $absence->update([
            'date_debut' => $data['date_debut'] ?? $absence->date_debut,
            'date_fin' => $data['date_fin'] ?? $absence->date_fin,
            'type' => $data['type'] ?? $absence->type,
            'justification' => $data['justification'] ?? $absence->justification,
        ]);
    }

    public function validateAbsence(Absence $absence, array $data): bool
    {
        $absence->statut = $data['statut'] ?? 'validated';
        $absence->justification = $data['justification'] ?? $absence->justification;
        return $absence->save();
    }

    public function deleteAbsence(Absence $absence): void
    {
        $absence->delete();
    }
}
