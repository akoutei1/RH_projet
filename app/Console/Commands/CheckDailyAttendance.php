<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CheckDailyAttendance extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'attendance:check-absences';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Vérifier les pointages de la journée et marquer les employés absents s\'ils n\'ont pas pointé.';

    /**
     * Execute the console command.
     */
    public function handle(\App\Services\AttendanceService $attendanceService)
    {
        $this->info('Vérification des présences en cours...');
        $attendanceService->markAbsences();
        $this->info('Vérification terminée.');
    }
}
