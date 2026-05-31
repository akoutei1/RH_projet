<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Employee extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'nom', 'prenom', 'departement_id', 'matricule', 'cin', 'telephone',
        'adresse', 'date_naissance', 'sexe', 'poste', 'niveau',
        'salaire_actuel', 'statut', 'date_embauche', 'photo'
    ];

    protected function casts(): array
    {
        return [
            'date_naissance' => 'date',
            'date_embauche' => 'date',
            'salaire_actuel' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function departement(): BelongsTo
    {
        return $this->belongsTo(Departement::class);
    }

    public function managers(): BelongsToMany
    {
        return $this->belongsToMany(Employee::class, 'employe_managers', 'employe_id', 'manager_id')
                    ->withPivot('date_debut', 'date_fin')
                    ->withTimestamps();
    }

    public function subordinates(): BelongsToMany
    {
        return $this->belongsToMany(Employee::class, 'employe_managers', 'manager_id', 'employe_id')
                    ->withPivot('date_debut', 'date_fin')
                    ->withTimestamps();
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'employe_id');
    }

    public function managedTasks(): HasMany
    {
        return $this->hasMany(Task::class, 'manager_id');
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'employe_id');
    }

    public function managedEvaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'manager_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'employe_id');
    }

    public function absences(): HasMany
    {
        return $this->hasMany(Absence::class, 'employe_id');
    }

    public function conges(): HasMany
    {
        return $this->hasMany(Conge::class, 'employe_id');
    }

    public function performances(): HasMany
    {
        return $this->hasMany(Performance::class, 'employe_id');
    }

    public function departementsHistory(): HasMany
    {
        return $this->hasMany(EmployeDepartement::class, 'employe_id');
    }

    public function etatsHistory(): HasMany
    {
        return $this->hasMany(EmployeEtat::class, 'employe_id');
    }

    public function salaries(): HasMany
    {
        return $this->hasMany(EmployeSalaire::class, 'employe_id');
    }

    public function salairesHistory(): HasMany
    {
        return $this->hasMany(EmployeSalaire::class, 'employe_id');
    }

    public function promotionsHistory(): HasMany
    {
        return $this->hasMany(EmployePromotion::class, 'employe_id');
    }

    public function benefices(): HasMany
    {
        return $this->hasMany(EmployeBenefice::class, 'employe_id');
    }

    /**
     * The manager record for this employee (in employe_managers, when they ARE a manager).
     * date_fin IS NULL => currently active manager.
     */
    public function managerRecord(): HasMany
    {
        return $this->hasMany(EmployeManager::class, 'manager_id');
    }
}
