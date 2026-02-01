<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Get dashboard statistics
     */
    public function index()
    {
        $user = Auth::user();

        $stats = [
            'total_projects' => $user->projects()->count(),
            'active_projects' => $user->projects()->whereIn('status', ['planning', 'in_progress'])->count(),
            'pending_bills' => $user->bills()->where('status', 'pending')->count(),
            'unpaid_amount' => $user->bills()->where('status', 'pending')->sum('total'),
            'open_tickets' => $user->supportTickets()->whereIn('status', ['open', 'in_progress'])->count(),
            'unread_messages' => $user->unreadMessagesCount(),
            'unread_notifications' => $user->unreadNotificationsCount(),
        ];

        // Recent items
        $recentProjects = $user->projects()
            ->whereIn('status', ['planning', 'in_progress'])
            ->latest()
            ->take(5)
            ->get();

        $recentQuotations = $user->quotations()
            ->latest()
            ->take(5)
            ->get();

        $recentBills = $user->bills()
            ->latest()
            ->take(5)
            ->get();

        $recentNotifications = $user->notifications()
            ->latest()
            ->take(10)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'stats' => $stats,
                'recent_projects' => $recentProjects,
                'recent_quotations' => $recentQuotations,
                'recent_bills' => $recentBills,
                'recent_notifications' => $recentNotifications,
            ],
        ]);
    }
}

