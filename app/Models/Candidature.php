<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Candidature extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'candidat_id', 'offre_emploi_id', 'cv_path', 
        'lettre_motivation_path', 'score_cv', 'statut_traitement'
    ];

    public function candidat(): BelongsTo
    {
        return $this->belongsTo(Candidat::class);
    }

    public function offreEmploi(): BelongsTo
    {
        return $this->belongsTo(OffreEmploi::class, 'offre_emploi_id');
    }
}
