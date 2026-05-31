<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeSalaire extends Model
{
    protected $fillable = [
        'employe_id', 'ancien_salaire', 'nouveau_salaire', 'raison', 'date_changement'
    ];

    protected function casts(): array
    {
        return [
            'date_changement' => 'date',
            'ancien_salaire' => 'decimal:2',
            'nouveau_salaire' => 'decimal:2',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
