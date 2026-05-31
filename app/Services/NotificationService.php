<?php
namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use App\Models\Conge;

class NotificationService
{
    public function getUserNotifications(User $user)
    {
        return $user->notifications()->latest()->paginate(10);
    }

    public function markAsRead(Notification $notification): void
    {
        $notification->update(['is_read' => true]);
    }

    public function markAllAsRead(User $user): void
    {
        $user->notifications()->update(['is_read' => true]);
    }

    public function notifyManagersOfNewLeave(Conge $conge): void
    {
        // Simple internal Notification Logic
        $managers = User::whereHas('role', fn($q) => $q->where('name', 'manager'))->get();
        foreach ($managers as $manager) {
            Notification::create([
                'user_id' => $manager->id,
                'type' => 'leave_request',
                'title' => 'Nouvelle Demande de Congé',
                'message' => "{$conge->employee->prenom} {$conge->employee->nom} a demandé un congé.",
                'data' => json_encode(['link' => route('conges.show', $conge)])
            ]);
        }
    }

    public function notifyEmployeeOfLeaveStatus(Conge $conge): void
    {
        $statusLabel = $conge->statut === 'approved' ? 'Accepté' : 'Refusé';

        Notification::create([
            'user_id' => $conge->employee->user_id,
            'type' => 'leave_status',
            'title' => 'Statut de votre Congé',
            'message' => "Votre demande de congé a été {$statusLabel}.",
            'data' => json_encode(['link' => route('conges.show', $conge)])
        ]);
    }

    public function notifyLatenessWarning(\App\Models\Employee $employee, int $count): void
    {
        // Notify the employee
        Notification::create([
            'user_id' => $employee->user_id,
            'type' => 'attendance_warning',
            'title' => 'Avertissement de Retard',
            'message' => "Vous avez dépassé {$count} retards ce mois-ci. Merci de respecter les horaires.",
            'data' => json_encode(['link' => route('attendance.index')])
        ]);

        // Notify the manager
        if ($employee->departement && $employee->departement->manager_id) {
            $manager = \App\Models\Employee::find($employee->departement->manager_id);
            if ($manager && $manager->user_id) {
                Notification::create([
                    'user_id' => $manager->user_id,
                    'type' => 'attendance_alert',
                    'title' => 'Alerte Retard: ' . $employee->prenom . ' ' . $employee->nom,
                    'message' => "L'employé {$employee->prenom} {$employee->nom} a atteint {$count} retards ce mois-ci.",
                    'data' => json_encode(['link' => route('attendance.index')])
                ]);
            }
        }
    }
}
