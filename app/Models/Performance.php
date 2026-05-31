<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Performance extends Model
{
    // Computed data only, no mass assignment allowed
    protected $guarded = ['*'];

    protected function casts(): array
    {
        return [
            'attendance_score' => 'decimal:2',
            'task_score' => 'decimal:2',
            'evaluation_score' => 'decimal:2',
            'final_score' => 'decimal:2',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
