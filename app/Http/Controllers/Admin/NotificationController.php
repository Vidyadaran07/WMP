<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Dashboard\DashboardMetricsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Get dashboard notifications and alerts count
     */
    public function getNotifications(Request $request, DashboardMetricsService $metrics)
    {
        $user = Auth::user();
        
        // Get alerts from dashboard metrics
        $alerts = $metrics->getAlertsAndNotifications($user);
        
        // Count unread messages
        $unreadMessages = $metrics->countUnreadAdminMessages($user);
        
        // Count alerts
        $alertCount = count($alerts['alerts'] ?? []);
        
        // Total notification count (alerts + unread messages)
        $totalCount = $alertCount + $unreadMessages;
        
        // Format alerts for display
        $formattedAlerts = [];
        foreach (array_slice($alerts['alerts'] ?? [], 0, 10) as $alert) {
            $formattedAlerts[] = [
                'id' => $alert['id'] ?? uniqid(),
                'title' => $alert['title'] ?? 'Alert',
                'message' => $alert['message'] ?? '',
                'priority' => $alert['priority'] ?? 'info',
                'link' => $alert['link'] ?? null,
                'created_at' => isset($alert['created_at']) ? (is_string($alert['created_at']) ? $alert['created_at'] : $alert['created_at']->toISOString()) : now()->toISOString(),
            ];
        }
        
        return response()->json([
            'success' => true,
            'data' => [
                'count' => $totalCount,
                'alerts_count' => $alertCount,
                'messages_count' => $unreadMessages,
                'alerts' => $formattedAlerts,
            ],
        ]);
    }
    
    /**
     * Get unread count only (lightweight)
     */
    public function getUnreadCount(DashboardMetricsService $metrics)
    {
        $user = Auth::user();
        
        $alerts = $metrics->getAlertsAndNotifications($user);
        $unreadMessages = $metrics->countUnreadAdminMessages($user);
        $alertCount = count($alerts['alerts'] ?? []);
        
        return response()->json([
            'success' => true,
            'count' => $alertCount + $unreadMessages,
        ]);
    }
    
    /**
     * Get dashboard metrics for auto-refresh
     */
    public function getDashboardMetrics(Request $request, DashboardMetricsService $metrics)
    {
        $range = $request->input('range');
        $start = $request->input('start_date') ? \Carbon\CarbonImmutable::parse($request->input('start_date')) : null;
        $end = $request->input('end_date') ? \Carbon\CarbonImmutable::parse($request->input('end_date')) : null;
        
        // Parse range if provided
        if ($range && !$start && !$end) {
            switch ($range) {
                case 'today':
                    $start = now()->startOfDay()->toImmutable();
                    $end = now()->endOfDay()->toImmutable();
                    break;
                case '7d':
                    $start = now()->subDays(7)->startOfDay()->toImmutable();
                    $end = now()->endOfDay()->toImmutable();
                    break;
                case '30d':
                    $start = now()->subDays(30)->startOfDay()->toImmutable();
                    $end = now()->endOfDay()->toImmutable();
                    break;
                case '90d':
                    $start = now()->subDays(90)->startOfDay()->toImmutable();
                    $end = now()->endOfDay()->toImmutable();
                    break;
            }
        }
        
        $stats = $metrics->getStats($start, $end, Auth::user());
        $alerts = $metrics->getAlertsAndNotifications(Auth::user());
        $upcomingDeadlines = $metrics->getUpcomingDeadlines(Auth::user());
        
        return response()->json([
            'success' => true,
            'data' => [
                'stats' => $stats,
                'alerts_count' => count($alerts['alerts'] ?? []),
                'deadlines_count' => count($upcomingDeadlines ?? []),
            ],
        ]);
    }
}

