<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Evaluation extends Model
{
    protected $fillable = [
        'employe_id', 'manager_id', 'periode', 'score_global', 
        'note_communication', 'note_competence', 'note_productivite', 'commentaire'
    ];

    protected function casts(): array
    {
        return [
            'score_global' => 'decimal:2',
            'note_communication' => 'decimal:2',
            'note_competence' => 'decimal:2',
            'note_productivite' => 'decimal:2',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employe_id');
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'manager_id');
    }
}
