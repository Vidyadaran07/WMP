@extends('layouts.admin')

@section('title', 'Tasks - Admin Panel')
@section('page-title', 'Tasks')

@section('content')
<div class="space-y-8 lg:space-y-10">
    <!-- Header -->
    <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Team Tasks</h1>
            <p class="mt-2 text-sm text-gray-500">Track deliverables across projects, assignees, and priorities.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <button type="button" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                New Task
            </button>
            <button type="button" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-blue-700 bg-blue-50 hover:bg-blue-100 rounded-lg transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h3.28a1 1 0 01.948.684l.894 2.683a1 1 0 01-.502 1.21l-1.28.64a1 1 0 00-.553.894V12m0 6v2m0-2a2 2 0 104 0v2m6-2v2m0-2a2 2 0 104 0v2m-6-6V6a1 1 0 01.553-.894l1.28-.64a1 1 0 00.553-.894V4a1 1 0 011-1h3.28a1 1 0 01.948.684l.894 2.683a1 1 0 01-.502 1.21l-1.28.64A1 1 0 0019 9v7"></path>
                </svg>
                Manage Workflow
            </button>
        </div>
    </div>

    <!-- Metrics -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Open Tasks</p>
            <p class="mt-3 text-3xl font-bold text-gray-900">{{ $summary['open'] }}</p>
            <p class="mt-2 text-xs text-gray-500">High priority: <span class="font-medium text-gray-700">{{ $summary['high_priority'] }}</span></p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Completed</p>
            <div class="mt-3 flex items-baseline gap-2">
                <p class="text-3xl font-bold text-emerald-600">{{ $summary['completed'] }}</p>
                <span class="text-sm text-gray-500">of {{ $summary['total'] }}</span>
            </div>
            <div class="mt-4">
                <div class="flex items-center justify-between text-xs text-gray-500">
                    <span>Overall Progress</span>
                    <span class="font-semibold text-emerald-600">{{ $summary['completion_pct'] }}%</span>
                </div>
                <div class="mt-2 h-2 w-full rounded-full bg-emerald-50">
                    <div class="h-2 rounded-full bg-emerald-500" style="width: {{ $summary['completion_pct'] }}%"></div>
                </div>
            </div>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Due Soon</p>
            <p class="mt-3 text-3xl font-bold text-amber-600">{{ $upcomingTasks->filter(fn ($task) => $task['due_date']->isFuture())->count() }}</p>
            <p class="mt-2 text-xs text-gray-500">Overdue tasks: <span class="font-medium text-red-600">{{ $summary['overdue'] }}</span></p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Team Members Active</p>
            <p class="mt-3 text-3xl font-bold text-blue-600">{{ $teamLoad->count() }}</p>
            <p class="mt-2 text-xs text-gray-500">Average tasks per member: <span class="font-medium text-gray-700">{{ number_format($summary['total'] > 0 ? $summary['total'] / max($teamLoad->count(), 1) : 0, 1) }}</span></p>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-4 space-y-4">
        <form class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-5">
            <div>
                <label for="status" class="block text-xs font-semibold uppercase tracking-wide text-gray-600">Status</label>
                <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="all" @selected($filters['status'] === 'all')>All statuses</option>
                    <option value="pending" @selected($filters['status'] === 'pending')>Pending</option>
                    <option value="in_progress" @selected($filters['status'] === 'in_progress')>In Progress</option>
                    <option value="review" @selected($filters['status'] === 'review')>In Review</option>
                    <option value="completed" @selected($filters['status'] === 'completed')>Completed</option>
                </select>
            </div>
            <div>
                <label for="priority" class="block text-xs font-semibold uppercase tracking-wide text-gray-600">Priority</label>
                <select id="priority" name="priority" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="all" @selected($filters['priority'] === 'all')>All priorities</option>
                    <option value="high" @selected($filters['priority'] === 'high')>High</option>
                    <option value="medium" @selected($filters['priority'] === 'medium')>Medium</option>
                    <option value="low" @selected($filters['priority'] === 'low')>Low</option>
                </select>
            </div>
            <div>
                <label for="assignee" class="block text-xs font-semibold uppercase tracking-wide text-gray-600">Assignee</label>
                <select id="assignee" name="assignee" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="all" @selected($filters['assignee'] === 'all')>All team members</option>
                    <option value="anita" @selected($filters['assignee'] === 'anita')>Anita Sharma</option>
                    <option value="rahul" @selected($filters['assignee'] === 'rahul')>Rahul Verma</option>
                    <option value="priya" @selected($filters['assignee'] === 'priya')>Priya Nair</option>
                </select>
            </div>
            <div>
                <label for="search" class="block text-xs font-semibold uppercase tracking-wide text-gray-600">Keyword</label>
                <div class="mt-1 relative">
                    <input type="text" id="search" name="search" placeholder="Search by task or project" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 pl-9">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z"></path>
                    </svg>
                </div>
            </div>
            <div class="flex items-end gap-3 md:col-span-2 xl:col-span-1">
                <button type="submit" class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5h2m-1-1v2m1 4h5m-5 0H6m6 4h5m-5 0H6m5 6l-2.5-2.5M11 21l2.5-2.5"></path>
                    </svg>
                    Apply Filters
                </button>
                <a href="{{ route('admin.tasks.index') }}" class="inline-flex items-center justify-center px-3 py-2 text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                    Reset
                </a>
            </div>
        </form>
        <div class="flex flex-wrap items-center gap-2 text-xs">
            <span class="uppercase tracking-wide text-gray-400">Quick status:</span>
            <div class="flex flex-wrap gap-2">
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-gray-100 text-gray-600">Pending <span class="font-semibold">{{ $statusCounts['pending'] ?? 0 }}</span></span>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-blue-100 text-blue-700">In Progress <span class="font-semibold">{{ $statusCounts['in_progress'] ?? 0 }}</span></span>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-100 text-amber-700">Review <span class="font-semibold">{{ $statusCounts['review'] ?? 0 }}</span></span>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700">Completed <span class="font-semibold">{{ $statusCounts['completed'] ?? 0 }}</span></span>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-2 text-xs">
            <span class="uppercase tracking-wide text-gray-400">Priority mix:</span>
            <div class="flex flex-wrap gap-2">
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-red-100 text-red-700">High <span class="font-semibold">{{ $priorityCounts['high'] ?? 0 }}</span></span>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-yellow-100 text-yellow-700">Medium <span class="font-semibold">{{ $priorityCounts['medium'] ?? 0 }}</span></span>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-green-100 text-green-700">Low <span class="font-semibold">{{ $priorityCounts['low'] ?? 0 }}</span></span>
            </div>
        </div>
    </div>

    <!-- Tasks List -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm">
        <div class="px-4 py-4 sm:px-6 border-b border-gray-200 flex flex-col gap-2 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-900">Active Tasks</h2>
                <p class="text-sm text-gray-500">Showing {{ $tasks->count() }} sample task{{ $tasks->count() === 1 ? '' : 's' }}.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full bg-blue-50 text-blue-600">
                    <span class="w-2 h-2 rounded-full bg-blue-400"></span> High priority
                </span>
                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full bg-amber-50 text-amber-600">
                    <span class="w-2 h-2 rounded-full bg-amber-400"></span> Due soon
                </span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Task</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Project</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Assignee</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Priority</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Due</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200 text-sm">
                    @forelse ($tasks as $task)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-gray-900">{{ $task['title'] }}</div>
                                <div class="mt-1 text-xs text-gray-500">Updated {{ $task['updated_at']->diffForHumans() }}</div>
                                @if (!empty($task['tags']))
                                    <div class="mt-2 flex flex-wrap gap-2">
                                        @foreach ($task['tags'] as $tag)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-gray-100 text-gray-600 uppercase tracking-wide">{{ $tag }}</span>
                                        @endforeach
                                    </div>
                                @endif
                                @isset($task['progress'])
                                    <div class="mt-3">
                                        <div class="flex items-center justify-between text-[11px] text-gray-500">
                                            <span>Progress</span>
                                            <span class="font-semibold text-gray-700">{{ $task['progress'] }}%</span>
                                        </div>
                                        <div class="mt-1 h-1.5 w-full rounded-full bg-gray-100">
                                            <div class="h-1.5 rounded-full bg-blue-500" style="width: {{ $task['progress'] }}%"></div>
                                        </div>
                                    </div>
                                @endisset
                            </td>
                            <td class="px-6 py-4 text-gray-700">{{ $task['project'] }}</td>
                            <td class="px-6 py-4 text-gray-700">{{ $task['assignee'] }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                                    @class([
                                        'bg-blue-100 text-blue-800' => $task['status'] === 'in_progress',
                                        'bg-amber-100 text-amber-800' => $task['status'] === 'review',
                                        'bg-gray-100 text-gray-700' => $task['status'] === 'pending',
                                        'bg-emerald-100 text-emerald-700' => $task['status'] === 'completed',
                                    ])">
                                    {{ $task['status_label'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                                    @class([
                                        'bg-red-100 text-red-700' => $task['priority'] === 'high',
                                        'bg-yellow-100 text-yellow-700' => $task['priority'] === 'medium',
                                        'bg-green-100 text-green-700' => $task['priority'] === 'low',
                                    ])">
                                    {{ $task['priority_label'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-700">
                                {{ $task['due_date']->format('d M Y') }}
                                @if ($task['due_date']->diffInDays(now()) <= 2)
                                    <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded-full text-xs bg-amber-100 text-amber-700">
                                        Due soon
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex gap-2">
                                    <button type="button" class="p-2 rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-100 transition" title="View task">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>
                                    <button type="button" class="p-2 rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-100 transition" title="Edit task">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5h2m-1-1v2m1 4h5m-5 0H6m6 4h5m-5 0H6m6 4h5m-5 0H6" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-gray-500">
                                <div class="flex flex-col items-center gap-2">
                                    <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                    </svg>
                                    <p class="font-medium">No tasks match your filters right now.</p>
                                    <p class="text-sm text-gray-400">Adjust your filters or add a new task.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Insight Panels -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <div class="xl:col-span-2 bg-white border border-gray-200 rounded-xl shadow-sm">
            <div class="px-4 py-4 sm:px-6 border-b border-gray-200 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">Upcoming deadlines</h3>
                <span class="text-xs uppercase tracking-wide text-gray-400">Next 4 tasks</span>
            </div>
            <div class="divide-y divide-gray-100">
                @foreach ($upcomingTasks as $upcoming)
                    <div class="px-4 py-4 sm:px-6 flex flex-col gap-2 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <p class="font-semibold text-gray-900">{{ $upcoming['title'] }}</p>
                            <p class="text-xs text-gray-500 mt-1">{{ $upcoming['project'] }} • Assigned to {{ $upcoming['assignee'] }}</p>
                        </div>
                        <div class="flex items-center gap-4 text-sm">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                                @class([
                                    'bg-red-100 text-red-700' => $upcoming['due_date']->isPast() && $upcoming['status'] !== 'completed',
                                    'bg-amber-100 text-amber-700' => $upcoming['due_date']->isToday(),
                                    'bg-blue-100 text-blue-700' => $upcoming['due_date']->isFuture(),
                                ])">
                                {{ $upcoming['due_date']->isPast() && $upcoming['status'] !== 'completed' ? 'Overdue' : $upcoming['due_date']->format('d M') }}
                            </span>
                            <span class="text-xs text-gray-500">Updated {{ $upcoming['updated_at']->diffForHumans() }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">Team load</h3>
                <span class="text-xs uppercase tracking-wide text-gray-400">Snapshot</span>
            </div>
            <ul class="mt-4 space-y-3">
                @foreach ($teamLoad as $member)
                    <li class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-100 text-sm font-semibold text-blue-700">{{ $member['initials'] }}</span>
                            <div>
                                <p class="text-sm font-semibold text-gray-900">{{ $member['assignee'] }}</p>
                                <p class="text-xs text-gray-500">{{ $member['count'] }} tasks total • {{ $member['high_priority'] }} high priority</p>
                            </div>
                        </div>
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">{{ $member['count'] }} active</span>
                    </li>
                @endforeach
            </ul>
            <p class="mt-4 text-xs text-gray-400">Connect to real data to display dynamic workloads and personal task queues.</p>
        </div>
    </div>
</div>
@endsection


