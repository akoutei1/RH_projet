<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Log;

class NotificationController extends Controller
{
    public function __construct(protected NotificationService $notificationService)
    {
    }

    /**
     * Display a listing of notifications for the authenticated user.
     */
    public function index()
    {
        $notifications = $this->notificationService->getUserNotifications(auth()->user());
        return view('notifications.index', compact('notifications'));
    }

    /**
     * Mark a specific notification as read.
     */
    public function markAsRead(Notification $notification)
    {
        try {
            // Ensure security
            if ($notification->user_id !== auth()->id()) {
                abort(403);
            }
            
            $this->notificationService->markAsRead($notification);
            return back()->with('success', 'Notification marked as read.');
        } catch (\Exception $e) {
            Log::error('Error updating notification: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to update notification.']);
        }
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllAsRead()
    {
        try {
            $this->notificationService->markAllAsRead(auth()->user());
            return back()->with('success', 'All notifications marked as read.');
        } catch (\Exception $e) {
            Log::error('Error marking all notifications as read: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to update notifications.']);
        }
    }
}
