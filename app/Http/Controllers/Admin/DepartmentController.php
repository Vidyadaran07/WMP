<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class DepartmentController extends Controller
{
    /**
     * Display a listing of departments.
     */
    public function index(Request $request)
    {
        $filters = [
            'status' => $request->input('status', 'active'),
            'sort' => $request->input('sort', 'name'),
        ];

        $departments = collect([
            [
                'id' => 1,
                'name' => 'Creative Design',
                'lead' => 'Anita Sharma',
                'headcount' => 12,
                'active_projects' => 5,
                'in_progress' => 3,
                'status' => 'active',
                'status_label' => 'Active',
                'description' => 'Handles UI/UX, branding, and marketing collateral for campaigns.',
                'updated_at' => now()->subHours(4),
            ],
            [
                'id' => 2,
                'name' => 'Development',
                'lead' => 'Rahul Verma',
                'headcount' => 15,
                'active_projects' => 6,
                'in_progress' => 4,
                'status' => 'active',
                'status_label' => 'Active',
                'description' => 'Responsible for web applications, integrations, and automation workflows.',
                'updated_at' => now()->subDay(),
            ],
            [
                'id' => 3,
                'name' => 'Marketing & Growth',
                'lead' => 'Priya Nair',
                'headcount' => 9,
                'active_projects' => 4,
                'in_progress' => 2,
                'status' => 'active',
                'status_label' => 'Active',
                'description' => 'Oversees campaigns, funnels, and analytical reporting for clients.',
                'updated_at' => now()->subHours(8),
            ],
            [
                'id' => 4,
                'name' => 'Customer Success',
                'lead' => 'Farhan Ali',
                'headcount' => 6,
                'active_projects' => 2,
                'in_progress' => 1,
                'status' => 'on_hold',
                'status_label' => 'On Hold',
                'description' => 'Manages support tickets and customer onboarding programs.',
                'updated_at' => now()->subDays(2),
            ],
        ]);

        $summary = [
            'total' => $departments->count(),
            'active' => $departments->where('status', 'active')->count(),
            'on_hold' => $departments->where('status', 'on_hold')->count(),
            'headcount' => $departments->sum('headcount'),
            'projects' => $departments->sum('active_projects'),
        ];

        $updatingSoon = $departments->sortBy('updated_at')->take(3);

        return view('admin.departments.index', [
            'departments' => $departments,
            'filters' => $filters,
            'summary' => $summary,
            'updatingSoon' => $updatingSoon,
        ]);
    }

    /**
     * Show the form for creating a new department draft.
     */
    public function create()
    {
        return view('admin.departments.create');
    }

    /**
     * Store a newly created department draft (placeholder implementation).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'lead' => ['required', 'string', 'max:120'],
            'headcount' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', 'in:active,on_hold'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        // Placeholder: hook into Department model when available.

        return redirect()
            ->route('admin.departments.index')
            ->with('status', 'Department draft "' . $validated['name'] . '" captured. Connect to the database to persist it.');
    }
}


