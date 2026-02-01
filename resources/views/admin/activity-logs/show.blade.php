@extends('layouts.admin')

@section('title', 'Activity Details - WMP Creative Agency')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Activity Details</h2>
            <p class="text-gray-600 text-sm mt-1">Complete information about this activity</p>
        </div>
        <a href="{{ route('admin.activity-logs.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">
            ← Back to Timeline
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Activity Information -->
            <div class="border-l-4 {{ $activityLog->color_class }} border-opacity-50 bg-gray-50 rounded-r-lg p-6">
                <div class="flex items-center space-x-4 mb-4">
                    <div class="w-16 h-16 {{ $activityLog->color_class }} rounded-full flex items-center justify-center text-3xl">
                        {{ $activityLog->icon }}
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">{{ $activityLog->description }}</h3>
                        <p class="text-sm text-gray-600 mt-1">
                            {{ ucfirst(str_replace('_', ' ', $activityLog->type)) }} Activity
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 mt-6">
                    <div>
                        <p class="text-xs font-semibold text-gray-600 uppercase tracking-wide">Created At</p>
                        <p class="text-gray-900 mt-1">{{ $activityLog->created_at->format('M d, Y h:i A') }}</p>
                        <p class="text-gray-500 text-sm">{{ $activityLog->created_at->diffForHumans() }}</p>
                    </div>
                    @if($activityLog->user)
                    <div>
                        <p class="text-xs font-semibold text-gray-600 uppercase tracking-wide">Performed By</p>
                        <p class="text-gray-900 mt-1">{{ $activityLog->user->name }}</p>
                        <p class="text-gray-500 text-sm">{{ $activityLog->user->email }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Properties -->
            @if($activityLog->properties && count($activityLog->properties) > 0)
            <div class="bg-gray-50 rounded-lg p-6">
                <h4 class="text-lg font-semibold text-gray-900 mb-4">Activity Data</h4>
                <pre class="bg-gray-800 text-gray-100 p-4 rounded-lg text-sm overflow-x-auto">{{ json_encode($activityLog->properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
            </div>
            @endif

            <!-- Subject Information -->
            @if($activityLog->subject)
            <div class="bg-gray-50 rounded-lg p-6">
                <h4 class="text-lg font-semibold text-gray-900 mb-4">Related {{ class_basename($activityLog->subject_type) }}</h4>
                <div class="space-y-2">
                    <p class="text-sm text-gray-600">
                        <span class="font-semibold">Type:</span> {{ class_basename($activityLog->subject_type) }}
                    </p>
                    <p class="text-sm text-gray-600">
                        <span class="font-semibold">ID:</span> {{ $activityLog->subject_id }}
                    </p>
                    @if(method_exists($activityLog->subject, 'getRouteKeyName'))
                        <a href="#" class="text-blue-600 hover:text-blue-800 text-sm">View {{ class_basename($activityLog->subject_type) }} →</a>
                    @endif
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Technical Details -->
            <div class="bg-gray-50 rounded-lg p-4">
                <h4 class="text-sm font-semibold text-gray-900 mb-3 uppercase tracking-wide">Technical Details</h4>
                <div class="space-y-3 text-sm">
                    @if($activityLog->ip_address)
                    <div>
                        <p class="text-gray-600 font-medium">IP Address</p>
                        <p class="text-gray-900 font-mono">{{ $activityLog->ip_address }}</p>
                    </div>
                    @endif
                    @if($activityLog->user_agent)
                    <div>
                        <p class="text-gray-600 font-medium">User Agent</p>
                        <p class="text-gray-900 text-xs break-words">{{ $activityLog->user_agent }}</p>
                    </div>
                    @endif
                    <div>
                        <p class="text-gray-600 font-medium">Activity ID</p>
                        <p class="text-gray-900 font-mono">{{ $activityLog->id }}</p>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-gray-50 rounded-lg p-4">
                <h4 class="text-sm font-semibold text-gray-900 mb-3 uppercase tracking-wide">Quick Actions</h4>
                <div class="space-y-2">
                    <a href="{{ route('admin.activity-logs.index', ['type' => $activityLog->type]) }}" class="block px-3 py-2 bg-white border border-gray-300 rounded-md hover:bg-gray-50 text-sm text-center">
                        View Similar Activities
                    </a>
                    @if($activityLog->user)
                    <a href="{{ route('admin.activity-logs.index', ['user_id' => $activityLog->user_id]) }}" class="block px-3 py-2 bg-white border border-gray-300 rounded-md hover:bg-gray-50 text-sm text-center">
                        View User Activities
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
