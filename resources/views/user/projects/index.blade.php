@extends('layouts.user')

@section('title', 'My Projects - WMP Creative Agency')

@section('content')
<div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl md:text-4xl font-bold">My Projects</h1>
        <p class="text-blue-100 mt-2">Track and manage all your projects in one place</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Status Filter Tabs -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex flex-wrap gap-4 mb-4">
            <a href="{{ route('user.projects.index') }}" 
               class="px-4 py-2 rounded-lg font-semibold transition {{ !request('status') ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                All ({{ $statusCounts['all'] }})
            </a>
            <a href="{{ route('user.projects.index', ['status' => 'planning']) }}" 
               class="px-4 py-2 rounded-lg font-semibold transition {{ request('status') == 'planning' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Planning ({{ $statusCounts['planning'] }})
            </a>
            <a href="{{ route('user.projects.index', ['status' => 'in_progress']) }}" 
               class="px-4 py-2 rounded-lg font-semibold transition {{ request('status') == 'in_progress' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                In Progress ({{ $statusCounts['in_progress'] }})
            </a>
            <a href="{{ route('user.projects.index', ['status' => 'on_hold']) }}" 
               class="px-4 py-2 rounded-lg font-semibold transition {{ request('status') == 'on_hold' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                On Hold ({{ $statusCounts['on_hold'] }})
            </a>
            <a href="{{ route('user.projects.index', ['status' => 'completed']) }}" 
               class="px-4 py-2 rounded-lg font-semibold transition {{ request('status') == 'completed' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Completed ({{ $statusCounts['completed'] }})
            </a>
        </div>

        <!-- Search Bar -->
        <form method="GET" action="{{ route('user.projects.index') }}" class="flex gap-4">
            <input type="hidden" name="status" value="{{ request('status') }}">
            <input type="text" 
                   name="search" 
                   value="{{ request('search') }}" 
                   placeholder="Search projects..." 
                   class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Search
            </button>
            @if(request('search'))
            <a href="{{ route('user.projects.index', ['status' => request('status')]) }}" 
               class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                Clear
            </a>
            @endif
        </form>
    </div>

    <!-- Projects Grid -->
    @if($projects->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
        @foreach($projects as $project)
        <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition p-6">
            <div class="flex items-start justify-between mb-4">
                <h3 class="text-xl font-bold text-gray-900 flex-1">{{ $project->title }}</h3>
                <span class="ml-2 px-3 py-1 text-xs font-semibold rounded-full 
                    @if($project->status == 'completed') bg-green-100 text-green-800
                    @elseif($project->status == 'in_progress') bg-blue-100 text-blue-800
                    @elseif($project->status == 'planning') bg-yellow-100 text-yellow-800
                    @elseif($project->status == 'on_hold') bg-orange-100 text-orange-800
                    @else bg-gray-100 text-gray-800
                    @endif">
                    {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                </span>
            </div>

            @if($project->description)
            <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ Str::limit($project->description, 100) }}</p>
            @endif

            <!-- Progress Bar -->
            <div class="mb-4">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm text-gray-600">Progress</span>
                    <span class="text-sm font-semibold text-gray-900">{{ $project->progress ?? 0 }}%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $project->progress ?? 0 }}%"></div>
                </div>
            </div>

            <!-- Project Details -->
            <div class="space-y-2 mb-4 text-sm text-gray-600">
                @if($project->start_date)
                <div class="flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    Started: {{ $project->start_date->format('M d, Y') }}
                </div>
                @endif
                @if($project->end_date)
                <div class="flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    Deadline: {{ $project->end_date->format('M d, Y') }}
                </div>
                @endif
                @if($project->budget)
                <div class="flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Budget: ₹{{ number_format($project->budget, 2) }}
                </div>
                @endif
                <div class="flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                    </svg>
                    Tasks: {{ $project->tasks->count() }} | Files: {{ $project->files->count() }}
                </div>
            </div>

            <!-- View Project Button -->
            <a href="{{ route('user.projects.show', $project) }}" 
               class="block w-full text-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                View Details
            </a>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $projects->links() }}
    </div>
    @else
    <div class="bg-white rounded-lg shadow-md p-12 text-center">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
        <h3 class="mt-2 text-lg font-medium text-gray-900">No projects found</h3>
        <p class="mt-1 text-sm text-gray-500">
            @if(request('status') || request('search'))
                No projects match your filters. Try adjusting your search.
            @else
                You don't have any projects yet.
            @endif
        </p>
    </div>
    @endif
</div>
@endsection

