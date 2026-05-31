<?php
namespace App\Services;

use App\Models\Conge;
use App\Models\Employee;
use App\Models\User;
use App\Events\LeaveApproved;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;

class CongeService
{
    public function getLeaveHistoryForAuthUser(): LengthAwarePaginator
    {
        $user = auth()->user();
        if ($user->hasRole('admin')) {
            return Conge::with('employee')->latest()->paginate(15);
        }

        if ($user->hasRole('manager') && $user->employee) {
            return Conge::whereHas('employee', function($q) use ($user) {
                $q->where('departement_id', $user->employee->departement_id);
            })->latest()->paginate(15);
        }

        return Conge::where('employe_id', $user->employee->id ?? 0)->latest()->paginate(15);
    }

    public function createLeaveRequest(array $data, Employee $employee): Conge
    {
        return Conge::create([
            'employe_id' => $employee->id,
            'type_conge' => $data['type_conge'],
            'date_debut' => $data['date_debut'],
            'date_fin' => $data['date_fin'],
            'nombre_jours' => $data['nombre_jours'] ?? 1,
            'motif' => $data['motif'],
            'statut' => 'pending'
        ]);
    }

    public function updateLeaveStatus(Conge $conge, string $status, User $adminUser): void
    {
        DB::transaction(function () use ($conge, $status, $adminUser) {
            $conge->update([
                'statut' => $status,
                'approved_by' => $adminUser->employee->id ?? null,
            ]);

            if ($status === 'approved') {
                event(new LeaveApproved($conge));
            }
        });
    }
}
