<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Models\User;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class StaffController extends Controller
{
    /**
     * Display a listing of the staff.
     */
    public function index(Request $request)
    {
        $query = Staff::with(['user', 'department'])->latest();

        // Filter by department
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        // Search by name, email, employee_id, or designation
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            })->orWhere('employee_id', 'like', "%{$search}%")
              ->orWhere('designation', 'like', "%{$search}%");
        }

        $staff = $query->paginate(15);
        $departments = Department::active()->orderBy('name')->get();

        return view('admin.staff.index', compact('staff', 'departments'));
    }

    /**
     * Show the form for creating a new staff member.
     */
    public function create()
    {
        $departments = Department::active()->orderBy('name')->get();
        return view('admin.staff.create', compact('departments'));
    }

    /**
     * Store a newly created staff member in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email|max:255',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'department_id' => 'nullable|exists:departments,id',
            'employee_id' => 'nullable|string|unique:staff,employee_id|max:50',
            'designation' => 'nullable|string|max:255',
            'joining_date' => 'nullable|date',
            'is_active' => 'boolean',
        ]);

        // Create user first
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'] ?? null,
            'role' => 'staff',
            'status' => $validated['is_active'] ?? true ? 'active' : 'inactive',
        ]);

        // Generate employee ID if not provided
        $employeeId = $validated['employee_id'] ?? 'EMP-' . strtoupper(Str::random(8));

        // Create staff record
        $staff = Staff::create([
            'user_id' => $user->id,
            'department_id' => $validated['department_id'] ?? null,
            'employee_id' => $employeeId,
            'designation' => $validated['designation'] ?? null,
            'joining_date' => $validated['joining_date'] ?? null,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return redirect()->route('admin.staff.show', $staff)
            ->with('success', 'Staff member created successfully.');
    }

    /**
     * Display the specified staff member.
     */
    public function show(Staff $staff)
    {
        $staff->load(['user', 'department']);
        return view('admin.staff.show', compact('staff'));
    }

    /**
     * Show the form for editing the specified staff member.
     */
    public function edit(Staff $staff)
    {
        $staff->load(['user', 'department']);
        $departments = Department::active()->orderBy('name')->get();
        return view('admin.staff.edit', compact('staff', 'departments'));
    }

    /**
     * Update the specified staff member in storage.
     */
    public function update(Request $request, Staff $staff)
    {
        $staff->load('user');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $staff->user_id . '|max:255',
            'password' => 'nullable|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'department_id' => 'nullable|exists:departments,id',
            'employee_id' => 'nullable|string|unique:staff,employee_id,' . $staff->id . '|max:50',
            'designation' => 'nullable|string|max:255',
            'joining_date' => 'nullable|date',
            'is_active' => 'boolean',
        ]);

        // Update user
        $userData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'status' => ($validated['is_active'] ?? $staff->is_active) ? 'active' : 'inactive',
        ];

        if (!empty($validated['password'])) {
            $userData['password'] = Hash::make($validated['password']);
        }

        $staff->user->update($userData);

        // Update staff
        $staff->update([
            'department_id' => $validated['department_id'] ?? null,
            'employee_id' => $validated['employee_id'] ?? $staff->employee_id,
            'designation' => $validated['designation'] ?? null,
            'joining_date' => $validated['joining_date'] ?? null,
            'is_active' => $validated['is_active'] ?? $staff->is_active,
        ]);

        return redirect()->route('admin.staff.show', $staff)
            ->with('success', 'Staff member updated successfully.');
    }

    /**
     * Toggle staff active status.
     */
    public function toggleStatus(Staff $staff)
    {
        $staff->update(['is_active' => !$staff->is_active]);
        
        // Also update user status
        $staff->user->update([
            'status' => $staff->is_active ? 'active' : 'inactive'
        ]);

        return back()->with('success', 'Staff member status updated successfully.');
    }

    /**
     * Remove the specified staff member from storage.
     */
    public function destroy(Staff $staff)
    {
        // Delete user (which will cascade delete staff due to foreign key)
        $staff->user->delete();

        return redirect()->route('admin.staff.index')
            ->with('success', 'Staff member deleted successfully.');
    }
}