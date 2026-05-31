<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeBenefice extends Model
{
    protected $fillable = [
        'employe_id', 'type_benefice', 'nom', 'taux_employe',
        'taux_employeur', 'montant_mensuel', 'date_debut', 'date_fin', 'statut'
    ];

    protected function casts(): array
    {
        return [
            'date_debut' => 'date',
            'date_fin' => 'date',
            'taux_employe' => 'decimal:2',
            'taux_employeur' => 'decimal:2',
            'montant_mensuel' => 'decimal:2',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
