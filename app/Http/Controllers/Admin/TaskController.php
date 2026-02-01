<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class TaskController extends Controller
{
    /**
     * Display a listing of tasks.
     */
    public function index(Request $request)
    {
        // This is placeholder data until tasks are stored in the database.
        $filters = [
            'status' => $request->input('status', 'all'),
            'priority' => $request->input('priority', 'all'),
            'assignee' => $request->input('assignee', 'all'),
        ];

        $tasks = collect([
            [
                'id' => 101,
                'title' => 'Prepare project kickoff deck',
                'project' => 'WMP Website Revamp',
                'assignee' => 'Anita Sharma',
                'status' => 'in_progress',
                'status_label' => 'In Progress',
                'priority' => 'high',
                'priority_label' => 'High',
                'due_date' => now()->addDays(3),
                'updated_at' => now()->subHours(5),
                'progress' => 45,
                'tags' => ['Presentation', 'Client'],
            ],
            [
                'id' => 102,
                'title' => 'Finalize SEO audit report',
                'project' => 'Krish Industries',
                'assignee' => 'Rahul Verma',
                'status' => 'review',
                'status_label' => 'In Review',
                'priority' => 'medium',
                'priority_label' => 'Medium',
                'due_date' => now()->addWeek(),
                'updated_at' => now()->subDay(),
                'progress' => 80,
                'tags' => ['SEO', 'Analytics'],
            ],
            [
                'id' => 103,
                'title' => 'Send onboarding emails to new leads',
                'project' => 'Lead Nurture',
                'assignee' => 'Priya Nair',
                'status' => 'pending',
                'status_label' => 'Pending',
                'priority' => 'low',
                'priority_label' => 'Low',
                'due_date' => now()->addDays(2),
                'updated_at' => now()->subHours(12),
                'progress' => 10,
                'tags' => ['Automation'],
            ],
            [
                'id' => 104,
                'title' => 'QA review of new landing page',
                'project' => 'Summer Campaign',
                'assignee' => 'Farhan Ali',
                'status' => 'completed',
                'status_label' => 'Completed',
                'priority' => 'high',
                'priority_label' => 'High',
                'due_date' => now()->subDay(),
                'updated_at' => now()->subHours(2),
                'progress' => 100,
                'tags' => ['QA', 'Marketing'],
            ],
        ]);

        $summary = [
            'total' => $tasks->count(),
            'completed' => $tasks->where('status', 'completed')->count(),
            'open' => $tasks->reject(fn ($task) => $task['status'] === 'completed')->count(),
            'high_priority' => $tasks->where('priority', 'high')->count(),
            'overdue' => $tasks->filter(fn ($task) => $task['due_date']->isPast() && $task['status'] !== 'completed')->count(),
        ];

        $summary['completion_pct'] = $summary['total'] > 0
            ? round(($summary['completed'] / $summary['total']) * 100)
            : 0;

        $statusCounts = $tasks->groupBy('status')->map->count();
        $priorityCounts = $tasks->groupBy('priority')->map->count();

        $upcomingTasks = $tasks->sortBy('due_date')->take(4);

        $teamLoad = $tasks->groupBy('assignee')
            ->map(function ($items, $assignee) {
                $initials = collect(explode(' ', $assignee))
                    ->map(fn ($part) => mb_substr($part, 0, 1))
                    ->join('');

                return [
                    'assignee' => $assignee,
                    'initials' => strtoupper($initials),
                    'count' => $items->count(),
                    'high_priority' => $items->where('priority', 'high')->count(),
                ];
            })
            ->sortByDesc('count')
            ->values();

        return view('admin.tasks.index', [
            'tasks' => $tasks,
            'filters' => $filters,
            'summary' => $summary,
            'statusCounts' => $statusCounts,
            'priorityCounts' => $priorityCounts,
            'upcomingTasks' => $upcomingTasks,
            'teamLoad' => $teamLoad,
        ]);
    }
}


