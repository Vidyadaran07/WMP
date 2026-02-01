<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use App\Models\ProjectTask;
use App\Models\ProjectFile;
use App\Models\ProjectAssignment;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    /**
     * Display a listing of projects.
     */
    public function index(Request $request)
    {
        $query = Project::with('user')->latest();

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        // Search by title or client name
        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $projects = $query->paginate(15)->withQueryString();

        return view('admin.projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new project.
     */
    public function create()
    {
        $clients = User::where('role', 'user')->where('status', 'active')->orderBy('name')->get();
        return view('admin.projects.create', compact('clients'));
    }

    /**
     * Store a newly created project.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'budget' => 'nullable|numeric|min:0',
            'status' => 'required|in:planning,in_progress,on_hold,completed,cancelled',
            'progress' => 'nullable|integer|min:0|max:100',
        ]);

        $project = Project::create($validated);

        return redirect()->route('admin.projects.show', $project)
            ->with('success', 'Project created successfully.');
    }

    /**
     * Display the specified project.
     */
    public function show(Project $project)
    {
        $project->load([
            'user',
            'tasks.assignedStaff.user',
            'files.uploader',
            'staff.user',
            'assignments.staff.user'
        ]);
        
        $staff = Staff::with('user')->active()->get();
        
        return view('admin.projects.show', compact('project', 'staff'));
    }

    /**
     * Show the form for editing the specified project.
     */
    public function edit(Project $project)
    {
        $clients = User::where('role', 'user')->where('status', 'active')->orderBy('name')->get();
        return view('admin.projects.edit', compact('project', 'clients'));
    }

    /**
     * Update the specified project.
     */
    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'budget' => 'nullable|numeric|min:0',
            'status' => 'required|in:planning,in_progress,on_hold,completed,cancelled',
            'progress' => 'nullable|integer|min:0|max:100',
        ]);

        $project->update($validated);

        return redirect()->route('admin.projects.show', $project)
            ->with('success', 'Project updated successfully.');
    }

    /**
     * Remove the specified project.
     */
    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('admin.projects.index')
            ->with('success', 'Project deleted successfully.');
    }

    /**
     * Store a task for the project.
     */
    public function storeTask(Request $request, Project $project)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'nullable|exists:staff,id',
            'status' => 'required|in:pending,in_progress,completed,cancelled',
            'priority' => 'required|in:low,medium,high,urgent',
            'due_date' => 'nullable|date',
        ]);

        $validated['project_id'] = $project->id;
        $task = ProjectTask::create($validated);

        return back()->with('success', 'Task created successfully.');
    }

    /**
     * Update a task.
     */
    public function updateTask(Request $request, Project $project, ProjectTask $task)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'nullable|exists:staff,id',
            'status' => 'required|in:pending,in_progress,completed,cancelled',
            'priority' => 'required|in:low,medium,high,urgent',
            'due_date' => 'nullable|date',
        ]);

        $task->update($validated);

        return back()->with('success', 'Task updated successfully.');
    }

    /**
     * Delete a task.
     */
    public function destroyTask(Project $project, ProjectTask $task)
    {
        $task->delete();

        return back()->with('success', 'Task deleted successfully.');
    }

    /**
     * Store a file for the project.
     */
    public function storeFile(Request $request, Project $project)
    {
        $validated = $request->validate([
            'file' => 'required|file|max:10240', // 10MB max
            'name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $file = $request->file('file');
        $path = $file->store('projects/' . $project->id, 'public');

        $validated['project_id'] = $project->id;
        $validated['uploaded_by'] = Auth::id();
        $validated['file_path'] = $path;
        $validated['file_type'] = $file->getMimeType();
        $validated['file_size'] = $file->getSize();
        $validated['name'] = $validated['name'] ?? $file->getClientOriginalName();

        ProjectFile::create($validated);

        return back()->with('success', 'File uploaded successfully.');
    }

    /**
     * Delete a file.
     */
    public function destroyFile(Project $project, ProjectFile $file)
    {
        if (Storage::disk('public')->exists($file->file_path)) {
            Storage::disk('public')->delete($file->file_path);
        }
        $file->delete();

        return back()->with('success', 'File deleted successfully.');
    }

    /**
     * Assign staff to project.
     */
    public function assignStaff(Request $request, Project $project)
    {
        $validated = $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'role' => 'nullable|string|max:255',
        ]);

        // Check if already assigned
        $exists = ProjectAssignment::where('project_id', $project->id)
            ->where('staff_id', $validated['staff_id'])
            ->exists();

        if ($exists) {
            return back()->with('error', 'Staff member is already assigned to this project.');
        }

        ProjectAssignment::create([
            'project_id' => $project->id,
            'staff_id' => $validated['staff_id'],
            'role' => $validated['role'] ?? null,
        ]);

        return back()->with('success', 'Staff member assigned successfully.');
    }

    /**
     * Remove staff assignment.
     */
    public function removeStaff(Project $project, ProjectAssignment $assignment)
    {
        $assignment->delete();

        return back()->with('success', 'Staff assignment removed successfully.');
    }
}
