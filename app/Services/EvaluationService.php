<?php
namespace App\Services;

use App\Models\Evaluation;
use App\Models\User;
use App\Models\Performance;
use Illuminate\Pagination\LengthAwarePaginator;

class EvaluationService
{
    public function getAllEvaluationsPaginated(): LengthAwarePaginator
    {
        $query = Evaluation::with('employee', 'evaluator');

        // Manage Scoping: Managers only see evaluations in their own department
        $user = auth()->user();
        if ($user && $user->hasRole('manager') && $user->employee) {
            $query->whereHas('employee', function($q) use ($user) {
                $q->where('departement_id', $user->employee->departement_id);
            });
        }

        return $query->latest()->paginate(15);
    }

    public function createEvaluation(array $data, User $manager): Evaluation
    {
        $evaluation = Evaluation::create([
            'employe_id' => $data['employe_id'],
            'manager_id' => $manager->employee->id ?? $manager->id,
            'periode' => $data['periode'],
            'score_global' => $data['score_global'],
            'note_communication' => $data['note_communication'] ?? null,
            'note_competence' => $data['note_competence'] ?? null,
            'note_productivite' => $data['note_productivite'] ?? null,
            'commentaire' => $data['commentaire'] ?? null,
        ]);

        // Auto update Performance table
        Performance::updateOrCreate(
            ['employe_id' => $data['employe_id'], 'periode' => $data['periode']],
            ['evaluation_score' => $data['score_global']]
        );

        return $evaluation;
    }

    public function updateScores(Evaluation $evaluation, array $data): bool
    {
        $updated = $evaluation->update([
            'score_global' => $data['score_global'],
            'note_communication' => $data['note_communication'] ?? $evaluation->note_communication,
            'note_competence' => $data['note_competence'] ?? $evaluation->note_competence,
            'note_productivite' => $data['note_productivite'] ?? $evaluation->note_productivite,
            'commentaire' => $data['commentaire'] ?? $evaluation->commentaire,
        ]);

        // Refresh performance
        Performance::updateOrCreate(
            ['employe_id' => $evaluation->employe_id, 'periode' => $evaluation->periode],
            ['evaluation_score' => $data['score_global']]
        );

        return $updated;
    }
}
