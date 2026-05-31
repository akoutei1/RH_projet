<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeManager extends Model
{
    protected $table = 'employe_managers';

    protected $fillable = [
        'employe_id', 'manager_id', 'date_debut', 'date_fin'
    ];

    protected function casts(): array
    {
        return [
            'date_debut' => 'date',
            'date_fin'   => 'date',
        ];
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employe_id');
    }

    public function manager()
    {
        return $this->belongsTo(Employee::class, 'manager_id');
    }
}
