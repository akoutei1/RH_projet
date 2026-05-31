<?php
namespace App\Services;

use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;

class AttendanceService
{
    public function getHistory(array $filters): LengthAwarePaginator
    {
        $query = Attendance::with('employee');
        
        $user = auth()->user();
        if ($user && $user->hasRole('manager') && $user->employee) {
            $query->whereHas('employee', function($q) use ($user) {
                $q->where('departement_id', $user->employee->departement_id);
            });
        } elseif ($user && $user->hasRole('employee') && $user->employee) {
            $query->where('employe_id', $user->employee->id);
        }

        return $query
            ->when(isset($filters['employe_id']), fn($q) => $q->where('employe_id', $filters['employe_id']))
            ->when(isset($filters['date_from']), fn($q) => $q->whereDate('date', '>=', $filters['date_from']))
            ->when(isset($filters['date_to']), fn($q) => $q->whereDate('date', '<=', $filters['date_to']))
            ->latest('date')->paginate(20);
    }

    public function clockIn(Employee $employee): void
    {
        $today = Carbon::today();
        $now = now();
        $startTime = Carbon::createFromTimeString("09:00:00");
        
        $minutesLate = 0;
        if ($now->toTimeString() > "09:00:00") {
            $minutesLate = $now->diffInMinutes($startTime);
        }
        
        $attendance = Attendance::updateOrCreate(
            ['employe_id' => $employee->id, 'date' => $today],
            [
                'heure_arrivee' => $now->toTimeString(),
                'statut' => 'present',
                'minutes_retard' => $minutesLate,
            ]
        );

        if ($minutesLate > 0) {
            $this->checkLatenessThreshold($employee);
        }
    }

    public function checkLatenessThreshold(Employee $employee): void
    {
        $lateCount = Attendance::where('employe_id', $employee->id)
            ->whereMonth('date', Carbon::now()->month)
            ->where('minutes_retard', '>', 0)
            ->count();

        if ($lateCount >= 3) {
            // Notify Manager/Admin
            app(NotificationService::class)->notifyLatenessWarning($employee, $lateCount);
        }
    }

    public function markAbsences(): void
    {
        $today = Carbon::today();
        
        // Don't mark on weekends if needed, but let's keep it simple
        if ($today->isWeekend()) return;

        $employees = Employee::where('statut', 'actif')->get();

        foreach ($employees as $employee) {
            $attendance = Attendance::where('employe_id', $employee->id)
                ->whereDate('date', $today)
                ->first();

            if (!$attendance) {
                Attendance::create([
                    'employe_id' => $employee->id,
                    'date' => $today,
                    'statut' => 'absent',
                    'minutes_retard' => 0
                ]);
                
                // Also create an Absence record if there is an Absence model
                \App\Models\Absence::create([
                    'employe_id' => $employee->id,
                    'date_debut' => $today,
                    'date_fin' => $today,
                    'type_absence' => 'injustifiée',
                    'statut' => 'non_justifiée',
                    'motif' => 'Absence automatique : aucun pointage détecté.'
                ]);
            }
        }
    }

    public function clockOut(Employee $employee): void
    {
        $attendance = Attendance::where('employe_id', $employee->id)
            ->whereDate('date', Carbon::today())
            ->firstOrFail();

        $attendance->update(['heure_sortie' => now()->toTimeString()]);
    }

    public function getLateEmployeesToday()
    {
        $lateThreshold = "09:00:00"; 
        return Attendance::with('employee')
            ->whereDate('date', Carbon::today())
            ->where('minutes_retard', '>', 0)
            ->get();
    }
}
