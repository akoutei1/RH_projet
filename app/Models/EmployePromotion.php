<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployePromotion extends Model
{
    protected $fillable = [
        'employe_id', 'ancien_poste', 'nouveau_poste', 'ancien_niveau',
        'nouveau_niveau', 'ancien_salaire', 'nouveau_salaire', 'date_promotion'
    ];

    protected function casts(): array
    {
        return [
            'date_promotion' => 'date',
            'ancien_salaire' => 'decimal:2',
            'nouveau_salaire' => 'decimal:2',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
