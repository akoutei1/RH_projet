<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

class OffreEmploi extends Model
{
    protected $table = 'offres_emploi';

    protected $fillable = [
        'titre', 'description', 'departement_id', 'manager_id', 
        'salaire_min', 'salaire_max', 'deadline', 'statut'
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'date',
            'salaire_min' => 'decimal:2',
            'salaire_max' => 'decimal:2',
        ];
    }

    protected static function booted()
    {
        static::saving(function ($offre) {
            if ($offre->manager_id && $offre->departement_id) {
                $manager = Employee::find($offre->manager_id);
                if ($manager && (int)$manager->departement_id !== (int)$offre->departement_id) {
                    throw ValidationException::withMessages([
                        'manager_id' => 'The manager must belong to the same departement as the offer.'
                    ]);
                }
            }
        });
    }

    public function departement(): BelongsTo
    {
        return $this->belongsTo(Departement::class);
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'manager_id');
    }

    public function candidatures(): HasMany
    {
        return $this->hasMany(Candidature::class);
    }
}
