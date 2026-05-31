<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;

class AttendanceTableSeeder extends Seeder
{
    public function run(): void
    {
        $employee = Employee::where('matricule', 'EMP-002')->first();
        
        if ($employee) {
            $date = Carbon::now()->subDays(2);
            Attendance::firstOrCreate([
                'employe_id' => $employee->id, 
                'date' => $date->toDateString()
            ], [
                'heure_arrivee' => current(explode(' ', $date->setTime(9, 0, 0)->toTimeString())),
                'heure_sortie' => current(explode(' ', $date->setTime(17, 30, 0)->toTimeString())),
                'statut' => 'present',
                'minutes_retard' => 0
            ]);

            $dateYesterday = Carbon::now()->subDays(1);
            Attendance::firstOrCreate([
                'employe_id' => $employee->id, 
                'date' => $dateYesterday->toDateString()
            ], [
                'heure_arrivee' => current(explode(' ', $dateYesterday->setTime(9, 15, 0)->toTimeString())),
                'heure_sortie' => null,
                'statut' => 'present',
                'minutes_retard' => 15
            ]);
        }
    }
}
