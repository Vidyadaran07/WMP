@extends('layouts.admin')

@section('title', 'Project Details - WMP Creative Agency')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="mb-6 flex items-center justify-between">
        <a href="{{ route('admin.projects.index') }}" class="text-blue-600 hover:text-blue-700 flex items-center">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Projects
        </a>
        <div class="flex space-x-2">
            <a href="{{ route('admin.projects.edit', $project) }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                Edit Project
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-md">
            <p class="text-green-800">{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-md">
            <p class="text-red-800">{{ session('error') }}</p>
        </div>
    @endif

    <!-- Project Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">{{ $project->title }}</h1>
        <div class="mt-2 flex items-center space-x-4 text-sm text-gray-600">
            <span>Client: <strong>{{ $project->user->name }}</strong></span>
            <span>•</span>
            <span>{{ $project->start_date->format('M d, Y') }} - {{ $project->end_date ? $project->end_date->format('M d, Y') : 'Ongoing' }}</span>
        </div>
    </div>

    <!-- Tabs -->
    <div x-data="{ activeTab: 'overview' }" class="mb-6">
        <!-- Tab Navigation -->
        <div class="border-b border-gray-200">
            <nav class="-mb-px flex space-x-8">
                <button @click="activeTab = 'overview'" :class="activeTab === 'overview' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                    Overview
                </button>
                <button @click="activeTab = 'tasks'" :class="activeTab === 'tasks' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                    Tasks <span class="ml-2 px-2 py-0.5 text-xs bg-gray-100 rounded-full">{{ $project->tasks->count() }}</span>
                </button>
                <button @click="activeTab = 'files'" :class="activeTab === 'files' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                    Files <span class="ml-2 px-2 py-0.5 text-xs bg-gray-100 rounded-full">{{ $project->files->count() }}</span>
                </button>
                <button @click="activeTab = 'staff'" :class="activeTab === 'staff' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                    Team <span class="ml-2 px-2 py-0.5 text-xs bg-gray-100 rounded-full">{{ $project->assignments->count() }}</span>
                </button>
            </nav>
        </div>

        <!-- Tab Content -->
        <div class="mt-6">
            <!-- Overview Tab -->
            <div x-show="activeTab === 'overview'" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Project Information -->
                    <div class="md:col-span-2 bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Project Information</h3>
                        <dl class="space-y-4">
                            @if($project->description)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Description</dt>
                                <dd class="mt-1 text-sm text-gray-700 whitespace-pre-wrap">{{ $project->description }}</dd>
                            </div>
                            @endif
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Client</dt>
                                <dd class="mt-1">
                                    <div class="text-sm text-gray-900">{{ $project->user->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $project->user->email }}</div>
                                    @if($project->user->phone)
                                        <div class="text-sm text-gray-500">{{ $project->user->phone }}</div>
                                    @endif
                                </dd>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Start Date</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $project->start_date->format('F d, Y') }}</dd>
                                </div>
                                @if($project->end_date)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">End Date</dt>
                                    <dd class="mt-1 text-sm text-gray-900">
                                        {{ $project->end_date->format('F d, Y') }}
                                        @if($project->end_date->isPast() && $project->status !== 'completed')
                                            <span class="ml-2 text-red-600 font-semibold">(Overdue)</span>
                                        @endif
                                    </dd>
                                </div>
                                @endif
                            </div>
                            @if($project->budget)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Budget</dt>
                                <dd class="mt-1 text-lg font-semibold text-gray-900">₹{{ number_format($project->budget, 2) }}</dd>
                            </div>
                            @endif
                        </dl>
                    </div>

                    <!-- Status & Progress -->
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Status & Progress</h3>
                        <dl class="space-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500 mb-2">Status</dt>
                                <dd class="mt-1">
                                    @php
                                        $statusColors = [
                                            'planning' => 'bg-gray-100 text-gray-800',
                                            'in_progress' => 'bg-blue-100 text-blue-800',
                                            'on_hold' => 'bg-yellow-100 text-yellow-800',
                                            'completed' => 'bg-green-100 text-green-800',
                                            'cancelled' => 'bg-red-100 text-red-800',
                                        ];
                                    @endphp
                                    <span class="px-3 py-1 text-sm font-semibold rounded-full {{ $statusColors[$project->status] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                                    </span>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 mb-2">Progress</dt>
                                <dd class="mt-1">
                                    <div class="flex items-center mb-2">
                                        <div class="w-full bg-gray-200 rounded-full h-4 mr-3">
                                            <div class="bg-blue-600 h-4 rounded-full transition-all duration-300" style="width: {{ $project->progress }}%"></div>
                                        </div>
                                        <span class="text-sm font-semibold text-gray-900">{{ $project->progress }}%</span>
                                    </div>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Created On</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $project->created_at->format('F d, Y \a\t g:i A') }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>

            <!-- Tasks Tab -->
            <div x-show="activeTab === 'tasks'" class="space-y-6">
                <!-- Add Task Form -->
                <div class="bg-gray-50 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Add New Task</h3>
                    <form action="{{ route('admin.projects.tasks.store', $project) }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
                                <input type="text" name="title" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Assign To</label>
                                <select name="assigned_to" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Unassigned</option>
                                    @foreach($staff as $member)
                                        <option value="{{ $member->id }}">{{ $member->user->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                            <textarea name="description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Priority *</label>
                                <select name="priority" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="low">Low</option>
                                    <option value="medium" selected>Medium</option>
                                    <option value="high">High</option>
                                    <option value="urgent">Urgent</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Status *</label>
                                <select name="status" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="pending" selected>Pending</option>
                                    <option value="in_progress">In Progress</option>
                                    <option value="completed">Completed</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Due Date</label>
                                <input type="date" name="due_date" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                            Add Task
                        </button>
                    </form>
                </div>

                <!-- Tasks List -->
                <div class="bg-gray-50 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Tasks ({{ $project->tasks->count() }})</h3>
                    @if($project->tasks->isEmpty())
                        <p class="text-gray-500 text-center py-8">No tasks yet. Create your first task above.</p>
                    @else
                        <div class="space-y-3">
                            @foreach($project->tasks as $task)
                                <div class="bg-white rounded-lg p-4 border border-gray-200">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <div class="flex items-center space-x-3 mb-2">
                                                <h4 class="font-semibold text-gray-900">{{ $task->title }}</h4>
                                                @php
                                                    $priorityColors = [
                                                        'low' => 'bg-gray-100 text-gray-800',
                                                        'medium' => 'bg-blue-100 text-blue-800',
                                                        'high' => 'bg-orange-100 text-orange-800',
                                                        'urgent' => 'bg-red-100 text-red-800',
                                                    ];
                                                    $statusColors = [
                                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                                        'in_progress' => 'bg-blue-100 text-blue-800',
                                                        'completed' => 'bg-green-100 text-green-800',
                                                        'cancelled' => 'bg-gray-100 text-gray-800',
                                                    ];
                                                @endphp
                                                <span class="px-2 py-0.5 text-xs font-semibold rounded-full {{ $priorityColors[$task->priority] ?? 'bg-gray-100' }}">
                                                    {{ ucfirst($task->priority) }}
                                                </span>
                                                <span class="px-2 py-0.5 text-xs font-semibold rounded-full {{ $statusColors[$task->status] ?? 'bg-gray-100' }}">
                                                    {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                                </span>
                                            </div>
                                            @if($task->description)
                                                <p class="text-sm text-gray-600 mb-2">{{ $task->description }}</p>
                                            @endif
                                            <div class="flex items-center space-x-4 text-xs text-gray-500">
                                                @if($task->assignedStaff)
                                                    <span>Assigned to: <strong>{{ $task->assignedStaff->user->name }}</strong></span>
                                                @else
                                                    <span>Unassigned</span>
                                                @endif
                                                @if($task->due_date)
                                                    <span>Due: <strong>{{ $task->due_date->format('M d, Y') }}</strong></span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="flex items-center space-x-2 ml-4">
                                            <button onclick="editTask({{ $task->id }})" class="text-blue-600 hover:text-blue-900 text-sm">Edit</button>
                                            <form action="{{ route('admin.projects.tasks.destroy', [$project, $task]) }}" method="POST" class="inline" onsubmit="return confirm('Delete this task?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 text-sm">Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Files Tab -->
            <div x-show="activeTab === 'files'" class="space-y-6">
                <!-- Upload File Form -->
                <div class="bg-gray-50 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Upload File</h3>
                    <form action="{{ route('admin.projects.files.store', $project) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">File *</label>
                            <input type="file" name="file" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <p class="mt-1 text-xs text-gray-500">Max size: 10MB</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Name (Optional)</label>
                            <input type="text" name="name" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <p class="mt-1 text-xs text-gray-500">Leave blank to use original filename</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                            <textarea name="description" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
                        </div>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                            Upload File
                        </button>
                    </form>
                </div>

                <!-- Files List -->
                <div class="bg-gray-50 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Files ({{ $project->files->count() }})</h3>
                    @if($project->files->isEmpty())
                        <p class="text-gray-500 text-center py-8">No files uploaded yet.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Name</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Size</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Uploaded By</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Date</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-700 uppercase">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($project->files as $file)
                                        <tr>
                                            <td class="px-4 py-3">
                                                <div class="text-sm font-medium text-gray-900">{{ $file->name }}</div>
                                                @if($file->description)
                                                    <div class="text-xs text-gray-500">{{ $file->description }}</div>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-500">{{ $file->formatted_size }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-500">{{ $file->uploader->name ?? 'Unknown' }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-500">{{ $file->created_at->format('M d, Y') }}</td>
                                            <td class="px-4 py-3 text-right">
                                                <div class="flex items-center justify-end space-x-2">
                                                    <a href="{{ Storage::url($file->file_path) }}" target="_blank" class="text-blue-600 hover:text-blue-900 text-sm">Download</a>
                                                    <form action="{{ route('admin.projects.files.destroy', [$project, $file]) }}" method="POST" class="inline" onsubmit="return confirm('Delete this file?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-900 text-sm">Delete</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Staff Tab -->
            <div x-show="activeTab === 'staff'" class="space-y-6">
                <!-- Assign Staff Form -->
                <div class="bg-gray-50 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Assign Staff Member</h3>
                    <form action="{{ route('admin.projects.assign-staff', $project) }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Staff Member *</label>
                                <select name="staff_id" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Select staff member</option>
                                    @foreach($staff as $member)
                                        @if(!$project->assignments->pluck('staff_id')->contains($member->id))
                                            <option value="{{ $member->id }}">{{ $member->user->name }} - {{ $member->department ? $member->department->name : 'No Department' }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                                <input type="text" name="role" placeholder="e.g., Developer, Designer, Manager" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                            Assign Staff
                        </button>
                    </form>
                </div>

                <!-- Assigned Staff List -->
                <div class="bg-gray-50 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Assigned Team ({{ $project->assignments->count() }})</h3>
                    @if($project->assignments->isEmpty())
                        <p class="text-gray-500 text-center py-8">No staff assigned yet. Assign team members above.</p>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($project->assignments as $assignment)
                                <div class="bg-white rounded-lg p-4 border border-gray-200">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <h4 class="font-semibold text-gray-900">{{ $assignment->staff->user->name }}</h4>
                                            <p class="text-sm text-gray-500">{{ $assignment->staff->user->email }}</p>
                                            @if($assignment->staff->department)
                                                <p class="text-xs text-gray-400 mt-1">{{ $assignment->staff->department->name }}</p>
                                            @endif
                                            @if($assignment->role)
                                                <span class="inline-block mt-2 px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded">{{ $assignment->role }}</span>
                                            @endif
                                        </div>
                                        <form action="{{ route('admin.projects.remove-staff', [$project, $assignment]) }}" method="POST" onsubmit="return confirm('Remove this staff member from the project?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 text-sm">Remove</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script>
    function editTask(taskId) {
        // Task editing can be enhanced with a modal or inline editing
        alert('Task editing functionality - to be implemented with modal');
    }
</script>
@endpush
@endsection