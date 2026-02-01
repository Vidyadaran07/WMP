<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    /**
     * Display a listing of the user's projects.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $query = $user->projects()->with(['tasks', 'files', 'staff'])->latest();

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        // Search by title
        if ($request->has('search') && $request->search !== '') {
            $query->where('title', 'like', "%{$request->search}%");
        }

        $projects = $query->paginate(12)->withQueryString();

        // Count projects by status
        $statusCounts = [
            'all' => $user->projects()->count(),
            'planning' => $user->projects()->where('status', 'planning')->count(),
            'in_progress' => $user->projects()->where('status', 'in_progress')->count(),
            'on_hold' => $user->projects()->where('status', 'on_hold')->count(),
            'completed' => $user->projects()->where('status', 'completed')->count(),
            'cancelled' => $user->projects()->where('status', 'cancelled')->count(),
        ];

        return view('user.projects.index', compact('projects', 'statusCounts'));
    }

    /**
     * Display the specified project.
     */
    public function show(Project $project)
    {
        // Ensure user can only view their own projects
        if ($project->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this project.');
        }

        // Load relationships
        $project->load([
            'tasks' => function($query) {
                $query->orderBy('order')->orderBy('created_at');
            },
            'files',
            'staff.user',
            'assignments.staff.user'
        ]);

        return view('user.projects.show', compact('project'));
    }
}

