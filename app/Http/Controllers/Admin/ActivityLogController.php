<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function __construct(
        private ActivityLogService $activityLogService
    ) {}

    /**
     * Display activity timeline
     */
    public function index(Request $request)
    {
        $query = ActivityLog::with('user')->latest();

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Search description
        if ($request->filled('search')) {
            $query->where('description', 'like', '%' . $request->search . '%');
        }

        $activities = $query->paginate(50);

        // Get activity types for filter
        $activityTypes = ActivityLog::distinct()->pluck('type')->sort();

        return view('admin.activity-logs.index', compact('activities', 'activityTypes'));
    }

    /**
     * Show activity details
     */
    public function show(ActivityLog $activityLog)
    {
        $activityLog->load(['user', 'subject']);
        
        return view('admin.activity-logs.show', compact('activityLog'));
    }

    /**
     * Get recent activities for API/widget
     */
    public function recent(Request $request)
    {
        $limit = $request->input('limit', 20);
        $types = $request->input('types') ? explode(',', $request->input('types')) : null;
        $userId = $request->input('user_id');

        $activities = $this->activityLogService->getRecentActivities($limit, $types, $userId);

        return response()->json([
            'success' => true,
            'data' => $activities->map(function ($activity) {
                return [
                    'id' => $activity->id,
                    'type' => $activity->type,
                    'description' => $activity->description,
                    'icon' => $activity->icon,
                    'color_class' => $activity->color_class,
                    'user' => $activity->user ? [
                        'id' => $activity->user->id,
                        'name' => $activity->user->name,
                    ] : null,
                    'created_at' => $activity->created_at->toISOString(),
                    'time_ago' => $activity->created_at->diffForHumans(),
                ];
            }),
        ]);
    }
}

