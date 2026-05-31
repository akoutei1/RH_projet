<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class SystemAlert extends Model
{
    protected $fillable = [
        'type', 'priority', 'message', 'alertable_id', 'alertable_type', 'is_resolved'
    ];

    protected function casts(): array
    {
        return ['is_resolved' => 'boolean'];
    }

    public function alertable(): MorphTo
    {
        return $this->morphTo();
    }
}
