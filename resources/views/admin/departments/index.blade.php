@extends('layouts.admin')

@section('title', 'Departments - Admin Panel')
@section('page-title', 'Departments')

@section('content')
<div class="max-w-6xl mx-auto space-y-8 lg:space-y-10">
    @if (session('status'))
        <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 px-4 py-3 rounded-lg flex items-center justify-between">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-sm font-medium">{{ session('status') }}</span>
            </div>
            <a href="{{ route('admin.departments.create') }}" class="text-xs font-semibold text-emerald-700 underline">Add another</a>
        </div>
    @endif
    <!-- Header -->
    <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Departments</h1>
            <p class="mt-2 text-sm text-gray-500">Manage practice areas, track headcount, and monitor active workload.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.departments.create') }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                New Department
            </a>
            <a href="{{ route('admin.leads.index') }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-blue-700 bg-blue-50 hover:bg-blue-100 rounded-lg transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c1.656 0 3-1.343 3-3s-1.344-3-3-3-3 1.343-3 3 1.344 3 3 3zM6 22c0-2.762 2.239-5 5-5h2c2.761 0 5 2.238 5 5"></path>
                </svg>
                Manage Leads
            </a>
        </div>
    </div>

    <!-- Metrics -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Total Departments</p>
            <p class="mt-3 text-3xl font-bold text-gray-900">{{ $summary['total'] }}</p>
            <p class="mt-2 text-xs text-gray-500">Active: <span class="font-semibold text-gray-700">{{ $summary['active'] }}</span></p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Headcount</p>
            <p class="mt-3 text-3xl font-bold text-blue-600">{{ $summary['headcount'] }}</p>
            <p class="mt-2 text-xs text-gray-500">{{ number_format($summary['headcount'] / max($summary['total'], 1), 1) }} avg per dept</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Active Projects</p>
            <p class="mt-3 text-3xl font-bold text-emerald-600">{{ $summary['projects'] }}</p>
            <p class="mt-2 text-xs text-gray-500">{{ number_format($summary['projects'] / max($summary['active'], 1), 1) }} per active dept</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Departments On Hold</p>
            <p class="mt-3 text-3xl font-bold text-amber-600">{{ $summary['on_hold'] }}</p>
            <p class="mt-2 text-xs text-gray-500">Schedule reviews to reactivate them.</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-4 space-y-4">
        <form class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-6">
            <div>
                <label for="status" class="block text-xs font-semibold uppercase tracking-wide text-gray-600">Status</label>
                <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="active" @selected($filters['status'] === 'active')>Active</option>
                    <option value="all" @selected($filters['status'] === 'all')>All</option>
                    <option value="on_hold" @selected($filters['status'] === 'on_hold')>On Hold</option>
                </select>
            </div>
            <div>
                <label for="sort" class="block text-xs font-semibold uppercase tracking-wide text-gray-600">Sort By</label>
                <select id="sort" name="sort" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="name" @selected($filters['sort'] === 'name')>Name</option>
                    <option value="headcount" @selected($filters['sort'] === 'headcount')>Headcount</option>
                    <option value="projects" @selected($filters['sort'] === 'projects')>Active Projects</option>
                </select>
            </div>
            <div>
                <label for="search" class="block text-xs font-semibold uppercase tracking-wide text-gray-600">Search</label>
                <div class="mt-1 relative">
                    <input type="text" id="search" name="search" placeholder="Search by department or lead" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 pl-9">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z"></path>
                    </svg>
                </div>
            </div>
            <div class="flex items-end gap-3 md:col-span-2 xl:col-span-2">
                <button type="submit" class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5h2m-1-1v2m1 4h5m-5 0H6m6 4h5m-5 0H6m5 6l-2.5-2.5M11 21l2.5-2.5"></path>
                    </svg>
                    Apply Filters
                </button>
                <a href="{{ route('admin.departments.index') }}" class="inline-flex items-center justify-center px-3 py-2 text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                    Reset
                </a>
            </div>
        </form>

        <div class="flex flex-wrap items-center gap-2 text-xs">
            <span class="uppercase tracking-wide text-gray-400">Quick stats:</span>
            <div class="flex flex-wrap gap-2">
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-blue-100 text-blue-700">Active {{ $summary['active'] }}</span>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-100 text-amber-700">On Hold {{ $summary['on_hold'] }}</span>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-green-100 text-green-700">Avg team {{ number_format($summary['headcount'] / max($summary['total'], 1), 1) }}</span>
            </div>
        </div>
    </div>

    <!-- Departments Grid -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2 xl:grid-cols-3">
        @foreach ($departments as $department)
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm flex flex-col">
                <div class="px-5 py-4 border-b border-gray-200 flex items-start justify-between">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900">{{ $department['name'] }}</h2>
                        <p class="mt-1 text-sm text-gray-500">{{ $department['description'] }}</p>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                        @class([
                            'bg-blue-100 text-blue-700' => $department['status'] === 'active',
                            'bg-amber-100 text-amber-700' => $department['status'] === 'on_hold',
                        ])">
                        {{ $department['status_label'] }}
                    </span>
                </div>
                <div class="px-5 py-4 space-y-4 flex-1">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs uppercase tracking-wide text-gray-400">Lead</p>
                            <p class="mt-1 text-sm font-semibold text-gray-900">{{ $department['lead'] }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs uppercase tracking-wide text-gray-400">Headcount</p>
                            <p class="mt-1 text-sm font-semibold text-gray-900">{{ $department['headcount'] }}</p>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-wide text-gray-400">Active projects</p>
                        <div class="mt-2 flex items-center gap-2">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700">
                                {{ $department['active_projects'] }} in delivery
                            </span>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-600">
                                {{ $department['in_progress'] }} in progress
                            </span>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-wide text-gray-400">Utilisation</p>
                        @php
                            $capacity = max($department['headcount'], 1) * 2; // placeholder capacity per head
                            $usage = min(100, round(($department['active_projects'] + $department['in_progress']) / $capacity * 100, 0));
                        @endphp
                        <div class="mt-2">
                            <div class="flex items-center justify-between text-[11px] text-gray-500">
                                <span>Estimated workload</span>
                                <span class="font-semibold text-gray-700">{{ $usage }}%</span>
                            </div>
                            <div class="mt-1.5 h-2 w-full rounded-full bg-gray-100">
                                <div class="h-2 rounded-full bg-indigo-500" style="width: {{ $usage }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="px-5 py-3 border-t border-gray-200 flex items-center justify-between">
                    <span class="text-xs text-gray-400">Updated {{ $department['updated_at']->diffForHumans() }}</span>
                    <div class="flex gap-2">
                        <button type="button" class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-100 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            View
                        </button>
                        <button type="button" class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-blue-600 border border-blue-100 rounded-lg hover:bg-blue-50 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5h2m-1-1v2m1 4h5m-5 0H6m6 4h5m-5 0H6m6 4h5m-5 0H6" />
                            </svg>
                            Edit
                        </button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Insight Panels -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm xl:col-span-2">
            <div class="px-4 py-4 sm:px-6 border-b border-gray-200 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">Departments requiring attention</h3>
                <span class="text-xs uppercase tracking-wide text-gray-400">Based on recency</span>
            </div>
            <div class="divide-y divide-gray-100">
                @foreach ($updatingSoon as $dept)
                    <div class="px-4 py-4 sm:px-6 flex flex-col gap-2 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <p class="font-semibold text-gray-900">{{ $dept['name'] }}</p>
                            <p class="text-xs text-gray-500 mt-1">{{ $dept['description'] }}</p>
                        </div>
                        <div class="flex items-center gap-4 text-sm">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-700">
                                Last update {{ $dept['updated_at']->diffForHumans() }}
                            </span>
                            <span class="text-xs text-gray-500">{{ $dept['headcount'] }} members • {{ $dept['active_projects'] }} active projects</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">Operational notes</h3>
                <span class="text-xs uppercase tracking-wide text-gray-400">Guidance</span>
            </div>
            <ul class="mt-4 space-y-3 text-sm text-gray-600">
                <li class="flex items-start gap-2">
                    <span class="mt-1 h-2.5 w-2.5 rounded-full bg-blue-500"></span>
                    Sync department workload with project assignments for accurate utilisation.
                </li>
                <li class="flex items-start gap-2">
                    <span class="mt-1 h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                    Use the “New Department” button to prototype department creation workflows.
                </li>
                <li class="flex items-start gap-2">
                    <span class="mt-1 h-2.5 w-2.5 rounded-full bg-amber-500"></span>
                    Plan to map real staffing data to these metrics once HR integration is ready.
                </li>
            </ul>
            <p class="mt-4 text-xs text-gray-400">Connect to the real database to populate live department stats, SLA statuses, and staffing insights.</p>
            <p class="mt-3 text-xs text-blue-500">TODO: Replace seeded data with `Department` model queries once HR module is integrated.</p>
        </div>
    </div>
</div>
@endsection

