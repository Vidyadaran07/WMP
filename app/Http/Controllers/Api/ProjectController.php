<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    /**
     * Get user's projects
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Project::where('user_id', $user->id)
            ->with(['tasks', 'files', 'staff.user']);

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $projects = $query->latest()->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $projects,
        ]);
    }

    /**
     * Get project details
     */
    public function show(Project $project)
    {
        // Ensure user owns this project
        if ($project->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $project->load(['tasks', 'files', 'staff.user', 'assignments.staff.user']);

        return response()->json([
            'success' => true,
            'data' => [
                'project' => $project,
            ],
        ]);
    }
}

