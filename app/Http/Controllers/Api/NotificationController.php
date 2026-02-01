<?php

namespace App\Http\Controllers\Api;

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
     * Get user's notifications
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = $user->notifications()->latest();

        // Filter by type
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        // Filter by read status
        if ($request->has('read')) {
            $query->where('is_read', $request->read === 'true');
        }

        $notifications = $query->paginate(20);

        return response()->json([
            'success' => true,
            'data' => [
                'notifications' => $notifications,
                'unread_count' => $user->unreadNotificationsCount(),
            ],
        ]);
    }

    /**
     * Get unread count
     */
    public function unreadCount()
    {
        return response()->json([
            'success' => true,
            'data' => [
                'count' => Auth::user()->unreadNotificationsCount(),
            ],
        ]);
    }

    /**
     * Mark notification as read
     */
    public function markAsRead($id)
    {
        $success = $this->notificationService->markAsRead($id, Auth::id());

        return response()->json([
            'success' => $success,
            'message' => $success ? 'Notification marked as read' : 'Notification not found',
            'data' => [
                'unread_count' => Auth::user()->unreadNotificationsCount(),
            ],
        ], $success ? 200 : 404);
    }

    /**
     * Mark all as read
     */
    public function markAllAsRead()
    {
        $count = $this->notificationService->markAllAsRead(Auth::user());

        return response()->json([
            'success' => true,
            'message' => "Marked {$count} notifications as read",
            'data' => [
                'count' => $count,
                'unread_count' => 0,
            ],
        ]);
    }

    /**
     * Delete notification
     */
    public function destroy($id)
    {
        $success = $this->notificationService->delete($id, Auth::id());

        return response()->json([
            'success' => $success,
            'message' => $success ? 'Notification deleted' : 'Notification not found',
            'data' => [
                'unread_count' => Auth::user()->unreadNotificationsCount(),
            ],
        ], $success ? 200 : 404);
    }
}

