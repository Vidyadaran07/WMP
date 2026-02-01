<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UserPreference;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardPreferenceController extends Controller
{
    /**
     * Get user's dashboard preferences
     */
    public function index()
    {
        $userId = Auth::id();
        $preferences = UserPreference::getValue($userId, 'dashboard_widgets', [
            'kpi_cards' => [
                'total_leads' => true,
                'active_projects' => true,
                'open_tickets' => true,
                'revenue_month' => true,
                'pending_quotations' => true,
                'active_staff' => true,
                'total_revenue_all_time' => true,
                'average_project_value' => true,
                'lead_conversion_rate' => true,
                'active_clients' => true,
                'overdue_bills_count' => true,
                'overdue_bills_amount' => true,
                'unread_messages' => true,
                'avg_response_time' => true,
                'monthly_growth' => true,
            ],
            'charts' => [
                'leads_over_time' => true,
                'revenue_monthly' => true,
                'quotations_by_status' => true,
                'revenue_trend' => true,
                'lead_source_breakdown' => true,
                'project_status_distribution' => true,
                'bill_payment_status' => true,
                'conversion_funnel' => true,
                'top_clients_by_revenue' => true,
                'staff_performance' => true,
            ],
            'widgets' => [
                'upcoming_deadlines' => true,
                'top_performers' => true,
                'alerts_and_notifications' => true,
                'quick_stats' => true,
                'recent_activities' => true,
            ],
        ]);

        return response()->json([
            'success' => true,
            'data' => $preferences,
        ]);
    }

    /**
     * Save user's dashboard preferences
     */
    public function store(Request $request)
    {
        $request->validate([
            'widgets' => 'sometimes|array',
            'widgets.kpi_cards' => 'sometimes|array',
            'widgets.charts' => 'sometimes|array',
            'widgets.widgets' => 'sometimes|array',
        ]);

        $userId = Auth::id();
        $preferences = $request->input('widgets', []);

        // Merge with existing preferences to preserve defaults
        $existing = UserPreference::getValue($userId, 'dashboard_widgets', []);
        $merged = array_merge_recursive($existing, $preferences);

        UserPreference::setValue($userId, 'dashboard_widgets', $merged);

        return response()->json([
            'success' => true,
            'message' => 'Dashboard preferences saved successfully',
            'data' => $merged,
        ]);
    }

    /**
     * Toggle a specific widget visibility
     */
    public function toggleWidget(Request $request, string $category, string $widget)
    {
        $userId = Auth::id();
        $preferences = UserPreference::getValue($userId, 'dashboard_widgets', []);

        // Initialize structure if not exists
        if (!isset($preferences[$category])) {
            $preferences[$category] = [];
        }
        if (!isset($preferences[$category][$widget])) {
            $preferences[$category][$widget] = true;
        }

        // Toggle the widget
        $preferences[$category][$widget] = !$preferences[$category][$widget];

        UserPreference::setValue($userId, 'dashboard_widgets', $preferences);

        return response()->json([
            'success' => true,
            'message' => 'Widget visibility toggled',
            'data' => [
                'category' => $category,
                'widget' => $widget,
                'visible' => $preferences[$category][$widget],
            ],
        ]);
    }

    /**
     * Reset to default preferences
     */
    public function reset()
    {
        $userId = Auth::id();
        UserPreference::where('user_id', $userId)
            ->where('key', 'dashboard_widgets')
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Dashboard preferences reset to defaults',
        ]);
    }
}

