<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Get all notifications for the authenticated user
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = $user->notifications()->latest();

        // Filter by type
        if ($request->has('type') && $request->type !== '') {
            $query->where('type', $request->type);
        }

        // Filter by read status
        if ($request->has('read') && $request->read !== '') {
            $query->where('is_read', $request->read === 'true');
        }

        $notifications = $query->paginate(20);

        if ($request->ajax()) {
            return response()->json([
                'notifications' => $notifications->items(),
                'unread_count' => $user->unreadNotificationsCount(),
            ]);
        }

        return view('user.notifications.index', compact('notifications'));
    }

    /**
     * Get unread notifications count
     */
    public function unreadCount()
    {
        return response()->json([
            'count' => Auth::user()->unreadNotificationsCount(),
        ]);
    }

    /**
     * Mark notification as read
     */
    public function markAsRead(Request $request, $id)
    {
        $success = $this->notificationService->markAsRead($id, Auth::id());

        if ($request->ajax()) {
            return response()->json([
                'success' => $success,
                'unread_count' => Auth::user()->unreadNotificationsCount(),
            ]);
        }

        return back()->with($success ? 'success' : 'error', $success ? 'Notification marked as read.' : 'Notification not found.');
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead(Request $request)
    {
        $count = $this->notificationService->markAllAsRead(Auth::user());

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'count' => $count,
                'unread_count' => 0,
            ]);
        }

        return back()->with('success', "Marked {$count} notifications as read.");
    }

    /**
     * Delete notification
     */
    public function destroy(Request $request, $id)
    {
        $success = $this->notificationService->delete($id, Auth::id());

        if ($request->ajax()) {
            return response()->json([
                'success' => $success,
                'unread_count' => Auth::user()->unreadNotificationsCount(),
            ]);
        }

        return back()->with($success ? 'success' : 'error', $success ? 'Notification deleted.' : 'Notification not found.');
    }
}

