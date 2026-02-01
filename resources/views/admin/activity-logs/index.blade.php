@extends('layouts.admin')

@section('title', 'Activity Timeline - WMP Creative Agency')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Activity Timeline</h2>
            <p class="text-gray-600 text-sm mt-1">Complete audit trail of system activities</p>
        </div>
    </div>

    <!-- Filters -->
    <form method="GET" action="{{ route('admin.activity-logs.index') }}" class="mb-6 bg-gray-50 p-4 rounded-lg">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label for="type" class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1">Activity Type</label>
                <select name="type" id="type" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All Types</option>
                    @foreach($activityTypes as $type)
                        <option value="{{ $type }}" {{ request('type') === $type ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('_', ' ', $type)) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="date_from" class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1">Date From</label>
                <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label for="date_to" class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1">Date To</label>
                <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label for="search" class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1">Search</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Search description..." class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>
        </div>
        <div class="mt-4 flex gap-2">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                Apply Filters
            </button>
            <a href="{{ route('admin.activity-logs.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">
                Clear
            </a>
        </div>
    </form>

    <!-- Activity Timeline -->
    <div class="space-y-4">
        @forelse($activities as $activity)
            <div class="border-l-4 {{ $activity->color_class }} border-opacity-50 bg-gray-50 rounded-r-lg p-4 hover:bg-gray-100 transition">
                <div class="flex items-start justify-between">
                    <div class="flex items-start space-x-3 flex-1">
                        <div class="flex-shrink-0 w-10 h-10 {{ $activity->color_class }} rounded-full flex items-center justify-center text-xl">
                            {{ $activity->icon }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-sm font-semibold text-gray-900">{{ $activity->description }}</span>
                                <span class="text-xs px-2 py-1 rounded {{ $activity->color_class }}">
                                    {{ ucfirst(str_replace('_', ' ', $activity->type)) }}
                                </span>
                            </div>
                            <div class="flex items-center gap-4 text-xs text-gray-600">
                                @if($activity->user)
                                    <span class="flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                        {{ $activity->user->name }}
                                    </span>
                                @else
                                    <span class="text-gray-400">System</span>
                                @endif
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    {{ $activity->created_at->diffForHumans() }}
                                </span>
                                @if($activity->subject_type)
                                    <span class="text-gray-500">
                                        {{ class_basename($activity->subject_type) }}
                                    </span>
                                @endif
                            </div>
                            @if($activity->properties && count($activity->properties) > 0)
                                <div class="mt-2 text-xs">
                                    <details class="cursor-pointer">
                                        <summary class="text-blue-600 hover:text-blue-800">View Details</summary>
                                        <pre class="mt-2 p-2 bg-gray-800 text-gray-100 rounded text-xs overflow-x-auto">{{ json_encode($activity->properties, JSON_PRETTY_PRINT) }}</pre>
                                    </details>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="flex-shrink-0 ml-4">
                        <a href="{{ route('admin.activity-logs.show', $activity) }}" class="text-blue-600 hover:text-blue-800 text-sm">
                            View Details →
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-12 bg-gray-50 rounded-lg">
                <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <p class="text-gray-600 font-medium">No activities found</p>
                <p class="text-gray-500 text-sm mt-1">Activities will appear here as the system is used</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($activities->hasPages())
        <div class="mt-6">
            {{ $activities->links() }}
        </div>
    @endif
</div>
@endsection
