@extends('layouts.user')

@section('title', $project->title . ' - WMP Creative Agency')

@section('content')
<div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold">{{ $project->title }}</h1>
                <p class="text-blue-100 mt-2">Project Details & Progress</p>
            </div>
            <a href="{{ route('user.projects.index') }}" 
               class="px-4 py-2 bg-white bg-opacity-20 hover:bg-opacity-30 rounded-lg transition">
                ← Back to Projects
            </a>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Project Status Card -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <span class="inline-block px-4 py-2 text-sm font-semibold rounded-full 
                    @if($project->status == 'completed') bg-green-100 text-green-800
                    @elseif($project->status == 'in_progress') bg-blue-100 text-blue-800
                    @elseif($project->status == 'planning') bg-yellow-100 text-yellow-800
                    @elseif($project->status == 'on_hold') bg-orange-100 text-orange-800
                    @else bg-gray-100 text-gray-800
                    @endif">
                    {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                </span>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Progress</label>
                <div class="flex items-center">
                    <div class="flex-1 bg-gray-200 rounded-full h-2 mr-3">
                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $project->progress ?? 0 }}%"></div>
                    </div>
                    <span class="text-sm font-semibold text-gray-900">{{ $project->progress ?? 0 }}%</span>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Budget</label>
                <p class="text-lg font-semibold text-gray-900">
                    @if($project->budget)
                        ₹{{ number_format($project->budget, 2) }}
                    @else
                        Not set
                    @endif
                </p>
            </div>
        </div>
    </div>

    <!-- Project Information -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Description -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Project Description</h2>
                <p class="text-gray-600 whitespace-pre-wrap">{{ $project->description ?? 'No description provided.' }}</p>
            </div>

            <!-- Tasks -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Tasks ({{ $project->tasks->count() }})</h2>
                @if($project->tasks->count() > 0)
                <div class="space-y-3">
                    @foreach($project->tasks as $task)
                    <div class="border border-gray-200 rounded-lg p-4">
                        <div class="flex items-start justify-between">
                            <div class="flex items-start flex-1">
                                <input type="checkbox" 
                                       disabled 
                                       {{ $task->status == 'completed' ? 'checked' : '' }}
                                       class="mt-1 mr-3 h-5 w-5 text-blue-600 rounded">
                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-900 {{ $task->status == 'completed' ? 'line-through text-gray-500' : '' }}">
                                        {{ $task->title }}
                                    </h3>
                                    @if($task->description)
                                    <p class="text-sm text-gray-600 mt-1">{{ $task->description }}</p>
                                    @endif
                                    <div class="flex items-center space-x-4 mt-2 text-sm text-gray-500">
                                        <span class="text-xs px-2 py-1 rounded 
                                            @if($task->status == 'completed') bg-green-100 text-green-800
                                            @elseif($task->status == 'in_progress') bg-blue-100 text-blue-800
                                            @else bg-gray-100 text-gray-800
                                            @endif">
                                            {{ ucfirst($task->status) }}
                                        </span>
                                        @if($task->due_date)
                                        <span>Due: {{ $task->due_date->format('M d, Y') }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-gray-500 text-center py-8">No tasks assigned yet.</p>
                @endif
            </div>

            <!-- Files -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Project Files ({{ $project->files->count() }})</h2>
                @if($project->files->count() > 0)
                <div class="space-y-2">
                    @foreach($project->files as $file)
                    <div class="flex items-center justify-between border border-gray-200 rounded-lg p-3 hover:bg-gray-50">
                        <div class="flex items-center flex-1">
                            <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900">{{ $file->name }}</p>
                                <p class="text-xs text-gray-500">{{ $file->file_size ?? 'Unknown size' }} • Uploaded {{ $file->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <a href="{{ asset('storage/' . $file->file_path) }}" 
                           target="_blank"
                           class="ml-4 px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition">
                            Download
                        </a>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-gray-500 text-center py-8">No files uploaded yet.</p>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Project Timeline -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Timeline</h2>
                <div class="space-y-4">
                    @if($project->start_date)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Start Date</label>
                        <p class="text-gray-900">{{ $project->start_date->format('F d, Y') }}</p>
                    </div>
                    @endif
                    @if($project->end_date)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Deadline</label>
                        <p class="text-gray-900">{{ $project->end_date->format('F d, Y') }}</p>
                        @if($project->end_date->isPast() && $project->status != 'completed')
                        <p class="text-red-600 text-sm mt-1">Overdue</p>
                        @endif
                    </div>
                    @endif
                </div>
            </div>

            <!-- Assigned Team -->
            @if($project->staff->count() > 0)
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Assigned Team</h2>
                <div class="space-y-3">
                    @foreach($project->staff as $staff)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center flex-1">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                <span class="text-blue-600 font-semibold">
                                    {{ substr($staff->user->name ?? 'Staff', 0, 1) }}
                                </span>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900">{{ $staff->user->name ?? 'Unknown' }}</p>
                                <p class="text-xs text-gray-500">{{ $staff->pivot->role ?? 'Team Member' }}</p>
                            </div>
                        </div>
                        @if($staff->user)
                        <a href="{{ route('user.messages.show.project', ['user' => $staff->user->id, 'project' => $project->id]) }}" 
                           class="px-3 py-1 bg-blue-600 text-white text-xs rounded-lg hover:bg-blue-700 transition">
                            Message
                        </a>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

